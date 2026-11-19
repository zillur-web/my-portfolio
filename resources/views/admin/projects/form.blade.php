@extends('admin.layout')
@section('title', $project->exists ? 'Edit project' : 'New project')
@section('content')
    <h1>{{ $project->exists ? 'Edit project' : 'New project' }}</h1>
    <form class="card" method="POST" enctype="multipart/form-data" action="{{ $project->exists ? route('admin.projects.update', $project) : route('admin.projects.store') }}">
        @csrf
        @if ($project->exists) @method('PUT') @endif
        <div class="form-grid">
            <div>
                <label for="title">Title</label>
                <input id="title" name="title" value="{{ old('title', $project->title) }}" required>
            </div>
            <div>
                <label for="category">Category</label>
                <input id="category" name="category" value="{{ old('category', $project->category) }}">
            </div>
            <div class="span-2">
                <label for="description">Description</label>
                <textarea id="description" name="description" required>{{ old('description', $project->description) }}</textarea>
            </div>
            <div>
                <label for="icon">Fallback mark</label>
                <input id="icon" name="icon" value="{{ old('icon', $project->icon) }}">
            </div>
            <div>
                <label for="sort_order">Order</label>
                <input id="sort_order" type="number" name="sort_order" value="{{ old('sort_order', $project->sort_order) }}">
            </div>
            <div class="span-2">
                <label for="gradient">Background if there is no photo</label>
                <input id="gradient" name="gradient" value="{{ old('gradient', $project->gradient) }}">
            </div>
            <div>
                <label for="live_url">Live link</label>
                <input id="live_url" type="url" name="live_url" value="{{ old('live_url', $project->live_url) }}">
            </div>
            <div>
                <label for="github_url">GitHub link</label>
                <input id="github_url" type="url" name="github_url" value="{{ old('github_url', $project->github_url) }}">
            </div>
            <div class="span-2">
                <label for="techs">Technologies, one per line</label>
                <textarea id="techs" name="techs">{{ old('techs', \App\Support\TextList::to($project->techs)) }}</textarea>
            </div>
            <div class="span-2">
                <label for="image">Photo</label>
                <input id="image" type="file" name="image" accept="image/*">
                @if ($project->image)
                    <img class="thumb" src="{{ asset('storage/'.$project->image) }}" alt="">
                    <label class="check"><input type="checkbox" name="remove_image" value="1"> Remove the current photo</label>
                @endif
            </div>
        </div>
        <label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $project->is_active))> Show on the site</label>
        <div class="form-actions">
            <button class="btn" type="submit" data-tip="Save this project">
                @include('admin.partials.icon', ['name' => 'check'])
                <span>Save</span>
            </button>
            <a class="btn quiet" href="{{ route('admin.projects.index') }}" data-tip="Back without saving">
                @include('admin.partials.icon', ['name' => 'x'])
                <span>Cancel</span>
            </a>
        </div>
    </form>
@endsection
