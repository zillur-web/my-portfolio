<?php

namespace App\Providers;

use App\Models\ContactMessage;
use App\Models\Setting;
use App\Services\SeoAuditor;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('frontend.*', function ($view): void {
            $view->with('site', $this->siteSettings());
        });

        View::composer('admin.layout', function ($view): void {
            try {
                $view->with('unreadMessages', ContactMessage::query()->whereNull('read_at')->count());
            } catch (\Throwable) {
                $view->with('unreadMessages', 0);
            }

            try {
                $view->with('seoIssues', app(SeoAuditor::class)->issues());
            } catch (\Throwable) {
                $view->with('seoIssues', []);
            }
        });
    }

    /**
     * @return array<string, string|null>
     */
    private function siteSettings(): array
    {
        try {
            return Setting::allCached();
        } catch (\Throwable) {
            return [];
        }
    }
}
