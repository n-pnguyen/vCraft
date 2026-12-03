// GT 4.4.4: điều khiển menu trên màn hình nhỏ.
const toggle = document.querySelector('[data-menu-toggle]');
const menu = document.querySelector('[data-menu]');

if (toggle && menu) {
    toggle.hidden = false;
    menu.hidden = true;

    toggle.addEventListener('click', () => {
        const expanded = toggle.getAttribute('aria-expanded') === 'true';
        toggle.setAttribute('aria-expanded', String(!expanded));
        menu.hidden = expanded;
    });
}

// GT 4.4.4: nền tương tác theo con trỏ trên toàn trang công khai.
const publicPage = document.querySelector('body.site');
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
if (publicPage) {
    document.addEventListener('pointermove', (event) => {
        if (event.pointerType === 'touch' || reduceMotion.matches) return;
        publicPage.style.setProperty('--pointer-x', `${event.clientX}px`);
        publicPage.style.setProperty('--pointer-y', `${event.clientY}px`);
        publicPage.classList.add('site--pointer-active');
    });
    document.addEventListener('pointerout', (event) => {
        if (!event.relatedTarget) publicPage.classList.remove('site--pointer-active');
    });
}
