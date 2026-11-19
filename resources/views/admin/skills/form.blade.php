@extends('admin.layout')
@section('title', $skill->exists ? 'Edit skill' : 'New skill')
@section('content')
    <h1>{{ $skill->exists ? 'Edit skill' : 'New skill' }}</h1>
    <form class="card" method="POST" action="{{ $skill->exists ? route('admin.skills.update', $skill) : route('admin.skills.store') }}">
        @csrf
        @if ($skill->exists) @method('PUT') @endif
        <div class="form-grid">
            <div>
                <label for="category">Category</label>
                <input id="category" name="category" value="{{ old('category', $skill->category) }}" required>
            </div>
            <div>
                <label for="name">Name</label>
                <input id="name" name="name" value="{{ old('name', $skill->name) }}" required>
            </div>
            <div>
                <label for="percent">Percent</label>
                <input id="percent" type="number" min="0" max="100" name="percent" value="{{ old('percent', $skill->percent) }}" required>
            </div>
            <div>
                <label for="sort_order">Order</label>
                <input id="sort_order" type="number" name="sort_order" value="{{ old('sort_order', $skill->sort_order) }}">
            </div>
        </div>
        <label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $skill->is_active))> Show on the site</label>
        <div class="form-actions">
            <button class="btn" type="submit" data-tip="Save this skill">
                @include('admin.partials.icon', ['name' => 'check'])
                <span>Save</span>
            </button>
            <a class="btn quiet" href="{{ route('admin.skills.index') }}" data-tip="Back without saving">
                @include('admin.partials.icon', ['name' => 'x'])
                <span>Cancel</span>
            </a>
        </div>
    </form>
@endsection
