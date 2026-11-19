@extends('admin.layout')
@section('title', $category->exists ? 'Edit category' : 'New category')
@section('content')
    <h1>{{ $category->exists ? 'Edit category' : 'New category' }}</h1>
    <p class="lede">Leave the parent empty for a top-level category. Pick a parent to make a subcategory.</p>
    <form class="card" method="POST" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
        @csrf
        @if ($category->exists) @method('PUT') @endif
        <div class="form-grid">
            <div>
                <label for="name">Name</label>
                <input id="name" name="name" value="{{ old('name', $category->name) }}" required>
            </div>
            <div>
                <label for="parent_id">Parent category</label>
                <select id="parent_id" name="parent_id">
                    <option value="">None — this is a category</option>
                    @foreach ($parents as $parent)
                        <option value="{{ $parent->id }}" @selected((string) old('parent_id', $category->parent_id) === (string) $parent->id)>{{ $parent->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="slug">Link</label>
                <input id="slug" name="slug" value="{{ old('slug', $category->slug) }}" placeholder="left blank, it follows the name">
            </div>
            <div>
                <label for="sort_order">Order</label>
                <input id="sort_order" type="number" name="sort_order" value="{{ old('sort_order', $category->sort_order) }}">
            </div>
        </div>
        <label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->is_active))> Show on the site</label>
        <div class="form-actions">
            <button class="btn" type="submit" data-tip="Save category">
                @include('admin.partials.icon', ['name' => 'check'])
                <span>Save</span>
            </button>
            <a class="btn quiet" href="{{ route('admin.categories.index') }}" data-tip="Back without saving">
                @include('admin.partials.icon', ['name' => 'x'])
                <span>Cancel</span>
            </a>
        </div>
    </form>
@endsection
