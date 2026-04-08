import './bootstrap';

import Alpine from 'alpinejs';

const applyTheme = (theme) => {
    const isDark = theme === 'dark';
    document.documentElement.classList.toggle('dark', isDark);
    document.documentElement.dataset.theme = theme;
    localStorage.setItem('theme', theme);
};

window.toggleTheme = () => {
    const current = localStorage.getItem('theme') || 'light';
    const next = current === 'dark' ? 'light' : 'dark';
    applyTheme(next);
    if (window.Alpine?.store('theme')) {
        window.Alpine.store('theme').mode = next;
    }
};

window.Alpine = Alpine;
Alpine.store('theme', {
    mode: localStorage.getItem('theme') || (document.documentElement.classList.contains('dark') ? 'dark' : 'light'),
    toggle() {
        window.toggleTheme();
    },
});

Alpine.start();
