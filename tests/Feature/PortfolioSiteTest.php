<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use App\Services\VisitLog;
use Database\Seeders\PortfolioSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortfolioSiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        app(VisitLog::class)->flush();
    }

    public function test_homepage_uses_saved_copy_and_is_indexable(): void
    {
        $this->seed(PortfolioSeeder::class);

        $this->get('/')
            ->assertOk()
            ->assertSee('I like the unglamorous')
            ->assertSee('Gammaflix IPTV / OTT')
            ->assertSee('Gamma Soft Ltd')
            ->assertSee('<link rel="canonical"', false)
            ->assertSee('application/ld+json', false)
            ->assertSee('<main>', false)
            ->assertDontSee('noindex', false);

        $this->get('/robots.txt')->assertOk()->assertSee('Sitemap:');
        $this->get('/sitemap.xml')->assertOk()->assertSee('<urlset', false);

        $this->assertSame(1, app(VisitLog::class)->count());
        $this->assertFileExists(app(VisitLog::class)->path());
    }

    public function test_admin_browsing_is_not_counted_as_a_visit(): void
    {
        $this->seed(PortfolioSeeder::class);
        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin')->assertOk()->assertDontSee('SEO needs a look');

        $this->assertSame(0, app(VisitLog::class)->count());
    }

    public function test_dashboard_warns_when_the_title_is_too_short(): void
    {
        $this->seed(PortfolioSeeder::class);
        Setting::query()->where('key', 'meta_title')->update(['value' => 'Hi']);
        Setting::flushCache();

        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/admin')
            ->assertOk()
            ->assertSee('SEO needs a look')
            ->assertSee('Page title is too short');
    }

    public function test_guests_are_sent_to_login(): void
    {
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_homepage_text_is_edited_on_the_live_page(): void
    {
        $this->seed(PortfolioSeeder::class);
        $user = User::factory()->create();

        $this->get('/')->assertDontSee('contenteditable', false);

        $this->actingAs($user)
            ->get('/admin/settings')
            ->assertOk()
            ->assertSee('contenteditable', false)
            ->assertSee('Click any text on the page and type.')
            ->assertSee('I like the unglamorous')
            ->assertDontSee('<h1>Homepage text</h1>', false);
    }

    public function test_an_admin_can_upload_a_cv_for_visitors_to_download(): void
    {
        Storage::fake('public');
        $this->seed(PortfolioSeeder::class);
        $user = User::factory()->create();

        $this->get('/')->assertDontSee('Download CV');
        $this->get(route('cv.download'))->assertNotFound();

        $this->actingAs($user)->put('/admin/settings', [
            'cv' => UploadedFile::fake()->create('zillur-cv.pdf', 40, 'application/pdf'),
        ])->assertRedirect(route('admin.settings.edit'));

        $this->get('/')->assertOk()->assertSee('Download CV')->assertSee(route('cv.download'), false);
        $this->get(route('cv.download'))->assertOk()->assertDownload('zillur-cv.pdf');
    }

    public function test_an_admin_can_add_a_service(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/admin/services', [
            'icon' => '✎',
            'title' => 'A second pair of eyes',
            'description' => 'I read the messy parts and leave notes you can act on.',
            'sort_order' => 1,
            'is_active' => 1,
        ])->assertRedirect(route('admin.services.index'));

        $this->assertDatabaseHas('services', [
            'title' => 'A second pair of eyes',
        ]);

        $this->assertTrue(Service::query()->where('title', 'A second pair of eyes')->first()->is_active);
    }

    public function test_a_post_can_hold_formatted_text_and_an_uploaded_photo(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $upload = $this->actingAs($user)->post('/admin/posts/images', [
            'image' => UploadedFile::fake()->image('desk.jpg', 40, 40),
        ]);

        $upload->assertOk();
        $url = $upload->json('url');
        $this->assertIsString($url);
        $this->assertStringContainsString('/storage/posts/', $url);

        $this->post('/admin/posts', [
            'title' => 'A photo in the middle',
            'body' => '<p>Hello <strong>there</strong></p><script>alert(1)</script><p><img src="'.$url.'" alt="Desk"></p>',
            'is_published' => 1,
        ])->assertRedirect(route('admin.posts.index'));

        $this->get('/blog/a-photo-in-the-middle')
            ->assertOk()
            ->assertSee('<strong>there</strong>', false)
            ->assertSee('alt="Desk"', false)
            ->assertDontSee('alert(1)', false);
    }

    public function test_a_post_can_use_a_cover_template(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/admin/posts', [
            'title' => 'A cover story',
            'body' => '<p>The photo sits behind the title.</p>',
            'template' => 'feature',
            'excerpt' => 'A wider opening.',
            'is_published' => 1,
        ])->assertRedirect(route('admin.posts.index'));

        $this->get('/blog/a-cover-story')
            ->assertOk()
            ->assertSee('post-shell is-feature', false)
            ->assertSee('A wider opening.');
    }

    public function test_an_admin_can_publish_a_note(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/admin/posts', [
            'title' => 'A Tuesday bug',
            'excerpt' => 'The report was off by one taka, and it took the whole afternoon to see why.',
            'body' => "The report was off by one taka.\n\nI traced it to a rounding line that only showed up after the third branch closed.",
            'is_published' => 1,
        ])->assertRedirect(route('admin.posts.index'));

        $this->get('/blog')->assertOk()->assertSee('A Tuesday bug');
        $this->get('/blog/a-tuesday-bug')->assertOk()->assertSee('rounding line');
        $this->get('/sitemap.xml')->assertSee('/blog/a-tuesday-bug');
        $this->get('/')->assertSee('A Tuesday bug');
    }

    public function test_a_draft_note_stays_off_the_site(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/admin/posts', [
            'title' => 'Not yet',
            'body' => 'Still thinking this one through before anyone else reads it.',
        ])->assertRedirect(route('admin.posts.index'));

        $this->assertFalse(Post::query()->where('title', 'Not yet')->first()->is_published);
        $this->get('/blog/not-yet')->assertNotFound();
        $this->get('/blog')->assertDontSee('Not yet');
    }

    public function test_a_note_can_sit_under_a_subcategory(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/admin/categories', [
            'name' => 'Laravel',
            'is_active' => 1,
        ])->assertRedirect(route('admin.categories.index'));

        $parent = Category::query()->where('name', 'Laravel')->first();

        $this->post('/admin/categories', [
            'name' => 'Queues',
            'parent_id' => $parent->id,
            'is_active' => 1,
        ])->assertRedirect(route('admin.categories.index'));

        $child = Category::query()->where('name', 'Queues')->first();

        $this->post('/admin/categories', [
            'name' => 'Too deep',
            'parent_id' => $child->id,
            'is_active' => 1,
        ])->assertSessionHasErrors('parent_id');

        $this->post('/admin/posts', [
            'title' => 'A job that waited',
            'body' => 'The queue only moved after the worker was actually running on the server.',
            'category_id' => $child->id,
            'is_published' => 1,
        ])->assertRedirect(route('admin.posts.index'));

        $this->get('/blog/category/laravel')->assertOk()->assertSee('A job that waited');
        $this->get('/blog/category/queues')->assertOk()->assertSee('A job that waited');
        $this->get('/blog/a-job-that-waited')->assertOk()->assertSee('Laravel / Queues');
    }
}
