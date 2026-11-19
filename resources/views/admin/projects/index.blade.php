@extends('admin.layout')
@section('title', 'Projects')
@section('content')
    <div class="toolbar">
        <div>
            <h1>Projects</h1>
            <p class="lede">The cards in the selected-work section.</p>
        </div>
        <a class="btn" href="{{ route('admin.projects.create') }}" data-tip="Add a project">
            @include('admin.partials.icon', ['name' => 'plus'])
            <span>Add</span>
        </a>
    </div>
    <div class="card">
        <table>
            <tr><th>Order</th><th>Project</th><th>Visible</th><th></th></tr>
            @foreach ($projects as $project)
                <tr>
                    <td>{{ $project->sort_order }}</td>
                    <td>{{ $project->title }}<div class="muted">{{ $project->category }}</div></td>
                    <td>{{ $project->is_active ? 'Yes' : 'Hidden' }}</td>
                    <td class="row-actions">
                        <a class="btn icon-btn" href="{{ route('admin.projects.edit', $project) }}" data-tip="Edit" aria-label="Edit">
                            @include('admin.partials.icon', ['name' => 'pencil'])
                        </a>
                        <form method="POST" action="{{ route('admin.projects.destroy', $project) }}" onsubmit="return confirm('Remove this project?')">
                            @csrf @method('DELETE')
                            <button class="btn icon-btn danger" type="submit" data-tip="Delete" aria-label="Delete">
                                @include('admin.partials.icon', ['name' => 'trash'])
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
@endsection
