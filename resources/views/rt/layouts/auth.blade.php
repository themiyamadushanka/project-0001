<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · Ranathunga Technologies</title>
    <link rel="stylesheet" href="{{ asset('assets/auth.css') }}">
    <script defer src="{{ asset('assets/lucide.min.js') }}"></script>
    <script defer src="{{ asset('assets/auth.js') }}"></script>
</head>
<body>
    <header>
        <a class="brand" href="{{ route('home') }}">
            <span>Ranathunga<br><b>Technologies</b></span>
        </a>
        <a class="back" href="{{ route('home') }}"><i data-lucide="arrow-left"></i> Back to store</a>
    </header>

    <div class="keys" aria-hidden="true">
        <span class="command"><i data-lucide="command"></i></span>
        <span class="shift"><i data-lucide="arrow-big-up"></i></span>
        <span class="plus"><i data-lucide="plus"></i></span>
        <span class="enter"><i data-lucide="corner-down-left"></i></span>
    </div>

    <main>
        <div class="badge"><i data-lucide="@yield('icon')"></i></div>
        <h1>@yield('title')</h1>
        <p class="intro">@yield('intro')</p>

        @if (session('status'))
            <p class="notice" role="status">{{ session('status') }}</p>
        @endif

        @yield('form')
        <p class="switch">@yield('switch')</p>
    </main>
</body>
</html>
