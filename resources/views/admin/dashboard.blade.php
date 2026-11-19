@extends('admin.layout')
@section('title', 'Overview')
@section('content')
    <h1>How the site is doing</h1>
    <p class="lede">A visit is one page load. A visitor is one person, counted once even if they refresh. Admin browsing is left out, and the same page is not counted again for 30 minutes. These counts are stored in a JSON file, not the database.</p>

    <div class="stats">
        <div class="card stat"><b>{{ $viewsToday }}</b><span>Page views today · {{ $visitorsToday }} visitors</span></div>
        <div class="card stat"><b>{{ $viewsWeek }}</b><span>Views in 7 days · {{ $visitorsWeek }} visitors</span></div>
        <div class="card stat"><b>{{ $viewsMonth }}</b><span>Views in 30 days · {{ $visitorsMonth }} visitors</span></div>
        <div class="card stat"><b>{{ $visitorsAll }}</b><span>Visitors all time · {{ $viewsAll }} views</span></div>
    </div>

    <div class="split">
        <section class="card">
            <h2>Last 14 days</h2>
            <div class="bars">
                @foreach ($series as $day)
                    <div class="bar" title="{{ $day['views'] }} views, {{ $day['visitors'] }} visitors">
                        <i style="height: {{ max(2, (int) round(($day['views'] / $peak) * 120)) }}px"></i>
                        <em>{{ $day['label'] }}</em>
                    </div>
                @endforeach
            </div>
        </section>
        <section class="card">
            <h2>On the site</h2>
            <p>{{ $services }} services · {{ $projects }} projects · {{ $experiences }} jobs · {{ $posts }} notes</p>
            <p>{{ $unread }} unread {{ $unread === 1 ? 'message' : 'messages' }}</p>
            <p>
                <a class="btn quiet" href="{{ route('admin.messages.index') }}" data-tip="Open the inbox">
                    @include('admin.partials.icon', ['name' => 'inbox'])
                    <span>Inbox</span>
                </a>
            </p>
        </section>
    </div>

    <div class="split" style="margin-top: 0.8rem;">
        <section class="card">
            <h2>Pages people open</h2>
            <table>
                <tr><th>Page</th><th>Views</th><th>Visitors</th></tr>
                @forelse ($topPages as $page)
                    <tr>
                        <td>{{ $page->path }}</td>
                        <td>{{ $page->views }}</td>
                        <td>{{ $page->visitors }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="muted">No visits yet. Open the public site in a private window.</td></tr>
                @endforelse
            </table>
        </section>
        <section class="card">
            <h2>Browsers</h2>
            @forelse ($browsers as $browser)
                <p>{{ $browser->browser ?: 'Unknown' }} · {{ $browser->views }}</p>
            @empty
                <p class="muted">Nothing recorded yet.</p>
            @endforelse
            <h2 style="margin-top: 1.2rem;">Where they came from</h2>
            @forelse ($topReferrers as $ref)
                <p style="word-break: break-all;">{{ $ref->referrer }} · {{ $ref->views }}</p>
            @empty
                <p class="muted">Direct visits only, so far.</p>
            @endforelse
        </section>
    </div>

    <section class="card" style="margin-top: 0.8rem;">
        <h2>Latest visits</h2>
        <table>
            <tr><th>When</th><th>Page</th><th>Browser</th><th>From</th></tr>
            @forelse ($recent as $visit)
                <tr>
                    <td>{{ $visit->created_at->diffForHumans() }}</td>
                    <td>{{ $visit->path }}</td>
                    <td>{{ $visit->browser }}</td>
                    <td>{{ $visit->referrer ?: 'Direct' }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="muted">The first visitor has not arrived.</td></tr>
            @endforelse
        </table>
    </section>
@endsection
