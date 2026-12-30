<section id="product" hidden>
    <a href="#shop">All products</a> / <a data-category></a>
    <div class="columns">
        <button id="zoom" aria-label="Enlarge image"><div data-photo></div></button>
        <div>
            <h1 data-name></h1>
            <p data-summary></p>
            <div class="price"><strong data-price></strong> <del data-old></del></div>
            <div class="inline">
                <button data-add class="primary">Add to cart</button>
                <button data-buy class="soft">Buy now</button>
                <button data-wish aria-label="Toggle wishlist"><i data-lucide="heart"></i></button>
            </div>
            <p><a href="#support">Delivery, pickup &amp; warranty</a></p>
            <h2>Specifications</h2>
            <dl></dl>
        </div>
    </div>
</section>
<dialog id="gallery">
    <form method="dialog"><button aria-label="Close"><i data-lucide="x"></i></button></form>
    <div data-photo></div>
</dialog>
