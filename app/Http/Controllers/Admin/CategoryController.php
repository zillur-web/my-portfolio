<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.categories.index', [
            'categories' => Category::query()
                ->whereNull('parent_id')
                ->with('children')
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.categories.form', [
            'category' => new Category([
                'sort_order' => (int) Category::query()->max('sort_order') + 1,
                'is_active' => true,
            ]),
            'parents' => $this->parents(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Category::query()->create($this->validated($request));

        return redirect()->route('admin.categories.index')->with('status', 'Category saved.');
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.form', [
            'category' => $category,
            'parents' => $this->parents($category),
        ]);
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $category->update($this->validated($request, $category));

        return redirect()->route('admin.categories.index')->with('status', 'Category updated.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->children()->exists() || $category->posts()->exists()) {
            return back()->with('status', 'Move or remove the notes and subcategories under this first.');
        }

        $category->delete();

        return redirect()->route('admin.categories.index')->with('status', 'Category removed.');
    }

    /**
     * @return Collection<int, Category>
     */
    private function parents(?Category $except = null)
    {
        return Category::query()
            ->whereNull('parent_id')
            ->when($except, fn ($query) => $query->whereKeyNot($except->id))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?Category $category = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'slug' => ['nullable', 'string', 'max:120'],
            'parent_id' => [
                'nullable',
                Rule::exists('categories', 'id')->whereNull('parent_id'),
                Rule::notIn(array_filter([$category?->id])),
            ],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        if ($category?->children()->exists() && filled($data['parent_id'] ?? null)) {
            $request->validate([
                'parent_id' => ['prohibited'],
            ], [
                'parent_id.prohibited' => 'A category that already has subcategories stays at the top.',
            ]);
        }

        $data['parent_id'] = $data['parent_id'] ?? null;
        $data['slug'] = $data['slug'] ?? '';
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
