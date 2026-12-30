import { get, money, products, fill, mini, template } from './catalog.js';

const storageKey = 'rt-shop-v1';
const state = { quantities: {}, saved: [], shipping: 500, coupon: '' };
function restore() {
    try {
        const data = JSON.parse(localStorage.getItem(storageKey));
        if (!data) return;
        state.quantities = data.quantities || {};
        state.saved = Array.isArray(data.saved) ? data.saved : [];
        state.shipping = data.shipping === 0 ? 0 : 500;
        state.coupon = data.coupon === 'RT10' ? 'RT10' : '';
    } catch { /* Browsing works without local storage. */ }
}
restore();

export const saved = item => state.saved.includes(item.key);
const quantity = item => Number(state.quantities[item.key]) || 0;
const contents = () => products.filter(item => quantity(item) > 0);
let timer;

function save(message) {
    try {
        localStorage.setItem(storageKey, JSON.stringify(state));
    } catch {
        message = 'Changes only available in this tab.';
    }
    updatePreview();
    if (message) {
        clearTimeout(timer);
        get('toast').textContent = message;
        timer = setTimeout(() => get('toast').textContent = '', 2200);
    }
}

export function updatePreview() {
    const items = contents();
    get('count').textContent = items.reduce((sum, item) => sum + quantity(item), 0);
    const preview = get('preview');
    preview.replaceChildren(...items.map(item => {
        const row = mini(item);
        row.querySelector('[data-price]').prepend(quantity(item) + ' × ');
        return row;
    }));
    const link = document.createElement('a');
    link.href = '#cart';
    link.textContent = items.length ? 'View cart' : 'Your cart is empty';
    preview.append(link);
}

function chooseQuantity(item, buy) {
    const dialog = fill(get('drawer'), item);
    const form = get('add-form');
    const input = form.querySelector('input');
    input.max = 99 - quantity(item);
    if (+input.max <= 0) {
        location.hash = 'cart';
        return;
    }
    input.value = 1;
    input.oninput = () => get('line-price').textContent = money(item.price * input.value);
    input.oninput();
    form.querySelector('button').textContent = buy ? 'Continue to checkout' : 'Add to cart';
    form.onsubmit = event => {
        event.preventDefault();
        state.quantities[item.key] = Math.min(99, quantity(item) + Number(input.value));
        dialog.close();
        save('Added to cart');
        if (buy) location.hash = 'checkout';
    };
    dialog.showModal();
}

export function actions(node, item) {
    const heart = node.querySelector('[data-wish]');
    heart.setAttribute('aria-pressed', saved(item));
    heart.onclick = () => {
        state.saved = saved(item) ? state.saved.filter(key => key !== item.key) : [...state.saved, item.key];
        heart.setAttribute('aria-pressed', saved(item));
        save(saved(item) ? 'Saved to wishlist' : 'Removed from wishlist');
        if (location.hash === '#wishlist') window.dispatchEvent(new Event('shop-update'));
    };
    node.querySelector('[data-add]').onclick = () => chooseQuantity(item, false);
    const buy = node.querySelector('[data-buy]');
    if (buy) buy.onclick = () => chooseQuantity(item, true);
}

function totals() {
    const subtotal = contents().reduce((sum, item) => sum + item.price * quantity(item), 0);
    const discount = state.coupon ? Math.round(subtotal * 0.1) : 0;
    get('subtotal').textContent = money(subtotal);
    get('discount').textContent = money(discount);
    get('total').textContent = money(subtotal - discount + state.shipping);
    get('address').hidden = !state.shipping;
    get('address').querySelector('input').disabled = !state.shipping;
}

function cartRow(item) {
    const row = fill(template('row'), item);
    const input = row.querySelector('input');
    input.value = quantity(item);
    input.onchange = () => {
        if (!input.value || !input.validity.valid) {
            input.value = quantity(item);
            return;
        }
        state.quantities[item.key] = Number(input.value);
        save();
        totals();
    };
    row.querySelector('button').onclick = () => {
        delete state.quantities[item.key];
        save();
        showCart(location.hash === '#checkout');
    };
    return row;
}

export function showCart(checkout) {
    const items = contents();
    get('cart-title').textContent = checkout ? 'Checkout' : 'Shopping cart';
    get('empty-cart').hidden = !!items.length;
    get('basket').hidden = !items.length;
    get('items').replaceChildren(...items.map(cartRow));
    get('checkout').hidden = !checkout;
    get('cart-actions').hidden = checkout;
    get('delivery').value = state.shipping;
    get('coupon').querySelector('input').value = state.coupon;
    get('coupon-note').textContent = state.coupon ? '10% discount applied' : '';
    totals();
}

get('delivery').onchange = event => {
    state.shipping = Number(event.target.value);
    save();
    totals();
};
get('coupon').onsubmit = event => {
    event.preventDefault();
    const code = event.target.querySelector('input').value.trim().toUpperCase();
    state.coupon = code === 'RT10' ? code : '';
    get('coupon-note').textContent = state.coupon ? '10% discount applied' : code ? 'Invalid coupon' : '';
    save();
    totals();
};
get('print').onclick = () => window.print();

// Demo only. Replace with server-side checkout when order routes exist.
get('checkout').onsubmit = event => {
    event.preventDefault();
    event.target.reset();
    state.quantities = {};
    state.coupon = '';
    save();
    location.hash = 'success';
};
window.addEventListener('storage', event => {
    if (event.key !== storageKey) return;
    restore();
    window.dispatchEvent(new Event('shop-update'));
});
