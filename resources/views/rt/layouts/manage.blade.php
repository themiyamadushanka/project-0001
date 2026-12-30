<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Manage @yield('title') · Ranathunga Technologies</title>
    <link rel="stylesheet" href="{{ asset('assets/store.css') }}">
</head>
<body class="backoffice">
<div id="office">
    <aside>
        <a class="brand block" aria-label="Store home" href="{{ url('/') }}"></a>
        <div class="sidebar">
            <a @class(['current' => request()->routeIs('admin.manage.products')]) href="{{ route('admin.manage.products') }}"><i data-lucide="package"></i>Products</a>
            <a @class(['current' => request()->routeIs('admin.manage.categories')]) href="{{ route('admin.manage.categories') }}"><i data-lucide="layers"></i>Categories</a>
        </div>
        <a class="link" href="{{ url('/') }}">View store</a>
    </aside>

    <main>
        <div class="flex items-center justify-between gap-4 mb-6 flex-wrap">
            <div>
                <p class="muted">Ranathunga Technologies · Store management</p>
                <h2>@yield('title')</h2>
            </div>
        </div>

        @if (session('status'))
            <div class="panel mb-6" style="background:#e8f9f2;border-color:#c5ecdb;color:#00724a">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="panel mb-6" style="background:#fff1f0;border-color:#ffccc7;color:#cf1322">{{ $errors->first() }}</div>
        @endif

        @yield('content')
    </main>
</div>
<script src="{{ asset('assets/lucide.min.js') }}"></script>
<script>lucide.createIcons();</script>
</body>
</html>
