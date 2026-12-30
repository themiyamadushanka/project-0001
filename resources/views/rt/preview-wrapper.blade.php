{{-- Helper wrapper used only by /preview/* routes so partial Blade files render with CSS and icons --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Preview: {{ $viewName }}</title>
    <link rel="stylesheet" href="{{ asset('assets/store.css') }}">
</head>
<body @if (($mode ?? 'store') === 'admin') class="backoffice" @endif>
    @if (empty($hideBar))
        {{-- Small bar to jump back to the list of all Blade previews --}}
        <div style="background:#10192d;color:#fff;padding:8px 20px;font-size:13px;display:flex;justify-content:space-between;align-items:center">
            <span>Blade file: <code>resources/views/{{ str_replace('.', '/', $viewName) }}.blade.php</code></span>
            <a href="{{ url('/preview') }}" style="color:#86bcff">All Blade Previews</a>
        </div>
    @endif

    @if (($mode ?? 'store') === 'admin')
        {{-- Admin partial wrapped inside the backoffice sidebar shell --}}
        @section('admin_content')
            @include($viewName, $viewData ?? [])
        @endsection
        <div id="office">
            @include('rt.admin.shell', [
                'activeTab' => $activeTab ?? 'overview',
                'storeUrl' => url('/store'),
                'addLabel' => $addLabel ?? null,
            ])
        </div>

    @elseif (($mode ?? 'store') === 'admin-shell')
        <div id="office">
            @include($viewName, $viewData ?? [])
        </div>

    @elseif (($mode ?? 'store') === 'dialog')
        {{-- Popup / drawer / modal form shown open automatically --}}
        <dialog id="modal" class="{{ $dialogClass ?? '' }}" open style="position:relative;margin:40px auto">
            @include($viewName, $viewData ?? [])
        </dialog>

    @elseif (($mode ?? 'store') === 'full')
        {{-- Full-width header, navbar, or footer preview --}}
        @include($viewName, $viewData ?? [])

    @elseif (($mode ?? 'store') === 'card')
        <main class="wrap">
            <div style="max-width:260px">
                @include($viewName, $viewData ?? [])
            </div>
        </main>

    @elseif (($mode ?? 'store') === 'suggestions')
        <main class="wrap">
            <div style="max-width:540px">
                <div id="suggest" style="position:static">
                    @include($viewName, $viewData ?? [])
                </div>
            </div>
        </main>

    @elseif (($mode ?? 'store') === 'cart-preview')
        <main class="wrap">
            <div class="cartPreview" style="display:block;position:static">
                @include($viewName, $viewData ?? [])
            </div>
        </main>

    @elseif (($mode ?? 'store') === 'code')
        {{-- For invisible JSON <script> partials like seed-data.blade.php --}}
        <main class="wrap">
            <div class="panel">
                <h3>Raw HTML output (normally hidden inside &lt;script&gt; tags)</h3>
                <pre style="white-space:pre-wrap;overflow-wrap:anywhere;margin-top:12px;font-size:13px">@include($viewName, $viewData ?? [])</pre>
            </div>
        </main>

    @else
        {{-- Standard storefront page or section --}}
        <main class="wrap">
            @include($viewName, $viewData ?? [])
        </main>
    @endif

    <script src="{{ asset('assets/lucide.min.js') }}"></script>
    <script>
        if (window.lucide) {
            lucide.createIcons();
        }
    </script>
</body>
</html>
