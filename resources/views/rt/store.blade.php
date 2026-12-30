<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ranathunga Technologies · Computers &amp; Accessories</title>
    <link rel="stylesheet" href="{{ asset('assets/shop.css') }}">
    <script defer src="{{ asset('assets/lucide.min.js') }}"></script>
    <script type="module" src="{{ asset('assets/store.js') }}"></script>
</head>
<body>
    @include('rt.partials.header')
    <main class="wrap">
        <section id="home">
            @include('rt.sections.hero-banner')
            @include('rt.sections.categories')
        </section>
        @include('rt.pages.listing')
        @include('rt.pages.product-detail')
        @include('rt.pages.cart')
        @include('rt.pages.support')
    </main>
    @include('rt.partials.footer')
    @include('rt.components.cart-drawer')
    @include('rt.components.promo-popup')
    <div role="status" id="toast"></div>
    @include('rt.partials.seed-data')
</body>
</html>
