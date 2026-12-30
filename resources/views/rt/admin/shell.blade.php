{{--
    Admin backoffice shell matching admin.js render().
    Render inside <div id="office"> on a <body class="backoffice"> page.
    Accepts:
    - $activeTab (string, optional): overview|products|cats|orders|banners|promo|contact|coupons.
    - $storeUrl (string, optional): link back to storefront (defaults to url('/store')).
    - $addLabel (string, optional): label for "+ Add ..." button (omit to hide).
    - $addAction (string, optional): onclick handler (defaults to "edit()").
    - $panelContent (string, optional): rendered via @yield('admin_content') when extending this shell.
--}}
@php
    $activeTab = $activeTab ?? 'overview';
    $storeUrl = $storeUrl ?? url('/store');
    $pages = [
        'overview' => ['Overview', 'layout-dashboard'],
        'products' => ['Products', 'package'],
        'cats' => ['Categories', 'layers'],
        'orders' => ['Orders', 'shopping-bag'],
        'banners' => ['Home banners', 'gallery-horizontal'],
        'promo' => ['Popup ad', 'megaphone'],
        'contact' => ['Contact', 'phone'],
        'coupons' => ['Coupons', 'tag'],
    ];
    $pageTitle = $pages[$activeTab][0] ?? 'Overview';
@endphp
<aside>
    <a class="brand block" href="{{ $storeUrl }}"></a>
    <div class="sidebar">
        @foreach ($pages as $key => [$label, $ico])
            <a class="{{ $activeTab === $key ? 'current' : '' }}" href="#{{ $key }}">
                <i data-lucide="{{ $ico }}"></i>{{ $label }}
            </a>
        @endforeach
    </div>
    <a class="link" href="{{ $storeUrl }}">View store</a>
</aside>

<main>
    <div class="flex items-center justify-between gap-4 mb-6 flex-wrap">
        <div>
            <p class="muted">Ranathunga Technologies · Local demo</p>
            <h2>{{ $pageTitle }}</h2>
        </div>

        @if (!empty($addLabel))
            <button class="btn" onclick="{{ $addAction ?? 'edit()' }}">
                <i data-lucide="plus"></i> Add {{ $addLabel }}
            </button>
        @endif
    </div>

    @yield('admin_content')

    <div class="flex justify-between gap-4 mt-8 items-center">
        <p class="muted">Changes apply only in this browser.</p>
        <button class="link" onclick="resetDemo()">Reset demo</button>
    </div>
</main>
