<section id="listing">
    <div class="bar heading">
        <h2 id="heading">Featured products</h2>
        <a href="#shop" id="all">View all</a>
    </div>
    <div id="filters" class="inline" hidden>
        <select aria-label="Maximum price" id="budget">
            <option value="0">Any price</option>
            @foreach ([25000, 50000, 100000, 250000] as $price)
                <option value="{{ $price }}">Up to Rs. {{ number_format($price) }}</option>
            @endforeach
        </select>
        <select aria-label="Sort products" id="sort">
            <option value="0">Featured</option>
            <option value="1">Price low to high</option>
            <option value="-1">Price high to low</option>
        </select>
        <span id="results" role="status"></span>
    </div>
    <div class="grid" id="grid"></div>
    <p id="empty" hidden>No matching products. <a href="#shop">Browse all products</a></p>
</section>
<template id="card">
    <article>
        <button data-wish aria-label="Toggle wishlist"><i data-lucide="heart"></i></button>
        <a data-link>
            <div data-photo></div>
            <small data-category></small>
            <h3 data-name></h3>
        </a>
        <div class="price"><strong data-price></strong> <del data-old></del></div>
        <button class="soft" data-add><i data-lucide="shopping-bag"></i> Add to cart</button>
    </article>
</template>
<template id="mini">
    <a class="line" data-link>
        <div data-photo></div>
        <span data-name></span>
        <strong data-price></strong>
    </a>
</template>
