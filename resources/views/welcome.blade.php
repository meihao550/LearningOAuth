<!DOCTYPE html>
<header>
    <title>Laravel Socialite Example</title>
</header>
<body>
    <h1>Laravel Socialite Example</h1>
    <a href="/auth/redirect">Login with GitHub</a>
    <p> {{ Auth::user()->name ?? 'Guest' }}</p>
</body>