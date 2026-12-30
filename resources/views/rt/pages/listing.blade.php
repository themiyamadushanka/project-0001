{{--
    Product listing page matching store.js listing() (used for All products, Category, Hot Deals, Search).
    Accepts:
    - $title (string): heading text.
    - $products (array): list of products (each with id, name, category, price, oldPrice?, image, url?, inWishlist?, cartQty?).
    - $budget (int, optional): selected max price filter (0 = Any price).
    - $sort (string, optional): selected sort option.
    - $showBreadcrumb (bool, optional): defaults to true.
--}}
@php
    $budget = $budget ?? 0;
    $showBreadcrumb = $showBreadcrumb ?? true;
@endphp
@if ($showBreadcrumb)
    <a href="#home" class="link">Home</a> <span class="muted"> / Store</span>
@endif

<div class="heading">
    <h2>{{ $title }}</h2>
</div>

<div class="flex flex-wrap gap-3 items-center mb-4">
    <label>
        Price range
        <select id="budget" onchange="filterList()">
            <option value="0" @selected($budget === 0)>Any price</option>
            @foreach ([25000, 50000, 100000, 250000] as $cap)
                <option value="{{ $cap }}" @selected($budget === $cap)>Up to Rs. {{ number_format($cap) }}</option>
            @endforeach
        </select>
    </label>

    <label>
        Sort by
        <select id="sort" onchange="filterList()">
            <option @selected(($sort ?? 'Featured') === 'Featured')>Featured</option>
            <option @selected(($sort ?? '') === 'Price low to high')>Price low to high</option>
            <option @selected(($sort ?? '') === 'Price high to low')>Price high to low</option>
        </select>
    </label>

    <span class="muted ml-auto" id="results">{{ count($products) }} results</span>
</div>

<div id="grid">
    @if (count($products))
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-3 md:gap-5">
            @foreach ($products as $item)
                @include('rt.components.product-card', $item)
            @endforeach
        </div>
    @else
        @include('rt.components.empty-state', ['message' => 'No products found'])
    @endif
</div>
