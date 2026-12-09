// GT 4.4.4: chuyển đổi chế độ hiển thị mật khẩu.
const visibility = document.querySelector('[data-password-visibility]');
if (visibility) {
    visibility.addEventListener('change', () => {
        for (const id of ['current_password', 'new_password', 'password_confirmation']) {
            const input = document.getElementById(id);
            if (input) input.type = visibility.checked ? 'text' : 'password';
        }
    });
}

// GT 4.4.4: lựa chọn chế độ hiển thị.
const themeSelector = document.querySelector('[data-theme-choice]');
if (themeSelector) {
    try {
        const stored = localStorage.getItem('vcraft-theme');
        if (['system', 'light', 'dark'].includes(stored)) themeSelector.value = stored;
    } catch { /* Vẫn cho phép đổi trong phiên hiện tại. */ }
    themeSelector.addEventListener('change', () => {
        document.dispatchEvent(new CustomEvent('vcraft:theme-change', { detail: themeSelector.value }));
    });
    document.addEventListener('vcraft:theme-storage-error', () => {
        const message = document.querySelector('[data-theme-message]');
        if (message) { message.textContent = 'Trình duyệt không cho phép lưu lựa chọn; chế độ chỉ áp dụng trong lần mở trang này.'; message.hidden = false; }
    });
}
