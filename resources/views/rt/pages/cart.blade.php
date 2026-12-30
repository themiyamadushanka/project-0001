{{--
    Shopping cart page matching store.js basket(false).
    Accepts:
    - $items (array): cart line items (id, name, price, qty, image, url?).
    - $subtotal (int|float), $discount (int|float, optional), $shipping (int|float, optional)
    - $coupon (string, optional), $couponStatus (string, optional)
    - $checkoutUrl (string, optional)
--}}
@php
    $discount = $discount ?? 0;
    $shipping = $shipping ?? 500;
    $coupon = $coupon ?? '';
    $payable = $subtotal - $discount + $shipping;
@endphp
<a href="#home" class="link">Home</a> <span class="muted"> / Store</span>

<div class="heading">
    <h2>Shopping cart</h2>
</div>

@if (!count($items))
    @include('rt.components.empty-state', ['message' => 'Your cart is empty'])
@else
    <div class="grid md:grid-cols-2 gap-5 items-start">
        <div class="panel">
            @foreach ($items as $item)
                <div class="row">
                    @include('rt.components.product-photo', ['image' => $item['image']])
                    <a class="flex-1" href="{{ $item['url'] ?? '#product/' . $item['id'] }}">
                        {{ $item['name'] }}
                        <p class="muted">Rs. {{ number_format($item['price']) }} × {{ $item['qty'] }}</p>
                    </a>
                    <button onclick="add({{ $item['id'] }},-1)">−</button>
                    {{ $item['qty'] }}
                    <button onclick="add({{ $item['id'] }})">+</button>
                    <button aria-label="Remove" onclick="add({{ $item['id'] }},-99)">
                        <i data-lucide="trash-2"></i>
                    </button>
                </div>
            @endforeach

            <h3 class="my-5">Coupon discount</h3>
            <input id="couponInput" class="field" placeholder="Try RT10" value="{{ $coupon }}">
            <button class="btn soft" onclick="applyCoupon()">Apply coupon</button>
            <button class="link" onclick="data.coupon='';persist();render()">Remove</button>
            <p id="couponStatus" role="status">{{ $couponStatus ?? ($coupon ? 'Coupon applied' : '') }}</p>

            <h3 class="my-5">Calculate shipping</h3>
            <label>
                Country
                <select><option>Sri Lanka</option></select>
            </label>
            <label>
                Town / City
                <input class="field">
            </label>
            <label>
                Postcode
                <input class="field">
            </label>
            <label>
                Delivery method
                <select onchange="shipping(this.value)">
                    <option value="500" @selected($shipping == 500)>Islandwide delivery · Rs. 500</option>
                    <option value="0" @selected($shipping == 0)>Free store pickup</option>
                </select>
            </label>
        </div>

        <div class="panel">
            <h3>Order summary</h3>
            <div class="spec">Subtotal <b>Rs. {{ number_format($subtotal) }}</b></div>
            <div class="spec">Coupon discount <b>− Rs. {{ number_format($discount) }}</b></div>
            <div class="spec">Shipping <b>Rs. {{ number_format($shipping) }}</b></div>
            <h2 class="my-5">Total Rs. {{ number_format($payable) }}</h2>

            <a class="btn w-full" href="{{ $checkoutUrl ?? '#checkout' }}">Proceed to checkout</a>
            <button class="btn soft w-full mt-4" onclick="print()">Print / save quotation</button>
        </div>
    </div>
@endif
