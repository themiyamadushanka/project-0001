<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · Ranathunga Technologies</title>
    <link rel="stylesheet" href="{{ asset('assets/shop.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/auth.css') }}">
    <script defer src="{{ asset('assets/lucide.min.js') }}"></script>
    <script defer src="{{ asset('assets/auth.js') }}"></script>
</head>
<body class="auth">
    <header class="wrap bar">
        <a class="brand" href="{{ route('home') }}" aria-label="Ranathunga Technologies"></a>
        <a class="inline" href="{{ route('home') }}"><i data-lucide="arrow-left"></i> Back to store</a>
    </header>
    <main class="auth-shell">
        <aside>
            <span class="eyebrow">Ranathunga Technologies</span>
            <h2>Build your<br>next setup.</h2>
        </aside>
        <section>
            <h1>@yield('title')</h1>
            @if (session('status'))
                <p role="status">{{ session('status') }}</p>
            @endif
            @yield('form')
        </section>
    </main>
</body>
</html>
