<?php

namespace App\Services;

use Illuminate\Support\Facades\Artisan;
use RuntimeException;

class SiteMaintenance
{
    public function clearCache(): string
    {
        $this->run('cache:clear');

        return 'Application cache cleared.';
    }

    public function optimizeClear(): string
    {
        $this->run('optimize:clear');

        return 'Config, route, view, and application caches cleared.';
    }

    public function linkStorage(): string
    {
        $link = public_path('storage');

        if ($this->isStorageLink($link)) {
            return 'Storage link is already in place.';
        }

        $this->run('storage:link');

        if (! $this->isStorageLink($link)) {
            throw new RuntimeException('Could not create the storage link.');
        }

        return 'Storage link created.';
    }

    /**
     * @return array{path: string, linked: bool, target: ?string}
     */
    public function storageLinkStatus(?string $link = null, ?string $expectedTarget = null): array
    {
        $link ??= public_path('storage');
        $linked = $this->isStorageLink($link, $expectedTarget);

        return [
            'path' => $link,
            'linked' => $linked,
            'target' => $linked ? $this->linkTarget($link) : null,
        ];
    }

    public function unlinkStorage(?string $link = null, ?string $expectedTarget = null): string
    {
        $link ??= public_path('storage');

        if ($this->isStorageLink($link, $expectedTarget)) {
            $removed = is_link($link) ? unlink($link) : rmdir($link);

            if (! $removed) {
                throw new RuntimeException('Could not remove the storage link.');
            }

            return 'Storage link removed.';
        }

        if (file_exists($link)) {
            throw new RuntimeException('public/storage is a real folder, so it was left in place.');
        }

        return 'No storage link to remove.';
    }

    public function isStorageLink(string $link, ?string $expectedTarget = null): bool
    {
        return is_link($link) || $this->isWindowsJunction($link, $expectedTarget);
    }

    private function run(string $command): void
    {
        $code = Artisan::call($command);

        if ($code !== 0) {
            $output = trim(Artisan::output());

            throw new RuntimeException($output !== '' ? $output : $command.' failed.');
        }
    }

    private function isWindowsJunction(string $link, ?string $expectedTarget = null): bool
    {
        if (PHP_OS_FAMILY !== 'Windows' || is_link($link)) {
            return false;
        }

        $read = @readlink($link);

        if (! is_string($read) || $read === '') {
            return false;
        }

        $expected = realpath($expectedTarget ?? storage_path('app/public'));
        $resolved = realpath($link) ?: realpath($read);

        return $expected !== false
            && $resolved !== false
            && strcasecmp($resolved, $expected) === 0;
    }

    private function linkTarget(string $link): ?string
    {
        if (is_link($link)) {
            $target = readlink($link);

            return $target === false ? null : $target;
        }

        $resolved = realpath($link);

        return $resolved === false ? null : $resolved;
    }
}
