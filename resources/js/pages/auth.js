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
        button.setAttribute('aria-pressed', String(visible));
        const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
        svg.setAttribute('viewBox', '0 0 24 24');
        svg.setAttribute('aria-hidden', 'true');
        svg.setAttribute('fill', 'none');
        svg.setAttribute('stroke', 'currentColor');
        svg.setAttribute('stroke-width', '1.8');
        const eye = document.createElementNS('http://www.w3.org/2000/svg', 'path');
        eye.setAttribute('d', 'M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z');
        const pupil = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
        pupil.setAttribute('cx', '12'); pupil.setAttribute('cy', '12'); pupil.setAttribute('r', '3');
        svg.append(eye, pupil);
        if (visible) {
            const slash = document.createElementNS('http://www.w3.org/2000/svg', 'path');
            slash.setAttribute('d', 'M4 4l16 16');
            svg.append(slash);
        }
        button.replaceChildren(svg);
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
