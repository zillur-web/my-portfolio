@extends('admin.layout')
@section('title', $experience->exists ? 'Edit job' : 'New job')
@section('content')
    <h1>{{ $experience->exists ? 'Edit job' : 'New job' }}</h1>
    <form class="card" method="POST" action="{{ $experience->exists ? route('admin.experiences.update', $experience) : route('admin.experiences.store') }}">
        @csrf
        @if ($experience->exists) @method('PUT') @endif
        <div class="form-grid">
            <div>
                <label for="title">Role</label>
                <input id="title" name="title" value="{{ old('title', $experience->title) }}" required>
            </div>
            <div>
                <label for="company">Company</label>
                <input id="company" name="company" value="{{ old('company', $experience->company) }}" required>
            </div>
            <div>
                <label for="period">Dates</label>
                <input id="period" name="period" value="{{ old('period', $experience->period) }}" required>
            </div>
            <div>
                <label for="sort_order">Order</label>
                <input id="sort_order" type="number" name="sort_order" value="{{ old('sort_order', $experience->sort_order) }}">
            </div>
            <div class="span-2">
                <label for="description">What you actually did</label>
                <textarea id="description" name="description" required>{{ old('description', $experience->description) }}</textarea>
            </div>
            <div class="span-2">
                <label for="tags">Tags, one per line</label>
                <textarea id="tags" name="tags">{{ old('tags', \App\Support\TextList::to($experience->tags)) }}</textarea>
            </div>
        </div>
        <label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $experience->is_active))> Show on the site</label>
        <div class="form-actions">
            <button class="btn" type="submit" data-tip="Save this job">
                @include('admin.partials.icon', ['name' => 'check'])
                <span>Save</span>
            </button>
            <a class="btn quiet" href="{{ route('admin.experiences.index') }}" data-tip="Back without saving">
                @include('admin.partials.icon', ['name' => 'x'])
                <span>Cancel</span>
            </a>
        </div>
    </form>
@endsection
