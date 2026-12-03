function bindPasswordToggles() {
    document.querySelectorAll('[data-toggle-password]').forEach((button) => {
    const input = document.getElementById(button.getAttribute('data-toggle-password'));
    if (!input) {
        return;
    }

    button.addEventListener('click', () => {
        const visible = input.type === 'text';
        input.type = visible ? 'password' : 'text';
        button.textContent = visible ? 'Afficher' : 'Masquer';
        button.setAttribute('aria-pressed', visible ? 'false' : 'true');
        input.focus();
    });
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', bindPasswordToggles);
} else {
    bindPasswordToggles();
}
