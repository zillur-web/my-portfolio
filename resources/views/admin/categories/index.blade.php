@extends('admin.layout')
@section('title', 'Categories')
@section('content')
    <div class="toolbar">
        <div>
            <h1>Categories</h1>
            <p class="lede">A category can hold subcategories. A note is filed under one of them.</p>
        </div>
        <div class="form-actions" style="margin-top: 0;">
            <a class="btn quiet" href="{{ route('admin.posts.index') }}" data-tip="Back to notes">
                @include('admin.partials.icon', ['name' => 'note'])
                <span>Notes</span>
            </a>
            <a class="btn" href="{{ route('admin.categories.create') }}" data-tip="Add a category">
                @include('admin.partials.icon', ['name' => 'plus'])
                <span>Add</span>
            </a>
        </div>
    </div>
    <div class="card">
        <table>
            <tr><th>Name</th><th>Visible</th><th></th></tr>
            @forelse ($categories as $category)
                <tr>
                    <td>{{ $category->name }}<div class="muted">/blog/category/{{ $category->slug }}</div></td>
                    <td>{{ $category->is_active ? 'Yes' : 'Hidden' }}</td>
                    <td class="row-actions">
                        <a class="btn icon-btn" href="{{ route('admin.categories.edit', $category) }}" data-tip="Edit" aria-label="Edit">
                            @include('admin.partials.icon', ['name' => 'pencil'])
                        </a>
                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Remove this category?')">
                            @csrf @method('DELETE')
                            <button class="btn icon-btn danger" type="submit" data-tip="Delete" aria-label="Delete">
                                @include('admin.partials.icon', ['name' => 'trash'])
                            </button>
                        </form>
                    </td>
                </tr>
                @foreach ($category->children as $child)
                    <tr>
                        <td style="padding-left: 1.6rem;">{{ $child->name }}<div class="muted">Subcategory of {{ $category->name }}</div></td>
                        <td>{{ $child->is_active ? 'Yes' : 'Hidden' }}</td>
                        <td class="row-actions">
                            <a class="btn icon-btn" href="{{ route('admin.categories.edit', $child) }}" data-tip="Edit" aria-label="Edit">
                                @include('admin.partials.icon', ['name' => 'pencil'])
                            </a>
                            <form method="POST" action="{{ route('admin.categories.destroy', $child) }}" onsubmit="return confirm('Remove this subcategory?')">
                                @csrf @method('DELETE')
                                <button class="btn icon-btn danger" type="submit" data-tip="Delete" aria-label="Delete">
                                    @include('admin.partials.icon', ['name' => 'trash'])
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            @empty
                <tr><td colspan="3" class="muted">No categories yet.</td></tr>
            @endforelse
        </table>
    </div>
@endsection
