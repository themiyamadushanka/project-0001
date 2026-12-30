{{--
    Hover cart preview dropdown rendered inside #cartPreview (from store.js updateHeader()).
    Accepts:
    - $items (array): cart items (each with id, name, qty, price, image, url?).
    - $subtotal (int|float): cart subtotal.
    - $cartUrl (string, optional): link to full cart page.
--}}
<h3>Your cart</h3>
@foreach ($items as $item)
    <a class="row" href="{{ $item['url'] ?? '#product/' . $item['id'] }}">
        @include('rt.components.product-photo', ['image' => $item['image']])
        <div>
            {{ $item['name'] }}
            <p>{{ $item['qty'] }} × Rs. {{ number_format($item['price']) }}</p>
        </div>
    </a>
@endforeach
<p>Subtotal: Rs. {{ number_format($subtotal) }}</p>
<a class="btn" href="{{ $cartUrl ?? '#cart' }}">View cart</a>
