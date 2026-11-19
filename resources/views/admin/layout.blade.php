<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') · Portfolio</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,560;9..144,650&family=Source+Sans+3:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/admin/admin.css') }}?v=5">
</head>
<body>
<div class="shell">
    <aside class="side">
        <a class="brand" href="{{ route('dashboard') }}" data-tip="Overview">Studio</a>
        <a class="nav {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}" data-tip="Visitor numbers">
            @include('admin.partials.icon', ['name' => 'chart'])
            <span>Overview</span>
        </a>
        <a class="nav {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}" href="{{ route('admin.settings.edit') }}" data-tip="Edit the homepage on the page">
            @include('admin.partials.icon', ['name' => 'type'])
            <span>Homepage text</span>
        </a>
        <a class="nav {{ request()->routeIs('admin.services.*') ? 'active' : '' }}" href="{{ route('admin.services.index') }}" data-tip="What you offer">
            @include('admin.partials.icon', ['name' => 'grid'])
            <span>Services</span>
        </a>
        <a class="nav {{ request()->routeIs('admin.projects.*') ? 'active' : '' }}" href="{{ route('admin.projects.index') }}" data-tip="Work you have shipped">
            @include('admin.partials.icon', ['name' => 'folder'])
            <span>Projects</span>
        </a>
        <a class="nav {{ request()->routeIs('admin.experiences.*') ? 'active' : '' }}" href="{{ route('admin.experiences.index') }}" data-tip="Jobs and dates">
            @include('admin.partials.icon', ['name' => 'briefcase'])
            <span>Experience</span>
        </a>
        <a class="nav {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}" data-tip="Blog categories and subcategories">
            @include('admin.partials.icon', ['name' => 'folder'])
            <span>Categories</span>
        </a>
        <a class="nav {{ request()->routeIs('admin.posts.*') ? 'active' : '' }}" href="{{ route('admin.posts.index') }}" data-tip="Write and publish notes">
            @include('admin.partials.icon', ['name' => 'note'])
            <span>Blog</span>
        </a>
        <a class="nav {{ request()->routeIs('admin.skills.*') ? 'active' : '' }}" href="{{ route('admin.skills.index') }}" data-tip="Tools and percentages">
            @include('admin.partials.icon', ['name' => 'spark'])
            <span>Skills</span>
        </a>
        <a class="nav {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}" href="{{ route('admin.messages.index') }}" data-tip="Contact form inbox">
            @include('admin.partials.icon', ['name' => 'mail'])
            <span>Messages</span>
            @if(($unreadMessages ?? 0) > 0)<span class="badge">{{ $unreadMessages }}</span>@endif
        </a>
        <a class="nav {{ request()->routeIs('admin.maintenance.*') ? 'active' : '' }}" href="{{ route('admin.maintenance.index') }}" data-tip="Cache and storage link">
            @include('admin.partials.icon', ['name' => 'wrench'])
            <span>Maintenance</span>
        </a>
        <a class="nav" href="{{ route('home') }}" target="_blank" data-tip="Open the public site">
            @include('admin.partials.icon', ['name' => 'external'])
            <span>View site</span>
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="nav" type="submit" data-tip="Sign out">
                @include('admin.partials.icon', ['name' => 'logout'])
                <span>Log out</span>
            </button>
        </form>
    </aside>
    <main class="main">
        @if (! empty($seoIssues))
            <div class="seo-alert" role="alert">
                <strong>SEO needs a look</strong>
                <ul>
                    @foreach ($seoIssues as $issue)
                        <li>{{ $issue }}</li>
                    @endforeach
                </ul>
                <a class="btn quiet" href="{{ route('admin.settings.edit') }}" data-tip="Open homepage text">
                    @include('admin.partials.icon', ['name' => 'pencil'])
                    <span>Edit text</span>
                </a>
            </div>
        @endif
        @if (session('status'))
            <div class="flash">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <ul class="errors">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif
        @yield('content')
    </main>
</div>
</body>
</html>
