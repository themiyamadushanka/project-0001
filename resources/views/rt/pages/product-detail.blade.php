{{--
    Product detail page matching store.js detail().
    Accepts:
    - $id (int), $name (string), $category (string), $categoryId (int), $summary (string)
    - $price (int|float), $oldPrice (int|float, optional), $image (int|string)
    - $overview (string, optional), $specs (array of ['label' => ..., 'value' => ...], optional)
    - $warrantyMonths (int, optional), $inWishlist (bool, optional), $cartQty (int, optional)
    - $related (array, optional): up to 5 related product arrays for rt.components.product-card.
--}}
@php
    $oldPrice = $oldPrice ?? 0;
    $overview = $overview ?? '';
    $specs = $specs ?? [];
    $warrantyMonths = $warrantyMonths ?? 0;
    $inWishlist = $inWishlist ?? false;
    $cartQty = $cartQty ?? 0;
    $related = $related ?? [];
    $categoryUrl = $categoryUrl ?? "#cat/{$categoryId}";
@endphp
<a href="#home" class="link">Home</a>
<span class="muted"> / Store</span>
<span class="muted"> / </span>
<a class="link" href="{{ $categoryUrl }}">{{ $category }}</a>

<div class="grid md:grid-cols-2 gap-8 lg:gap-14 items-center my-8 product">
    <button class="gallery" aria-label="Enlarge product image" onclick="popup(nameOf({{ $id }}),photo({{ $id }}),'zoom')">
        @include('rt.components.product-photo', ['image' => $image])
        <i data-lucide="zoom-in"></i>
    </button>

    <div>
        <div class="flex gap-3 items-center">
            <span class="stock">In stock</span>
            <span class="muted">SKU RT-{{ 1000 + $id }}</span>
        </div>

        <h1>{{ $name }}</h1>
        <p class="muted">{{ $summary }}</p>

        @include('rt.components.price', ['price' => $price, 'oldPrice' => $oldPrice])

        @if ($oldPrice > $price)
            <p class="saving">Save Rs. {{ number_format($oldPrice - $price) }}</p>
        @endif

        <div class="flex items-center gap-3 flex-wrap my-6">
            <button data-item="{{ $id }}" class="btn {{ $cartQty ? 'added' : '' }}" onclick="drawer({{ $id }})">
                @if ($cartQty)
                    <i data-lucide="check"></i> Added ({{ $cartQty }})
                @else
                    <i data-lucide="shopping-cart"></i> Add to Cart
                @endif
            </button>

            <button class="btn soft" onclick="drawer({{ $id }},true)">Buy Now</button>

            <button
                aria-label="Toggle wishlist"
                aria-pressed="{{ $inWishlist ? 'true' : 'false' }}"
                class="{{ $inWishlist ? 'liked' : '' }}"
                onclick="wish({{ $id }})"
            >
                <i data-lucide="heart"></i>
            </button>
        </div>

        <div class="info"><i data-lucide="truck"></i> Islandwide delivery · Rs. 500</div>
        <div class="info"><i data-lucide="store"></i> Free pickup in store</div>
        <div class="info">
            <i data-lucide="shield-check"></i>
            {{ $warrantyMonths ? "{$warrantyMonths}-month warranty" : 'Contact store for warranty details' }}
        </div>
    </div>
</div>

<div class="grid md:grid-cols-2 gap-8 lg:gap-14 border-t border-slate-200 pt-8">
    <div>
        <h2>Product overview</h2>
        <p class="leading-7 my-5">{{ $overview ?: $summary }}</p>

        <details>
            <summary>Delivery and payment</summary>
            Choose delivery or store pickup at checkout. Pay on receipt or select bank transfer. Prices and policies are for demonstration.
        </details>

        <details>
            <summary>Warranty and support</summary>
            Keep the invoice and serial number. Confirm coverage with the store before buying.
        </details>
    </div>

    <div>
        <h2>Specifications</h2>
        <dl class="mt-4">
            @foreach ($specs as $spec)
                <div class="spec">
                    <dt>{{ $spec['label'] }}</dt>
                    <dd>{{ $spec['value'] }}</dd>
                </div>
            @endforeach
        </dl>
    </div>
</div>

<div class="heading">
    <h2>You may also like</h2>
</div>

@if (count($related))
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-3 md:gap-5">
        @foreach ($related as $item)
            @include('rt.components.product-card', $item)
        @endforeach
    </div>
@else
    @include('rt.components.empty-state', ['message' => 'No products found'])
@endif
