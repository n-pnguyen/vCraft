// GT 4.4.4 · Giữ nguyên ô nhập để trình quản lý mật khẩu vẫn hoạt động.
for (const input of document.querySelectorAll('.auth-form input[type=password]')) {
    const wrap = document.createElement('div');
    wrap.className = 'password-field';
    const button = document.createElement('button');
    button.type = 'button';
    button.setAttribute('aria-controls', input.id);
    const toggle = visible => {
        input.type = visible ? 'text' : 'password';
        button.setAttribute('aria-label', (visible ? 'Ẩn ' : 'Hiện ') + input.labels[0].textContent.trim().toLowerCase());
        button.textContent = visible ? 'Ẩn' : 'Hiện';
    };
    toggle(false);
    button.addEventListener('click', () => toggle(input.type === 'password'));
    input.before(wrap);
    wrap.append(input, button);
}

const confirm = document.querySelector('.auth-form input[name=password_confirmation]');
if (confirm) {
    const password = confirm.form.elements.password;
    const message = document.createElement('p');
    message.className = 'auth-form__error';
    message.setAttribute('aria-live', 'polite');
    confirm.closest('.auth-form__field').append(message);
    const check = () => {
        const mismatch = confirm.value && confirm.value !== password.value;
        confirm.setCustomValidity(mismatch ? 'Mật khẩu nhập lại chưa khớp.' : '');
        message.textContent = password.validity.tooShort ? 'Mật khẩu cần ít nhất 8 ký tự.' : mismatch ? confirm.validationMessage : '';
    };
    for (const field of [password, confirm]) field.addEventListener('input', check);
}
