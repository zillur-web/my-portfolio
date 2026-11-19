<?php

namespace App\Http\Middleware;

use App\Services\VisitLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackPageVisit
{
    public function __construct(private VisitLog $visits) {}

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($this->shouldTrack($request, $response)) {
            $this->track($request);
        }

        return $response;
    }

    private function shouldTrack(Request $request, Response $response): bool
    {
        if (! $request->isMethod('GET') || $request->user() || $request->ajax()) {
            return false;
        }

        if ($response->getStatusCode() !== 200) {
            return false;
        }

        $type = (string) $response->headers->get('content-type', '');

        if (! str_contains($type, 'text/html')) {
            return false;
        }

        if ($request->is('admin', 'admin/*', 'login', 'up', 'livewire/*')) {
            return false;
        }

        $agent = (string) $request->userAgent();

        return $agent !== '' && ! preg_match('/bot|crawl|spider|slurp|preview|facebookexternalhit|whatsapp/i', $agent);
    }

    private function track(Request $request): void
    {
        try {
            $path = '/'.ltrim($request->path(), '/');
            $referrer = $request->headers->get('referer');
            $agent = substr((string) $request->userAgent(), 0, 255);

            $this->visits->record([
                'path' => substr($path, 0, 255),
                'ip_hash' => hash('sha256', $request->ip().'|'.config('app.key')),
                'session_hash' => hash('sha256', (string) $request->session()->getId()),
                'referrer' => $referrer ? substr($referrer, 0, 255) : null,
                'browser' => $this->browser($agent),
            ]);
        } catch (\Throwable) {
            // Analytics must never take the public site down.
        }
    }

    private function browser(string $agent): string
    {
        return match (true) {
            str_contains($agent, 'Edg/') => 'Edge',
            str_contains($agent, 'Chrome/') => 'Chrome',
            str_contains($agent, 'Firefox/') => 'Firefox',
            str_contains($agent, 'Safari/') => 'Safari',
            default => 'Other',
        };
    }
}
