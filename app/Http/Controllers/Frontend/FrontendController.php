<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Experience;
use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Skill;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FrontendController extends Controller
{
    public function index(): View
    {
        return view('frontend.pages.index', $this->homeData());
    }

    public function editor(): View
    {
        return view('frontend.pages.index', [
            ...$this->homeData(),
            'editing' => true,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function homeData(): array
    {
        $site = Setting::allCached();
        $skills = Skill::query()->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get()->groupBy('category');

        return [
            'pageTitle' => $site['meta_title'] ?? 'Zillur Rahman',
            'services' => Service::query()->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get(),
            'projects' => Project::query()->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get(),
            'experiences' => Experience::query()->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get(),
            'skillColumns' => $skills->split(2),
            'codeSkills' => $skills->flatten()->take(12),
            'posts' => Post::published()->with('category.parent')->take(3)->get(),
        ];
    }

    public function cv(): StreamedResponse
    {
        $settings = Setting::allCached();
        $path = $settings['cv_path'] ?? '';
        $name = basename((string) ($settings['cv_name'] ?? 'CV.pdf'));

        abort_unless(
            is_string($path)
            && str_starts_with($path, 'cv/')
            && ! str_contains($path, '..')
            && Storage::disk('public')->exists($path),
            404,
        );

        if ($name === '' || $name === '.' || $name === '..') {
            $name = 'CV.pdf';
        }

        return Storage::disk('public')->download($path, $name);
    }

    public function blog(): View
    {
        return view('frontend.pages.blog', [
            'metaTitle' => 'Blog — '.($this->name()),
            'metaDescription' => 'Notes from '.$this->name().' on Laravel, PHP, shops, payments, and the bugs that took an afternoon.',
            'canonical' => route('blog.index'),
            'posts' => Post::published()->with('category.parent')->get(),
            'topics' => $this->topics(),
            'current' => null,
        ]);
    }

    public function category(Category $category): View
    {
        abort_unless($category->is_active, 404);
        $category->load('parent');

        if ($category->parent && ! $category->parent->is_active) {
            abort(404);
        }

        return view('frontend.pages.blog', [
            'metaTitle' => $category->label().' — '.$this->name(),
            'metaDescription' => 'Notes filed under '.$category->label().'.',
            'canonical' => route('blog.category', $category),
            'posts' => Post::published()->with('category.parent')->inCategory($category)->get(),
            'topics' => $this->topics(),
            'current' => $category,
        ]);
    }

    public function post(Post $post): View
    {
        abort_unless($post->is_published && ($post->published_at === null || $post->published_at->lte(now())), 404);
        $post->load('category.parent');

        return view('frontend.pages.post', [
            'metaTitle' => $post->title.' — '.$this->name(),
            'metaDescription' => $post->summary(),
            'canonical' => route('blog.show', $post),
            'metaImage' => $post->image ? asset('storage/'.$post->image) : asset('assets/frontend/images/me.png'),
            'ogType' => 'article',
            'post' => $post,
        ]);
    }

    /**
     * @return Collection<int, Category>
     */
    private function topics()
    {
        return Category::query()
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->with(['children' => fn ($query) => $query->where('is_active', true)])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }

    private function name(): string
    {
        $site = Setting::allCached();

        return trim(($site['first_name'] ?? 'Zillur').' '.($site['last_name'] ?? 'Rahman'));
    }
}
