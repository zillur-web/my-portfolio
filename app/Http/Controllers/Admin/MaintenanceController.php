<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SiteMaintenance;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use RuntimeException;

class MaintenanceController extends Controller
{
    public function index(SiteMaintenance $maintenance): View
    {
        return view('admin.maintenance', [
            'storage' => $maintenance->storageLinkStatus(),
        ]);
    }

    public function cache(SiteMaintenance $maintenance): RedirectResponse
    {
        return $this->run(fn (): string => $maintenance->clearCache());
    }

    public function optimize(SiteMaintenance $maintenance): RedirectResponse
    {
        return $this->run(fn (): string => $maintenance->optimizeClear());
    }

    public function link(SiteMaintenance $maintenance): RedirectResponse
    {
        return $this->run(fn (): string => $maintenance->linkStorage());
    }

    public function unlink(SiteMaintenance $maintenance): RedirectResponse
    {
        return $this->run(fn (): string => $maintenance->unlinkStorage());
    }

    /**
     * @param  callable(): string  $action
     */
    private function run(callable $action): RedirectResponse
    {
        try {
            $message = $action();
        } catch (RuntimeException $exception) {
            return redirect()
                ->route('admin.maintenance.index')
                ->withErrors($exception->getMessage());
        }

        return redirect()
            ->route('admin.maintenance.index')
            ->with('status', $message);
    }
}
