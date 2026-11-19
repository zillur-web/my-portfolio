@extends('admin.layout')
@section('title', 'Messages')
@section('content')
    <h1>Messages</h1>
    <p class="lede">What people sent from the contact form. Email still goes out if the mail settings work; a copy always stays here.</p>
    <div class="card">
        @forelse ($messages as $message)
            <article style="padding: 0.8rem 0; border-bottom: 1px solid var(--line);">
                <strong>{{ $message->name }}</strong>
                <span class="muted">· {{ $message->email }}</span>
                @if (! $message->read_at)<span class="pill new">New</span>@endif
                <div>{{ $message->subject }} @if($message->service)<span class="muted">· {{ $message->service }}</span>@endif</div>
                <p>{{ $message->message }}</p>
                <div class="muted">{{ $message->created_at->format('d M Y, H:i') }}</div>
                <div class="row-actions" style="margin-top: 0.4rem;">
                    @if (! $message->read_at)
                        <form method="POST" action="{{ route('admin.messages.read', $message) }}">
                            @csrf @method('PATCH')
                            <button class="btn icon-btn good" type="submit" data-tip="Mark as read" aria-label="Mark as read">
                                @include('admin.partials.icon', ['name' => 'check'])
                            </button>
                        </form>
                    @endif
                    <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" onsubmit="return confirm('Delete this message?')">
                        @csrf @method('DELETE')
                        <button class="btn icon-btn danger" type="submit" data-tip="Delete" aria-label="Delete">
                            @include('admin.partials.icon', ['name' => 'trash'])
                        </button>
                    </form>
                </div>
            </article>
        @empty
            <p class="muted">No messages yet.</p>
        @endforelse
        <div class="pager">{{ $messages->links() }}</div>
    </div>
@endsection
