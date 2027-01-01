import test from 'node:test';
import assert from 'node:assert/strict';
import { previewTotals, restoreCart, storageKey } from '../../public/assets/preview-cart.js';

const products = [
    { id: 23, name: 'Laptop', image: '8', price: 1000 },
    { id: 81, name: 'Laptop', image: '8', price: 2000 },
];

test('saved items and quantities follow IDs after renaming and reordering', () => {
    const renamed = [products[1], { ...products[0], name: 'New name', image: '2' }];
    const state = restoreCart(renamed, () => JSON.stringify({
        quantities: { 23: 2, 999: 15 }, saved: [23, 999], coupon: 'RT10',
    }));
    assert.deepEqual(state.saved, [23]);
    assert.deepEqual(state.quantities, { 23: 2 });
    assert.deepEqual(previewTotals(state, renamed), { subtotal: 2000, discount: 200, total: 2300 });
});

test('legacy preview entries are imported once even when products share a name and photo', () => {
    const old = JSON.stringify(['Laptop', 8]);
    const state = restoreCart(products, key => key === storageKey ? null :
        JSON.stringify({ quantities: { [old]: 1 }, saved: [old], shipping: 0 }));
    assert.deepEqual(state.saved, [23]);
    assert.deepEqual(state.quantities, { 23: 1 });
    assert.equal(previewTotals(state, products).total, 1000);
});

test('invalid storage and unusable quantities do not break the preview', () => {
    assert.deepEqual(restoreCart(products, () => 'bad JSON').quantities, {});
    assert.deepEqual(restoreCart(products, () => { throw Error(); }).saved, []);
    const state = restoreCart(products, () => JSON.stringify({
        quantities: { 23: -2, 81: 400 }, coupon: 'unknown', shipping: -10,
    }));
    assert.deepEqual(state.quantities, { 81: 99 });
    assert.equal(previewTotals(state, products).total, 198500);
});
