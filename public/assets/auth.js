lucide.createIcons();

for (const toggle of document.querySelectorAll('.control button')) {
    const input = document.getElementById(toggle.getAttribute('aria-controls'));
    toggle.onclick = () => {
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        toggle.setAttribute('aria-label', (show ? 'Hide ' : 'Show ') + input.labels[0].textContent.toLowerCase());
        toggle.firstElementChild.setAttribute('data-lucide', show ? 'eye-off' : 'eye');
        lucide.createIcons();
    };
}
