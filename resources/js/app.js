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
