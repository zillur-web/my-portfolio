<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ExperienceController;
use App\Http\Controllers\Admin\MaintenanceController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SkillController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Frontend\FrontendController;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Support\Facades\Route;

Route::get('/', [FrontendController::class, 'index'])->name('home');
Route::get('/cv', [FrontendController::class, 'cv'])->name('cv.download');
Route::get('/blog', [FrontendController::class, 'blog'])->name('blog.index');
Route::get('/blog/category/{category:slug}', [FrontendController::class, 'category'])->name('blog.category');
Route::get('/blog/{post:slug}', [FrontendController::class, 'post'])->name('blog.show');

Route::get('/robots.txt', function () {
    $lines = [
        'User-agent: *',
        'Allow: /',
        'Disallow: /admin',
        'Disallow: /login',
        '',
        'Sitemap: '.url('/sitemap.xml'),
        '',
    ];

    return response(implode("\n", $lines), 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
})->name('robots');

Route::get('/sitemap.xml', function () {
    $urls = [
        [url('/'), 'weekly', '1.0'],
        [route('blog.index'), 'weekly', '0.8'],
    ];

    foreach (Category::query()->where('is_active', true)->get() as $category) {
        $urls[] = [route('blog.category', $category), 'weekly', '0.5'];
    }

    foreach (Post::published()->get() as $post) {
        $urls[] = [route('blog.show', $post), 'monthly', '0.6'];
    }

    $body = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
    $body .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";

    foreach ($urls as [$loc, $freq, $priority]) {
        $body .= '    <url><loc>'.htmlspecialchars($loc, ENT_XML1).'</loc><changefreq>'.$freq.'</changefreq><priority>'.$priority.'</priority></url>'."\n";
    }

    $body .= '</urlset>';

    return response($body, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
})->name('sitemap');

Route::post('/contact/send', [ContactController::class, 'send'])->name('contact.send');

Route::middleware('auth')->group(function () {
    Route::get('/admin', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [SettingController::class, 'update'])->name('settings.update');

        Route::resource('services', ServiceController::class)->except(['show']);
        Route::resource('projects', ProjectController::class)->except(['show']);
        Route::resource('experiences', ExperienceController::class)->except(['show']);
        Route::resource('skills', SkillController::class)->except(['show']);
        Route::post('posts/images', [PostController::class, 'image'])->name('posts.images');
        Route::resource('posts', PostController::class)->except(['show']);
        Route::resource('categories', CategoryController::class)->except(['show']);

        Route::get('maintenance', [MaintenanceController::class, 'index'])->name('maintenance.index');
        Route::post('maintenance/cache', [MaintenanceController::class, 'cache'])->name('maintenance.cache');
        Route::post('maintenance/optimize', [MaintenanceController::class, 'optimize'])->name('maintenance.optimize');
        Route::post('maintenance/storage-link', [MaintenanceController::class, 'link'])->name('maintenance.link');
        Route::delete('maintenance/storage-link', [MaintenanceController::class, 'unlink'])->name('maintenance.unlink');

        Route::get('messages', [MessageController::class, 'index'])->name('messages.index');
        Route::patch('messages/{message}/read', [MessageController::class, 'read'])->name('messages.read');
        Route::delete('messages/{message}', [MessageController::class, 'destroy'])->name('messages.destroy');
    });
});

require __DIR__.'/auth.php';
