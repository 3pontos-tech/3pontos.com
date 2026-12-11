/**
 * Drawer of the main navbar below 1024px, as on the home page: the menu button opens it; the overlay, a link
 * or Escape close it. While open, <html> gets data-navbar-open, which navbar.css uses.
 */
const root = document.documentElement;
const toggle = document.querySelector('.site-navbar__toggle');
const drawer = document.getElementById('site-navbar-drawer');
const overlay = document.querySelector('.site-navbar__overlay');

function setOpen(open) {
    root.toggleAttribute('data-navbar-open', open);
    toggle.setAttribute('aria-expanded', String(open));
    toggle.setAttribute('aria-label', open ? 'Fechar menu' : 'Abrir menu');
    drawer.inert = !open;

    if (open) {
        drawer.querySelector('a')?.focus({ preventScroll: true });
    }
}

const isOpen = () => root.hasAttribute('data-navbar-open');

if (toggle && drawer && overlay) {
    toggle.addEventListener('click', () => setOpen(!isOpen()));
    overlay.addEventListener('click', () => setOpen(false));
    drawer.addEventListener('click', (event) => {
        if (event.target.closest('a')) {
            setOpen(false);
        }
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && isOpen()) {
            setOpen(false);
            toggle.focus();
        }
    });
    matchMedia('(min-width: 1024px)').addEventListener('change', (event) => event.matches && setOpen(false));
}
