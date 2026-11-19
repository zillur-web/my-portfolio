<?php

namespace App\Services;

use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class VisitLog
{
    /**
     * @param  array{path: string, ip_hash: string, session_hash: string, referrer: ?string, browser: string}  $visit
     */
    public function record(array $visit): void
    {
        $path = $this->path();
        $this->ensure($path);

        $handle = fopen($path, 'c+');

        if ($handle === false) {
            return;
        }

        try {
            if (! flock($handle, LOCK_EX)) {
                return;
            }

            $raw = stream_get_contents($handle);
            $visits = $this->decode($raw === false ? '' : $raw);
            $cutoff = now()->subMinutes(30)->toIso8601String();

            for ($i = count($visits) - 1; $i >= 0; $i--) {
                $existing = $visits[$i];

                if (($existing['at'] ?? '') < $cutoff) {
                    break;
                }

                if (($existing['session_hash'] ?? '') === $visit['session_hash'] && ($existing['path'] ?? '') === $visit['path']) {
                    return;
                }
            }

            $visits[] = [
                'at' => now()->toIso8601String(),
                'path' => $visit['path'],
                'ip_hash' => $visit['ip_hash'],
                'session_hash' => $visit['session_hash'],
                'referrer' => $visit['referrer'],
                'browser' => $visit['browser'],
            ];

            $keepAfter = now()->subDays(90)->toIso8601String();
            $visits = array_values(array_filter(
                $visits,
                fn (array $row): bool => ($row['at'] ?? '') >= $keepAfter,
            ));

            if (count($visits) > 8000) {
                $visits = array_slice($visits, -8000);
            }

            $this->write($handle, $visits);
        } finally {
            flock($handle, LOCK_UN);
            fclose($handle);
        }
    }

    /**
     * @return array{
     *     viewsToday: int,
     *     visitorsToday: int,
     *     viewsWeek: int,
     *     visitorsWeek: int,
     *     viewsMonth: int,
     *     visitorsMonth: int,
     *     viewsAll: int,
     *     visitorsAll: int,
     *     series: Collection<int, array{label: string, views: int, visitors: int}>,
     *     peak: int,
     *     topPages: Collection<int, object>,
     *     topReferrers: Collection<int, object>,
     *     browsers: Collection<int, object>,
     *     recent: Collection<int, object>
     * }
     */
    public function report(): array
    {
        $rows = collect($this->read())->map(function (array $row) {
            return [
                'at' => Carbon::parse($row['at']),
                'path' => $row['path'] ?? '/',
                'ip' => $row['ip_hash'] ?? '',
                'referrer' => $row['referrer'] ?? null,
                'browser' => $row['browser'] ?? 'Other',
            ];
        });

        $series = collect(range(13, 0))->map(function (int $ago) use ($rows) {
            $day = now()->subDays($ago)->startOfDay();
            $onDay = $rows->filter(fn (array $row): bool => $row['at']->isSameDay($day));

            return [
                'label' => $day->format('d M'),
                'views' => $onDay->count(),
                'visitors' => $onDay->pluck('ip')->unique()->count(),
            ];
        });

        return [
            'viewsToday' => $this->viewsSince($rows, now()->startOfDay()),
            'visitorsToday' => $this->visitorsSince($rows, now()->startOfDay()),
            'viewsWeek' => $this->viewsSince($rows, now()->subDays(7)),
            'visitorsWeek' => $this->visitorsSince($rows, now()->subDays(7)),
            'viewsMonth' => $this->viewsSince($rows, now()->subDays(30)),
            'visitorsMonth' => $this->visitorsSince($rows, now()->subDays(30)),
            'viewsAll' => $rows->count(),
            'visitorsAll' => $rows->pluck('ip')->unique()->filter()->count(),
            'series' => $series,
            'peak' => max(1, (int) $series->max('views')),
            'topPages' => $rows->groupBy('path')->map(fn ($group, $path) => (object) [
                'path' => $path,
                'views' => $group->count(),
                'visitors' => $group->pluck('ip')->unique()->count(),
            ])->sortByDesc('views')->take(6)->values(),
            'topReferrers' => $rows->filter(fn (array $row): bool => filled($row['referrer']))->groupBy('referrer')->map(fn ($group, $referrer) => (object) [
                'referrer' => $referrer,
                'views' => $group->count(),
            ])->sortByDesc('views')->take(6)->values(),
            'browsers' => $rows->groupBy('browser')->map(fn ($group, $browser) => (object) [
                'browser' => $browser,
                'views' => $group->count(),
            ])->sortByDesc('views')->values(),
            'recent' => $rows->sortByDesc(fn (array $row) => $row['at']->timestamp)->take(8)->map(fn (array $row) => (object) [
                'created_at' => $row['at'],
                'path' => $row['path'],
                'browser' => $row['browser'],
                'referrer' => $row['referrer'],
            ])->values(),
        ];
    }

    public function count(): int
    {
        return count($this->read());
    }

    public function flush(): void
    {
        $path = $this->path();

        if (is_file($path)) {
            unlink($path);
        }
    }

    public function path(): string
    {
        if (app()->runningUnitTests()) {
            return storage_path('framework/testing/visits.json');
        }

        return storage_path('app/analytics/visits.json');
    }

    /**
     * @param  Collection<int, array{at: Carbon, path: string, ip: string, referrer: ?string, browser: string}>  $rows
     */
    private function viewsSince($rows, Carbon $since): int
    {
        return $rows->filter(fn (array $row): bool => $row['at']->greaterThanOrEqualTo($since))->count();
    }

    /**
     * @param  Collection<int, array{at: Carbon, path: string, ip: string, referrer: ?string, browser: string}>  $rows
     */
    private function visitorsSince($rows, Carbon $since): int
    {
        return $rows
            ->filter(fn (array $row): bool => $row['at']->greaterThanOrEqualTo($since))
            ->pluck('ip')
            ->unique()
            ->filter()
            ->count();
    }

    private function ensure(string $path): void
    {
        $directory = dirname($path);

        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        if (! is_file($path)) {
            file_put_contents($path, '{"visits":[]}');
        }
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function read(): array
    {
        $path = $this->path();

        if (! is_file($path)) {
            return [];
        }

        $raw = file_get_contents($path);

        return $this->decode($raw === false ? '' : $raw);
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function decode(string $raw): array
    {
        $decoded = json_decode($raw, true);
        $visits = $decoded['visits'] ?? null;

        return is_array($visits) ? array_values(array_filter($visits, is_array(...))) : [];
    }

    /**
     * @param  resource  $handle
     * @param  list<array<string, mixed>>  $visits
     */
    private function write($handle, array $visits): void
    {
        $json = json_encode(['visits' => $visits], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

        rewind($handle);
        ftruncate($handle, 0);
        fwrite($handle, $json === false ? '{"visits":[]}' : $json);
        fflush($handle);
    }
}
