import { get, categories, categoryById, products, matches, fill, mini, template } from './catalog.js';
import { actions, saved, showCart, updatePreview } from './cart.js';
import './offers.js';

function listing(title, items, home = false) {
    get('heading').textContent = title;
    get('filters').hidden = home;
    get('all').hidden = !home;
    const budget = get('budget');
    const sort = get('sort');
    budget.value = sort.value = '0';

    function refresh() {
        const list = items.filter(item => !+budget.value || item.price <= +budget.value);
        list.sort((a, b) => (a.price - b.price) * sort.value);
        get('results').textContent = list.length + ' results';
        get('empty').hidden = !!list.length;
        get('grid').replaceChildren(...list.map(item => {
            const card = fill(template('card'), item);
            actions(card, item);
            return card;
        }));
        lucide.createIcons();
    }
    budget.onchange = sort.onchange = refresh;
    refresh();
}

function detail(item) {
    const section = fill(get('product'), item);
    actions(section, item);
    section.querySelector('[data-category]').href = '#categories/' + item.category_id;
    get('zoom').onclick = () => fill(get('gallery'), item).showModal();

    const details = section.querySelector('dl');
    details.replaceChildren();
    const specs = Object.entries(item.specs ?? {});
    if (!specs.length) specs.push(['Overview', item.summary]);
    for (const [label, value] of specs) {
        const term = document.createElement('dt');
        const description = document.createElement('dd');
        term.textContent = label;
        description.textContent = value;
        details.append(term, description);
    }
}

function render() {
    document.querySelectorAll('dialog[open]').forEach(dialog => dialog.close());
    document.querySelector('#account')?.removeAttribute('open');
    get('suggest').hidden = true;
    updatePreview();

    const [page, arg] = location.hash.slice(1).split('/');
    // Old bookmarks used zero-based positions. All new links use database IDs.
    if ((page === 'product' || page === 'cat') && /^\d+$/.test(arg)) {
        const item = page === 'product' ? products[arg] : categories[arg];
        const route = page === 'product' ? 'products' : 'categories';
        location.replace(item ? '#' + route + '/' + item.id : '#shop');
        return;
    }
    // Keep existing bookmarked account links on Laravel's authentication routes.
    if (['login', 'signup', 'profile'].includes(page)) {
        location.replace(document.querySelector('.site').dataset[page]);
        return;
    }
    const home = !page || page === 'home';
    const product = page === 'products' ? products.find(item => item.id === Number(arg)) : null;
    const category = page === 'categories' ? categoryById.get(Number(arg)) : null;
    const view = {
        cart: 'cart', checkout: 'cart', support: 'support', success: 'success',
        products: product ? 'product' : 'listing'
    };
    const active = Object.hasOwn(view, page) ? view[page] : 'listing';
    for (const section of document.querySelectorAll('main > section')) {
        section.hidden = section.id !== active && !(home && section.id === 'home');
    }
    if (home) listing('Featured products', products.slice(0, 10), true);
    else if (product) detail(product);
    else if (active === 'cart') showCart(page === 'checkout');
    else if (page === 'wishlist') listing('Wishlist', products.filter(saved));
    else if (page === 'deals') listing('Hot deals', products.filter(item => item.old_price > item.price));
    else if (category) {
        listing(category.name, products.filter(item => item.category_id === category.id));
    } else if (page === 'search') {
        let query = '';
        try { query = decodeURIComponent(arg || ''); } catch { /* Invalid link */ }
        listing('Results for “' + query + '”', matches(query));
    } else if (active === 'listing') listing('All products', products);
    lucide.createIcons();
}

const search = get('search');
const input = search.querySelector('input');
const suggest = get('suggest');
input.onfocus = input.oninput = () => {
    suggest.hidden = !input.value.trim();
    suggest.replaceChildren(...matches(input.value).slice(0, 5).map(mini));
    if (!suggest.childElementCount) suggest.textContent = 'No matching products';
};
search.onkeydown = event => {
    if (event.key === 'Escape') {
        input.focus();
        suggest.hidden = true;
    }
    if (suggest.hidden || !['ArrowDown', 'ArrowUp'].includes(event.key)) return;
    event.preventDefault();
    const links = [input, ...suggest.querySelectorAll('a')];
    const step = event.key === 'ArrowDown' ? 1 : -1;
    links[(links.indexOf(document.activeElement) + step + links.length) % links.length].focus();
};
search.onfocusout = event => {
    if (!search.contains(event.relatedTarget)) suggest.hidden = true;
};
suggest.onclick = () => suggest.hidden = true;
search.onsubmit = event => {
    event.preventDefault();
    suggest.hidden = true;
    location.hash = input.value.trim() ? 'search/' + encodeURIComponent(input.value.trim()) : 'shop';
};
window.onhashchange = () => {
    render();
    window.scrollTo(0, 0);
};
window.addEventListener('shop-update', render);
render();
