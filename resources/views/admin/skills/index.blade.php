@extends('admin.layout')
@section('title', 'Skills')
@section('content')
    <div class="toolbar">
        <div>
            <h1>Skills</h1>
            <p class="lede">Grouped by the category name. Same spelling keeps them in one block.</p>
        </div>
        <a class="btn" href="{{ route('admin.skills.create') }}" data-tip="Add a skill">
            @include('admin.partials.icon', ['name' => 'plus'])
            <span>Add</span>
        </a>
    </div>
    <div class="card">
        <table>
            <tr><th>Order</th><th>Skill</th><th></th><th></th></tr>
            @foreach ($skills as $skill)
                <tr>
                    <td>{{ $skill->sort_order }}</td>
                    <td>{{ $skill->name }}<div class="muted">{{ $skill->category }}</div></td>
                    <td>{{ $skill->percent }}% · {{ $skill->is_active ? 'Shown' : 'Hidden' }}</td>
                    <td class="row-actions">
                        <a class="btn icon-btn" href="{{ route('admin.skills.edit', $skill) }}" data-tip="Edit" aria-label="Edit">
                            @include('admin.partials.icon', ['name' => 'pencil'])
                        </a>
                        <form method="POST" action="{{ route('admin.skills.destroy', $skill) }}" onsubmit="return confirm('Remove this skill?')">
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
