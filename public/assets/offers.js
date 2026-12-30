import { get, categories } from './catalog.js';

const slides = [...document.querySelectorAll('.slide')];
const hero = document.querySelector('.hero');
let current = 0;
let paused = matchMedia('(prefers-reduced-motion: reduce)').matches;

slides.forEach((slide, index) => {
    const category = categories.findIndex(name => name === ['Laptops', 'Desktops', 'Audio'][index]);
    if (category >= 0) slide.querySelector('a').href = '#cat/' + category;
});
function change(step) {
    slides[current].hidden = true;
    current = (current + step + slides.length) % slides.length;
    slides[current].hidden = false;
}
function pauseControl() {
    const button = get('pause');
    button.setAttribute('aria-label', paused ? 'Play slideshow' : 'Pause slideshow');
    button.firstElementChild.setAttribute('data-lucide', paused ? 'play' : 'pause');
    lucide.createIcons();
}
get('previous').onclick = () => change(-1);
get('next').onclick = () => change(1);
get('pause').onclick = () => {
    paused = !paused;
    pauseControl();
};
pauseControl();
setInterval(() => {
    if (!paused && !document.hidden && !get('home').hidden && !hero.matches(':focus-within, :hover')) change(1);
}, 6500);

document.querySelectorAll('dialog').forEach(dialog => {
    dialog.querySelectorAll('a').forEach(link => link.onclick = () => dialog.close());
});
setTimeout(() => {
    if (document.hidden || get('home').hidden || document.querySelector('dialog[open], input:focus')) return;
    try {
        if (sessionStorage.getItem('seenDeal')) return;
        sessionStorage.setItem('seenDeal', '1');
        get('promo').showModal();
    } catch { /* Storage is optional. */ }
}, 25000);
