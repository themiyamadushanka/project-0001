<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title', 'Ranathunga Technologies')</title>
    <link rel="stylesheet" href="{{ asset('assets/store.css') }}">
</head>
<body @hasSection('body_class')class="@yield('body_class')"@endif @hasSection('shop_url')data-shop="@yield('shop_url')"@endif>
    @yield('content')

    {{-- Shared modal dialog and status toast used by both storefront and admin scripts --}}
    <dialog id="modal"></dialog>
    <div id="toast" role="status"></div>

    {{-- JSON seed data read by assets/shared.js --}}
    @include('rt.partials.seed-data')

    {{-- Shared libraries and page-specific script --}}
    <script src="{{ asset('assets/lucide.min.js') }}"></script>
    <script src="{{ asset('assets/shared.js') }}"></script>
    @yield('page_script')
</body>
</html>
