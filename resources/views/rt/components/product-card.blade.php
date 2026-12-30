{{--
    Renders a single product card matching store.js cards().
    Accepts:
    - $id (int): product ID / index.
    - $name (string): product title.
    - $category (string): category label.
    - $price (int|float): selling price.
    - $oldPrice (int|float, optional): original price for discount badge.
    - $image (int|string): sprite index (0-15) or image URL.
    - $url (string, optional): link to product detail page (defaults to #product/{id}).
    - $inWishlist (bool, optional): whether product is saved in wishlist.
    - $cartQty (int, optional): quantity currently in cart.
--}}
@php
    $oldPrice = $oldPrice ?? 0;
    $inWishlist = $inWishlist ?? false;
    $cartQty = $cartQty ?? 0;
    $url = $url ?? "#product/{$id}";
@endphp
<article class="card">
    <a href="{{ $url }}">
        @include('rt.components.product-photo', ['image' => $image])
        <span class="kind">{{ $category }}</span>
        {{ $name }}
    </a>

    @if ($oldPrice > $price)
        <small>−{{ round(100 * (1 - $price / $oldPrice)) }}%</small>
    @endif

    <div class="save">
        <button
            aria-label="Toggle wishlist"
            aria-pressed="{{ $inWishlist ? 'true' : 'false' }}"
            class="{{ $inWishlist ? 'liked' : '' }}"
            onclick="wish({{ $id }})"
        >
            <i data-lucide="heart"></i>
        </button>
    </div>

    @include('rt.components.price', ['price' => $price, 'oldPrice' => $oldPrice])

    <button
        data-item="{{ $id }}"
        class="btn {{ $cartQty ? 'added' : '' }}"
        onclick="drawer({{ $id }})"
    >
        @if ($cartQty)
            <i data-lucide="check"></i> Added ({{ $cartQty }})
        @else
            <i data-lucide="shopping-cart"></i> Add to Cart
        @endif
    </button>
</article>
