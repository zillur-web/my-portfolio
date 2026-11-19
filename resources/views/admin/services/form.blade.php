@extends('admin.layout')
@section('title', $service->exists ? 'Edit service' : 'New service')
@section('content')
    <h1>{{ $service->exists ? 'Edit service' : 'New service' }}</h1>
    <form class="card" method="POST" action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}">
        @csrf
        @if ($service->exists) @method('PUT') @endif
        <div class="form-grid">
            <div>
                <label for="icon">Icon</label>
                <input id="icon" name="icon" value="{{ old('icon', $service->icon) }}">
                <p class="help">A short mark, like ✎ or ৳. Emoji works too.</p>
            </div>
            <div>
                <label for="sort_order">Order</label>
                <input id="sort_order" type="number" name="sort_order" value="{{ old('sort_order', $service->sort_order) }}">
            </div>
            <div class="span-2">
                <label for="title">Title</label>
                <input id="title" name="title" value="{{ old('title', $service->title) }}" required>
            </div>
            <div class="span-2">
                <label for="description">Description</label>
                <textarea id="description" name="description" required>{{ old('description', $service->description) }}</textarea>
            </div>
        </div>
        <label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $service->is_active))> Show on the site</label>
        <div class="form-actions">
            <button class="btn" type="submit" data-tip="Save this service">
                @include('admin.partials.icon', ['name' => 'check'])
                <span>Save</span>
            </button>
            <a class="btn quiet" href="{{ route('admin.services.index') }}" data-tip="Back without saving">
                @include('admin.partials.icon', ['name' => 'x'])
                <span>Cancel</span>
            </a>
        </div>
    </form>
@endsection
