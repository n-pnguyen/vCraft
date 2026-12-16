import { setupEffects } from './pages/effects';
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

// GT 4.4.4: đóng menu tài khoản khi nhấn Escape hoặc ra ngoài.
const accountMenu = document.querySelector('[data-account-menu]');
const accountToggle = accountMenu?.querySelector('[data-account-toggle]');
const accountPanel = accountMenu?.querySelector('[data-account-panel]');
if (accountMenu && accountToggle && accountPanel) {
    const setAccountOpen = (open) => {
        accountToggle.setAttribute('aria-expanded', String(open));
        accountPanel.hidden = !open;
    };
    accountToggle.addEventListener('click', () => setAccountOpen(accountPanel.hidden));
    accountToggle.addEventListener('keydown', (event) => {
        if (event.key === 'Enter') { event.preventDefault(); setAccountOpen(accountPanel.hidden); }
    });
    document.addEventListener('click', (event) => { if (!accountMenu.contains(event.target)) setAccountOpen(false); });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !accountPanel.hidden) { setAccountOpen(false); accountToggle.focus(); }
    });
}

// GT 4.4.4 · Chỉ bật hiệu ứng trên giao diện công khai.
const publicSite = document.querySelector('.site--public');
if (publicSite) {
    const transition = document.querySelector('.page-transition');
    document.documentElement.classList.add('js');
    if (transition) transition.dataset.variant = String((location.pathname.length + new Date().getDate()) % 3 + 1);
    requestAnimationFrame(() => transition?.classList.add('page-transition--ready'));
    document.addEventListener('click', (event) => {
        const link = event.target.closest('a[href]');
        if (!link || !transition || event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || link.target === '_blank' || link.hasAttribute('download')) return;
        const target = new URL(link.href, location.href);
        if (target.origin !== location.origin || target.pathname === location.pathname) return;
        event.preventDefault();
        transition.classList.remove('page-transition--ready');
        transition.classList.add('page-transition--leaving');
        window.setTimeout(() => { location.href = link.href; }, 160);
    });
    const defaults = { theme: 'system', size: 'normal', motion: true, glow: true };
    const key = 'vcraft.preferences.v1';
    const system = matchMedia('(prefers-color-scheme: dark)');
    let preferences = { ...defaults };
    try {
        const saved = JSON.parse(localStorage.getItem(key));
        if (['light', 'dark', 'system'].includes(saved?.theme)) preferences.theme = saved.theme;
        if (['small', 'normal', 'large'].includes(saved?.size)) preferences.size = saved.size;
        for (const name of ['motion', 'glow']) {
            if (typeof saved?.[name] === 'boolean') preferences[name] = saved[name];
        }
    } catch { /* Dùng mặc định khi trình duyệt chặn bộ nhớ. */ }

    function applyPreferences() {
        const root = document.documentElement;
        root.dataset.theme = preferences.theme === 'system' ? (system.matches ? 'dark' : 'light') : preferences.theme;
        root.dataset.size = preferences.size;
        root.dataset.motion = preferences.motion ? 'on' : 'off';
        root.dataset.glow = preferences.glow ? 'on' : 'off';
    }
    system.addEventListener('change', applyPreferences);
    applyPreferences();
    const settings = document.querySelector('.settings');
    if (settings) {
        const controls = settings.querySelectorAll('.settings__body section:not(#ho-so):not(#bao-mat) [name]');
        function syncControls() {
            for (const control of controls) {
                const value = preferences[control.name];
                if (control.type === 'radio') control.checked = control.value === value;
                else if (control.type === 'checkbox') control.checked = value;
                else control.value = value;
            }
        }
        function savePreferences() {
            applyPreferences();
            const feedback = settings.querySelector('.settings__feedback');
            try {
                localStorage.setItem(key, JSON.stringify(preferences));
                feedback.textContent = 'Đã lưu trên trình duyệt này.';
            } catch {
                feedback.textContent = 'Trình duyệt chặn lưu tùy chọn. Thay đổi chỉ áp dụng cho trang hiện tại.';
            }
        }
        syncControls();
        for (const control of controls) {
            control.addEventListener('change', () => {
                preferences[control.name] = control.type === 'checkbox' ? control.checked : control.value;
                savePreferences();
            });
        }
        settings.querySelector('.settings__reset').addEventListener('click', () => {
            preferences = { ...defaults };
            syncControls();
            savePreferences();
        });
    }
    setupEffects(publicSite);
}
