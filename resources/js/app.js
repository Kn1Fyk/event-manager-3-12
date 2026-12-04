import './bootstrap';

// Адаптивна навігація: кнопка «Меню» на вузьких екранах
document.addEventListener('click', (event) => {
    const toggle = event.target.closest('[data-menu-toggle]');
    if (!toggle) return;
    const menu = document.getElementById(toggle.dataset.menuToggle);
    const open = menu.classList.toggle('hidden') === false;
    menu.classList.toggle('flex', open);
    toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
});
