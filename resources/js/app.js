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
    window.addEventListener('pageshow', (event) => {
        if (event.persisted) transition?.remove();
    });
    let doorSeen = false;
    try { doorSeen = sessionStorage.getItem('vcraft.door.opened') === '1'; } catch { /* Bộ nhớ phiên có thể bị chặn. */ }
    if (location.pathname === '/' && !doorSeen) {
        const startedAt = Date.now();
        let pageUsed = false;
        const markPageUsed = () => { pageUsed = true; };
        const activityEvents = ['pointerdown', 'keydown', 'wheel', 'touchstart', 'scroll'];
        activityEvents.forEach(name => window.addEventListener(name, markPageUsed, { once: true, passive: true }));
        const clearActivityListeners = () => activityEvents.forEach(name => window.removeEventListener(name, markPageUsed));
        const doorImage = new Image();
        doorImage.src = '/images/cua-sen.webp';
        doorImage.decode().then(() => {
            clearActivityListeners();
            if (!transition || pageUsed || Date.now() - startedAt > 600 || matchMedia('(prefers-reduced-motion: reduce)').matches || document.documentElement.dataset.motion === 'off') {
                transition?.remove();
                return;
            }
            // GT 4.4.4: Chờ người dùng bấm mở cửa, hỗ trợ bàn phím.
            const openButton = document.createElement('button');
            openButton.type = 'button';
            openButton.className = 'page-transition__open';
            openButton.setAttribute('aria-label', 'Mở cửa khám phá làng gốm');
            const hint = document.createElement('span');
            hint.className = 'page-transition__hint';
            hint.textContent = 'Chạm nhẹ để khám phá';
            openButton.append(hint);
            transition.removeAttribute('aria-hidden');
            transition.append(openButton);
            transition.classList.add('page-transition--waiting');
            const hintTimer = window.setTimeout(() => {
                if (transition.isConnected && transition.classList.contains('page-transition--waiting')) {
                    openButton.classList.add('page-transition__open--hint-visible');
                }
            }, 20000);
            openButton.focus({ preventScroll: true });
            openButton.addEventListener('click', () => {
                try { sessionStorage.setItem('vcraft.door.opened', '1'); } catch { /* Không chặn mở cửa khi bộ nhớ bị khóa. */ }
                window.clearTimeout(hintTimer);
                openButton.remove();
                transition.classList.remove('page-transition--waiting');
                transition.classList.add('page-transition--ready');
                window.setTimeout(() => transition.remove(), 3100);
            }, { once: true });
        }).catch(() => { clearActivityListeners(); transition?.remove(); });
    } else {
        transition?.remove();
    }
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
