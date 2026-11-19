@extends('admin.layout')
@section('title', 'Maintenance')
@section('content')
    <h1>Maintenance</h1>
    <p class="lede">Clear cached files, or remove the public storage link. Uploaded images stay in storage. Only the link in the public folder is removed.</p>

    <div class="maint">
        <section class="card">
            <h2>Cache</h2>
            <p class="muted">Clears the application cache, including saved homepage text.</p>
            <form method="POST" action="{{ route('admin.maintenance.cache') }}">
                @csrf
                <button class="btn" type="submit">Clear cache</button>
            </form>
        </section>

        <section class="card">
            <h2>Optimize clear</h2>
            <p class="muted">Runs <code>optimize:clear</code>. That drops config, route, view, and application caches.</p>
            <form method="POST" action="{{ route('admin.maintenance.optimize') }}" onsubmit="return confirm('Clear all Laravel caches?')">
                @csrf
                <button class="btn" type="submit">Run optimize:clear</button>
            </form>
        </section>

        <section class="card">
            <h2>Storage link</h2>
            @if ($storage['linked'])
                <p>Linked<span class="muted"> · {{ $storage['target'] }}</span></p>
            @else
                <p class="muted">No storage link. Uploaded files will not show on the public site until you create one.</p>
            @endif
            <div class="row-actions" style="margin-top: 0.8rem;">
                <form method="POST" action="{{ route('admin.maintenance.link') }}">
                    @csrf
                    <button class="btn quiet" type="submit">Create link</button>
                </form>
                <form method="POST" action="{{ route('admin.maintenance.unlink') }}" onsubmit="return confirm('Remove the public/storage link? Uploaded files stay where they are.')">
                    @csrf
                    @method('DELETE')
                    <button class="btn danger" type="submit">Unlink</button>
                </form>
            </div>
        </section>
    </div>
@endsection
