<dialog id="drawer" aria-label="Choose quantity">
    <form method="dialog"><button aria-label="Close"><i data-lucide="x"></i></button></form>
    <div data-photo></div>
    <h2 data-name></h2>
    <p data-price></p>
    <form id="add-form">
        <label>Quantity <input type="number" value="1" min="1" required></label>
        <div class="bar"><span>Subtotal</span><strong id="line-price"></strong></div>
        <button class="primary" type="submit">Add to cart</button>
    </form>
    <a href="#cart">View cart</a>
</dialog>
