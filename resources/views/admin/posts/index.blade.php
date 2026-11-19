@extends('admin.layout')
@section('title', 'Blog')
@section('content')
    <div class="toolbar">
        <div>
            <h1>Blog</h1>
            <p class="lede">Notes you want people to read. A draft stays off the site until you publish it.</p>
        </div>
        <div class="form-actions" style="margin-top: 0;">
            <a class="btn quiet" href="{{ route('admin.categories.index') }}" data-tip="Categories and subcategories">
                @include('admin.partials.icon', ['name' => 'folder'])
                <span>Categories</span>
            </a>
            <a class="btn" href="{{ route('admin.posts.create') }}" data-tip="Write a note">
                @include('admin.partials.icon', ['name' => 'plus'])
                <span>Write</span>
            </a>
        </div>
    </div>
    <div class="card">
        <table>
            <tr><th>Note</th><th>Category</th><th>Status</th><th></th></tr>
            @forelse ($posts as $post)
                <tr>
                    <td>
                        {{ $post->title }}
                        <div class="muted">/blog/{{ $post->slug }}</div>
                    </td>
                    <td>{{ $post->category?->label() ?: '—' }}</td>
                    <td>{{ $post->is_published ? 'Published' : 'Draft' }}</td>
                    <td class="row-actions">
                        @if ($post->is_published)
                            <a class="btn icon-btn" href="{{ route('blog.show', $post) }}" target="_blank" data-tip="View on the site" aria-label="View on the site">
                                @include('admin.partials.icon', ['name' => 'external'])
                            </a>
                        @endif
                        <a class="btn icon-btn" href="{{ route('admin.posts.edit', $post) }}" data-tip="Edit" aria-label="Edit">
                            @include('admin.partials.icon', ['name' => 'pencil'])
                        </a>
                        <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" onsubmit="return confirm('Remove this note?')">
                            @csrf @method('DELETE')
                            <button class="btn icon-btn danger" type="submit" data-tip="Delete" aria-label="Delete">
                                @include('admin.partials.icon', ['name' => 'trash'])
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="muted">No notes yet.</td></tr>
            @endforelse
        </table>
    </div>
@endsection
