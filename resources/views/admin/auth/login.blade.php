<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Log in · Portfolio</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,560&family=Source+Sans+3:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/admin/admin.css') }}">
</head>
<body>
<main class="main" style="max-width: 420px; margin: 8vh auto;">
    <h1>Welcome back</h1>
    <p class="lede">This is the private side of the site. The public page stays where it is.</p>
    @if ($errors->any())
        <ul class="errors">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif
    <form method="POST" action="{{ route('login') }}" class="card">
        @csrf
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
        <label for="password">Password</label>
        <input id="password" type="password" name="password" required>
        <label class="check"><input type="checkbox" name="remember"> Keep me logged in</label>
        <div style="margin-top: 1rem;">
            <button class="btn" type="submit" data-tip="Sign in">
                @include('admin.partials.icon', ['name' => 'login'])
                <span>Log in</span>
            </button>
            <a class="btn quiet" href="{{ route('home') }}" data-tip="Back to the public site">
                @include('admin.partials.icon', ['name' => 'external'])
                <span>Site</span>
            </a>
        </div>
    </form>
</main>
</body>
</html>
