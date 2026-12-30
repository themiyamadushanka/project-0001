{{--
    Add-to-cart / Buy-now slide-in dialog body matching store.js drawer().
    Wrap inside <dialog id="modal" class="drawer">.
    Accepts:
    - $name (string), $category (string), $summary (string)
    - $price (int|float), $oldPrice (int|float, optional)
    - $image (int|string)
    - $qty (int, optional), $inCart (int, optional), $buyNow (bool, optional)
    - $cartUrl (string, optional)
--}}
@php
    $qty = $qty ?? 1;
    $inCart = $inCart ?? 0;
    $buyNow = $buyNow ?? false;
@endphp
<div class="flex justify-between items-center mb-5">
    <h2>{{ $buyNow ? 'Buy now' : 'Add to cart' }}</h2>
    <button aria-label="Close" onclick="modal.close()"><i data-lucide="x"></i></button>
</div>

<div class="drawerProduct">
    @include('rt.components.product-photo', ['image' => $image])
</div>

<div class="muted">{{ $category }}</div>
<h2>{{ $name }}</h2>
@include('rt.components.price', ['price' => $price, 'oldPrice' => $oldPrice ?? 0])
<p class="muted">{{ $summary }}</p>

<div class="flex items-center justify-between my-6">
    <b>Quantity</b>
    <div class="stepper">
        <button aria-label="Decrease" id="less">−</button>
        <output id="qty">{{ $qty }}</output>
        <button aria-label="Increase" id="more">+</button>
    </div>
</div>

<p class="muted">{{ $inCart ? "{$inCart} already in cart" : '' }}</p>

<div class="row justify-between mb-5">
    <b>Subtotal</b>
    <h3 id="line">Rs. {{ number_format($qty * $price) }}</h3>
</div>

<button class="btn w-full" id="confirmAdd">
    {{ $buyNow ? 'Continue to checkout' : 'Add to cart' }}
</button>
<a href="{{ $cartUrl ?? '#cart' }}" class="text-center link">View cart</a>
