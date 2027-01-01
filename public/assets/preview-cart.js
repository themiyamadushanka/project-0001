// Local preview only. The future order endpoint must price and validate the basket.
export const previewCoupon = { code: 'RT10', percent: 10 };
export const storageKey = 'rt-shop-v2';
const deliveryFee = 500;

export function restoreCart(products, read = key => localStorage.getItem(key)) {
    const state = { quantities: {}, saved: [], shipping: deliveryFee, coupon: '' };
    try {
        const raw = read(storageKey);
        const legacy = raw === null;
        const data = JSON.parse(legacy ? read('rt-shop-v1') : raw);
        if (!data) return state;

        const saved = new Set(Array.isArray(data.saved) ? data.saved : []);
        for (const { id, name, image } of products) {
            // Only the original preview keyed items by title and image.
            const oldImage = /^\d+$/.test(image) ? Number(image) : image;
            const key = legacy ? JSON.stringify([name, oldImage]) : id;
            const count = data.quantities?.[key];
            if (Number.isInteger(count) && count > 0) state.quantities[id] = Math.min(count, 99);
            if (saved.has(key)) state.saved.push(id);
            saved.delete(key);
            if (legacy && data.quantities) delete data.quantities[key];
        }
        if (data.shipping === 0) state.shipping = 0;
        if (data.coupon === previewCoupon.code) state.coupon = data.coupon;
    } catch {
        // A blocked or malformed storage entry should not prevent shopping.
    }
    return state;
}

export function previewTotals(state, products) {
    const subtotal = products.reduce((sum, item) => sum + item.price * (state.quantities[item.id] ?? 0), 0);
    const discount = state.coupon === previewCoupon.code
        ? Math.round(subtotal * previewCoupon.percent / 100)
        : 0;
    return { subtotal, discount, total: subtotal - discount + state.shipping };
}
