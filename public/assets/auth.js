for (const button of document.querySelectorAll('button[aria-controls]')) {
    const input = document.getElementById(button.getAttribute('aria-controls'));
    const label = input.labels[0].textContent.toLowerCase();
    button.hidden = false;
    button.addEventListener('click', () => {
        const reveal = input.type === 'password';
        input.type = reveal ? 'text' : 'password';
        button.setAttribute('aria-label', (reveal ? 'Hide ' : 'Show ') + label);
        button.firstElementChild.setAttribute('data-lucide', reveal ? 'eye-off' : 'eye');
        window.lucide?.createIcons();
    });
}

window.lucide?.createIcons();
document.querySelector('[aria-invalid="true"]')?.focus();
