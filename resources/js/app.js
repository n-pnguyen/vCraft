import './upload';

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

// GT 4.4.4: nền tương tác theo con trỏ trên trang công khai.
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

// GT 4.3, 4.4.4: lưu lựa chọn giao diện trên trình duyệt.
const themeMedia = window.matchMedia('(prefers-color-scheme: dark)');
const themeValues = ['system', 'light', 'dark'];
let themeChoice = 'system';
try {
    const stored = localStorage.getItem('vcraft-theme');
    if (themeValues.includes(stored)) themeChoice = stored;
} catch { /* Trình duyệt có thể tắt bộ nhớ cục bộ. */ }
const themeToggle = document.querySelector('[data-theme-toggle]');
function applyTheme() {
    const activeTheme = themeChoice === 'system' ? (themeMedia.matches ? 'dark' : 'light') : themeChoice;
    document.documentElement.dataset.theme = activeTheme;
    if (themeToggle) {
        const label = activeTheme === 'dark' ? 'Chuyển sang chế độ sáng' : 'Chuyển sang chế độ tối';
        themeToggle.setAttribute('aria-label', label);
        themeToggle.title = label;
        themeToggle.querySelector('[data-theme-toggle-icon]').textContent = activeTheme === 'dark' ? '☀' : '☾';
    }
}
applyTheme();
themeMedia.addEventListener('change', () => { if (themeChoice === 'system') applyTheme(); });
document.addEventListener('vcraft:theme-change', (event) => {
    if (!themeValues.includes(event.detail)) return;
    themeChoice = event.detail;
    try { localStorage.setItem('vcraft-theme', themeChoice); } catch {
        document.dispatchEvent(new CustomEvent('vcraft:theme-storage-error'));
    }
    applyTheme();
});

if (themeToggle) {
    themeToggle.addEventListener('click', () => {
        const next = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
        document.dispatchEvent(new CustomEvent('vcraft:theme-change', { detail: next }));
    });
}
