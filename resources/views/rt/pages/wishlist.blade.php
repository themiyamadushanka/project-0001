{{--
    Wishlist page matching store.js render() for #wishlist.
    Accepts:
    - $products (array): saved product arrays for rt.components.product-card.
--}}
<a href="#home" class="link">Home</a> <span class="muted"> / Store</span>

<div class="heading">
    <h2>Wishlist</h2>
</div>

@if (count($products))
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-3 md:gap-5">
        @foreach ($products as $item)
            @include('rt.components.product-card', $item)
        @endforeach
    </div>
@else
    @include('rt.components.empty-state', ['message' => 'Your wishlist is empty'])
@endif
