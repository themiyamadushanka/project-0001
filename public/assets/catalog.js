export const get = id => document.getElementById(id);
export const money = value => 'Rs. ' + value.toLocaleString('en-US');
export const categories = JSON.parse(get('categories').textContent);
export const products = JSON.parse(get('products').textContent);
export const categoryById = new Map(categories.map(category => [category.id, category]));

export function matches(query) {
    const terms = query.toLowerCase().trim().split(/\s+/);
    return products.filter(item => {
        const text = [item.name, item.summary, categoryById.get(item.category_id)?.name].join(' ').toLowerCase();
        return terms.every(term => text.includes(term));
    });
}

export function template(id) {
    return get(id).content.firstElementChild.cloneNode(true);
}

export function fill(node, item) {
    const fields = {
        name: item.name, summary: item.summary, category: categoryById.get(item.category_id)?.name,
        price: money(item.price), old: item.old_price > item.price ? money(item.old_price) : ''
    };
    for (const [field, value] of Object.entries(fields)) {
        const target = node.querySelector('[data-' + field + ']');
        if (target) target.textContent = value || '';
    }
    const link = node.matches('[data-link]') ? node : node.querySelector('[data-link]');
    if (link) link.href = '#products/' + item.id;

    const photo = node.querySelector('[data-photo]');
    photo.replaceChildren();
    photo.className = 'photo';
    if (/^(?:[0-9]|1[0-5])$/.test(item.image)) {
        photo.style.setProperty('--x', item.image % 4);
        photo.style.setProperty('--y', Math.floor(item.image / 4));
    } else if (item.image) {
        const img = new Image();
        img.alt = '';
        let url;
        try {
            url = new URL(item.image, import.meta.url);
        } catch {
            return node;
        }
        if (!url || !['http:', 'https:', 'data:'].includes(url.protocol)) return node;
        img.src = url.href;
        photo.classList.add('uploaded');
        photo.append(img);
    }
    return node;
}

export function mini(item) {
    return fill(template('mini'), item);
}
