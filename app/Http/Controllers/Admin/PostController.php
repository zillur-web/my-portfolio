<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Support\PostHtml;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(): View
    {
        return view('admin.posts.index', [
            'posts' => Post::query()->with('category.parent')->latest()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.posts.form', [
            'post' => new Post([
                'is_published' => true,
                'published_at' => now(),
                'template' => 'essay',
            ]),
            'categories' => $this->categories(),
            'editorBody' => '',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Post::query()->create($this->validated($request));

        return redirect()->route('admin.posts.index')->with('status', 'Note saved.');
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.form', [
            'post' => $post,
            'categories' => $this->categories(),
            'editorBody' => app(PostHtml::class)->forEditor((string) $post->body),
        ]);
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $data = $this->validated($request, $post);

        if ($request->boolean('remove_image') && $post->image) {
            Storage::disk('public')->delete($post->image);
            $data['image'] = null;
        }

        $post->update($data);

        return redirect()->route('admin.posts.index')->with('status', 'Note updated.');
    }

    public function image(Request $request): JsonResponse
    {
        $request->validate([
            'image' => ['required', 'image', 'max:4096'],
        ]);

        $path = $request->file('image')->store('posts', 'public');

        return response()->json([
            'url' => asset('storage/'.$path),
        ]);
    }

    public function destroy(Post $post): RedirectResponse
    {
        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }

        $post->delete();

        return redirect()->route('admin.posts.index')->with('status', 'Note removed.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?Post $post = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'slug' => ['nullable', 'string', 'max:180'],
            'excerpt' => ['nullable', 'string', 'max:400'],
            'body' => ['required', 'string', 'max:20000'],
            'published_at' => ['nullable', 'date'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'template' => ['nullable', 'string', Rule::in(array_keys(Post::templates()))],
            'image' => ['nullable', 'image', 'max:4096'],
        ]);

        $html = app(PostHtml::class);
        $data['body'] = $html->sanitize($data['body']);

        if ($html->isEmpty($data['body'])) {
            throw ValidationException::withMessages([
                'body' => 'Write the post before saving.',
            ]);
        }

        $data['is_published'] = $request->boolean('is_published');
        $data['slug'] = $data['slug'] ?? '';
        $data['published_at'] = $data['published_at'] ?? null;
        $data['category_id'] = $data['category_id'] ?? null;
        $data['template'] = $data['template'] ?: 'essay';

        if ($request->hasFile('image')) {
            if ($post?->image) {
                Storage::disk('public')->delete($post->image);
            }

            $data['image'] = $request->file('image')->store('posts', 'public');
        } else {
            unset($data['image']);
        }

        return $data;
    }

    /**
     * @return Collection<int, Category>
     */
    private function categories()
    {
        return Category::query()
            ->whereNull('parent_id')
            ->with('children')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }
}
