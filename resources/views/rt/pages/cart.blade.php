<section id="cart" hidden>
    <h1 id="cart-title">Shopping cart</h1>
    <p id="empty-cart">Your cart is empty. <a href="#shop">Browse products</a></p>
    <div class="columns" id="basket">
        <div>
            <div id="items"></div>
            <form id="coupon" class="inline">
                <input aria-label="Coupon code" placeholder="Coupon code" maxlength="24">
                <button class="soft">Apply</button>
            </form>
            <p id="coupon-note" role="status"></p>
        </div>
        <div class="panel">
            <h2>Order summary</h2>
            <label>Delivery method
                <select id="delivery">
                    <option value="500">Islandwide delivery · Rs. 500</option>
                    <option value="0">Store pickup · Free</option>
                </select>
            </label>
            <div class="bar">Subtotal <span id="subtotal"></span></div>
            <div class="bar">Discount <span id="discount"></span></div>
            <div class="bar">Total <strong id="total"></strong></div>
            <div id="cart-actions">
                <a href="#checkout" class="primary">Proceed to checkout</a>
                <button id="print">Print quotation</button>
            </div>
            @include('rt.pages.checkout')
        </div>
    </div>
</section>
<template id="row">
    <div class="line">
        <div data-photo></div>
        <a data-link><strong data-name></strong><p data-price></p></a>
        <input type="number" aria-label="Quantity" min="1" max="99">
        <button aria-label="Remove item"><i data-lucide="trash-2"></i></button>
    </div>
</template>
