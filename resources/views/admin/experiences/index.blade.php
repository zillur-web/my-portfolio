@extends('admin.layout')
@section('title', 'Experience')
@section('content')
    <div class="toolbar">
        <div>
            <h1>Experience</h1>
            <p class="lede">Jobs, in the order you want them read. Put the current one first.</p>
        </div>
        <a class="btn" href="{{ route('admin.experiences.create') }}" data-tip="Add a job">
            @include('admin.partials.icon', ['name' => 'plus'])
            <span>Add</span>
        </a>
    </div>
    <div class="card">
        <table>
            <tr><th>Order</th><th>Role</th><th>Visible</th><th></th></tr>
            @foreach ($experiences as $experience)
                <tr>
                    <td>{{ $experience->sort_order }}</td>
                    <td>{{ $experience->title }}<div class="muted">{{ $experience->company }}</div></td>
                    <td>{{ $experience->is_active ? 'Yes' : 'Hidden' }}</td>
                    <td class="row-actions">
                        <a class="btn icon-btn" href="{{ route('admin.experiences.edit', $experience) }}" data-tip="Edit" aria-label="Edit">
                            @include('admin.partials.icon', ['name' => 'pencil'])
                        </a>
                        <form method="POST" action="{{ route('admin.experiences.destroy', $experience) }}" onsubmit="return confirm('Remove this job?')">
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
