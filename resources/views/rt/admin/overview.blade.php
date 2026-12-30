{{--
    Admin overview dashboard tab matching admin.js overview().
    Accepts:
    - $orderValue (int|float): sum of non-cancelled orders.
    - $orderCount (int), $productCount (int), $categoryCount (int)
    - $recentOrders (array): up to 5 orders (passed to rt.admin.orders).
    - $publishedBanners (int), $bannerPreview (string, optional)
    - $promoLive (bool), $promoPreview (string, optional)
--}}
@php
    $metrics = [
        ['Order value', 'Rs. ' . number_format($orderValue ?? 0), 'orders', 'shopping-bag'],
        ['Orders', $orderCount ?? 0, 'orders', 'shopping-bag'],
        ['Products', $productCount ?? 0, 'products', 'package'],
        ['Categories', $categoryCount ?? 0, 'cats', 'layers'],
    ];
    $recentOrders = $recentOrders ?? [];
@endphp
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    @foreach ($metrics as [$label, $value, $tab, $ico])
        <a class="panel" href="#{{ $tab }}">
            <i data-lucide="{{ $ico }}"></i>
            <p class="muted">{{ $label }}</p>
            <h2>{{ $value }}</h2>
        </a>
    @endforeach
</div>

<div class="panel mb-6">
    <div class="flex justify-between">
        <h3>Recent orders</h3>
        <a class="link" href="#orders">All orders</a>
    </div>
    @include('rt.admin.orders', ['orders' => array_slice($recentOrders, 0, 5), 'wrapped' => false])
</div>

<h3 class="mb-4">Storefront content</h3>
<div class="grid md:grid-cols-3 gap-4">
    <a class="panel" href="#banners">
        <img class="previewArt" src="{{ $bannerPreview ?? asset('assets/hero.png') }}" alt="">
        <b>Home banners</b>
        <p class="muted">{{ $publishedBanners ?? 0 }} published</p>
    </a>

    <a class="panel" href="#promo">
        <img class="previewArt" src="{{ $promoPreview ?? asset('assets/deal.png') }}" alt="">
        <b>Popup ad</b>
        <p class="muted">{{ !empty($promoLive) ? 'Enabled' : 'Disabled' }}</p>
    </a>
</div>
