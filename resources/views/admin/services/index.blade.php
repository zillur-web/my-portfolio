@extends('admin.layout')
@section('title', 'Services')
@section('content')
    <div class="toolbar">
        <div>
            <h1>Services</h1>
            <p class="lede">These cards show up under “Work I take on”.</p>
        </div>
        <a class="btn" href="{{ route('admin.services.create') }}" data-tip="Add a service">
            @include('admin.partials.icon', ['name' => 'plus'])
            <span>Add</span>
        </a>
    </div>
    <div class="card">
        <table>
            <tr><th>Order</th><th>Service</th><th>Visible</th><th></th></tr>
            @foreach ($services as $service)
                <tr>
                    <td>{{ $service->sort_order }}</td>
                    <td>{{ $service->icon }} {{ $service->title }}</td>
                    <td>{{ $service->is_active ? 'Yes' : 'Hidden' }}</td>
                    <td class="row-actions">
                        <a class="btn icon-btn" href="{{ route('admin.services.edit', $service) }}" data-tip="Edit" aria-label="Edit">
                            @include('admin.partials.icon', ['name' => 'pencil'])
                        </a>
                        <form method="POST" action="{{ route('admin.services.destroy', $service) }}" onsubmit="return confirm('Remove this service?')">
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
