<form id="checkout" hidden>
    <p>Demo checkout. No order or payment will be sent.</p>
    <label>Full name<input required autocomplete="name"></label>
    <label>Phone<input type="tel" required autocomplete="tel"></label>
    <label id="address">Delivery address<input required autocomplete="street-address"></label>
    <label>Payment
        <select>
            <option>Pay on receipt</option>
            <option>Bank transfer</option>
        </select>
    </label>
    <button class="primary">Place demo order</button>
    <a href="#cart">Edit cart</a>
</form>
