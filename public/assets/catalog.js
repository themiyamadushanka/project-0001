// StoreController sends positional rows. Keep that format confined to this adapter.
export const get = id => document.getElementById(id);
export const money = value => 'Rs. ' + value.toLocaleString('en-US');
export const categories = JSON.parse(get('categories').textContent);
export const products = JSON.parse(get('products').textContent).map(
    ([name, category, price, previous, image, summary], id) => ({
        id, name, category, image, summary: summary || '',
        price: Number(price), previous: Number(previous),
        // The controller does not yet supply database IDs.
        key: JSON.stringify([name, image])
    })
);

export function matches(query) {
    const terms = query.toLowerCase().trim().split(/\s+/);
    return products.filter(item => {
        const text = [item.name, item.summary, categories[item.category]].join(' ').toLowerCase();
        return terms.every(term => text.includes(term));
    });
}

export function template(id) {
    return get(id).content.firstElementChild.cloneNode(true);
}

export function fill(node, item) {
    const fields = {
        name: item.name, summary: item.summary, category: categories[item.category],
        price: money(item.price), old: item.previous > item.price ? money(item.previous) : ''
    };
    for (const [field, value] of Object.entries(fields)) {
        const target = node.querySelector('[data-' + field + ']');
        if (target) target.textContent = value || '';
    }
    const link = node.matches('[data-link]') ? node : node.querySelector('[data-link]');
    if (link) link.href = '#product/' + item.id;

    const photo = node.querySelector('[data-photo]');
    photo.replaceChildren();
    photo.className = 'photo';
    if (Number.isInteger(item.image)) {
        photo.style.setProperty('--x', item.image % 4);
        photo.style.setProperty('--y', Math.floor(item.image / 4));
    } else if (item.image) {
        const img = new Image();
        img.alt = '';
        img.src = new URL(item.image, import.meta.url).href;
        photo.classList.add('uploaded');
        photo.append(img);
    }
    return node;
}

export function mini(item) {
    return fill(template('mini'), item);
}
