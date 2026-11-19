<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\SiteMaintenance;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class MaintenanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_open_maintenance(): void
    {
        $this->get('/admin/maintenance')->assertRedirect('/login');
        $this->post('/admin/maintenance/cache')->assertRedirect('/login');
        $this->post('/admin/maintenance/optimize')->assertRedirect('/login');
        $this->delete('/admin/maintenance/storage-link')->assertRedirect('/login');
    }

    public function test_admin_can_clear_the_application_cache(): void
    {
        $user = User::factory()->create();
        Cache::put('maintenance-probe', 'yes', 60);

        $this->actingAs($user)
            ->post(route('admin.maintenance.cache'))
            ->assertRedirect(route('admin.maintenance.index'))
            ->assertSessionHas('status', 'Application cache cleared.');

        $this->assertNull(Cache::get('maintenance-probe'));
    }

    public function test_admin_can_run_optimize_clear(): void
    {
        $user = User::factory()->create();
        Cache::put('maintenance-probe', 'yes', 60);

        $this->actingAs($user)
            ->post(route('admin.maintenance.optimize'))
            ->assertRedirect(route('admin.maintenance.index'))
            ->assertSessionHas('status', 'Config, route, view, and application caches cleared.');

        $this->assertNull(Cache::get('maintenance-probe'));
    }

    public function test_maintenance_page_shows_the_storage_link_state(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.maintenance.index'))
            ->assertOk()
            ->assertSee('Maintenance')
            ->assertSee('Clear cache')
            ->assertSee('Run optimize:clear')
            ->assertSee('Unlink');
    }

    public function test_unlink_removes_only_the_link(): void
    {
        $root = storage_path('framework/testing/maintenance-'.uniqid());
        File::ensureDirectoryExists($root.'/public');
        File::ensureDirectoryExists($root.'/target');
        File::put($root.'/target/keep.txt', 'keep');
        $this->makeLink($root.'/target', $root.'/public/storage');

        try {
            $message = app(SiteMaintenance::class)->unlinkStorage($root.'/public/storage', $root.'/target');

            $this->assertSame('Storage link removed.', $message);
            $this->assertFileDoesNotExist($root.'/public/storage');
            $this->assertSame('keep', File::get($root.'/target/keep.txt'));
        } finally {
            $this->deleteLinkTree($root);
        }
    }

    public function test_unlink_leaves_a_real_folder_in_place(): void
    {
        $root = storage_path('framework/testing/maintenance-'.uniqid());
        File::ensureDirectoryExists($root.'/public/storage');
        File::put($root.'/public/storage/keep.txt', 'keep');

        try {
            app(SiteMaintenance::class)->unlinkStorage($root.'/public/storage', $root.'/target');
            $this->fail('A real folder should not be removed.');
        } catch (\RuntimeException $exception) {
            $this->assertSame('public/storage is a real folder, so it was left in place.', $exception->getMessage());
            $this->assertSame('keep', File::get($root.'/public/storage/keep.txt'));
        } finally {
            $this->deleteLinkTree($root);
        }
    }

    private function deleteLinkTree(string $root): void
    {
        $link = $root.'/public/storage';

        if (is_link($link)) {
            unlink($link);
        } elseif (@readlink($link)) {
            @rmdir($link);
        } elseif (is_dir($link)) {
            @rmdir($link);
        }

        File::deleteDirectory($root);
    }

    private function makeLink(string $target, string $link): void
    {
        if (@symlink($target, $link)) {
            return;
        }

        if (PHP_OS_FAMILY === 'Windows') {
            exec('cmd /c mklink /J '.escapeshellarg($link).' '.escapeshellarg($target), $output, $code);

            if ($code === 0) {
                return;
            }
        }

        $this->markTestSkipped('This environment cannot create a storage link.');
    }
}
