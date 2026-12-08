const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

const showErrors = (form, response) => {
  const target = form.querySelector('[data-milestone-errors]');
  if (!target) return;
  const messages = Object.values(response.errors || {}).flat();
  target.textContent = messages[0] || response.message || 'Không thể lưu mốc thời gian.';
};

const milestoneRequest = async (url, method, form = null) => {
  const body = form
    ? Object.fromEntries(new FormData(form).entries())
    : undefined;
  const response = await fetch(url, {
    method,
    headers: {
      Accept: 'application/json',
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': csrfToken,
    },
    body: body ? JSON.stringify(body) : undefined,
  });

  if (!response.ok) {
    let payload = {};
    try { payload = await response.json(); } catch { payload = {}; }
    if (form) showErrors(form, payload);
    throw new Error(payload.message || 'Không thể cập nhật mốc thời gian.');
  }

  return response.status === 204 ? null : response.json();
};

document.querySelectorAll('[data-milestone-form]').forEach((form) => {
  form.addEventListener('submit', async (event) => {
    event.preventDefault();
    const errorTarget = form.querySelector('[data-milestone-errors]');
    if (errorTarget) errorTarget.textContent = '';

    try {
      await milestoneRequest(form.action, form.dataset.method || 'POST', form);
      window.location.reload();
    } catch {
      // Lỗi hợp lệ đã hiển thị ngay trong form.
    }
  });
});

document.querySelectorAll('[data-milestone-delete]').forEach((button) => {
  button.addEventListener('click', async () => {
    if (!window.confirm('Xóa mốc và toàn bộ ảnh chứng minh?')) return;
    const form = button.closest('[data-milestone-form]');

    try {
      await milestoneRequest(button.dataset.url, 'DELETE', null);
      window.location.reload();
    } catch (error) {
      const target = form?.querySelector('[data-milestone-errors]');
      if (target) target.textContent = error.message;
    }
  });
});

document.querySelectorAll('[data-image-upload]').forEach((form) => {
  form.addEventListener('images:stored', () => window.location.reload());
});

document.querySelectorAll('[data-qr-print]').forEach((link) => {
  link.addEventListener('click', (event) => {
    event.preventDefault();
    const popup = window.open(link.href, link.dataset.printWindow || 'inqr', 'width=900,height=700');
    const status = document.querySelector('[data-qr-print-status]');
    if (!popup && status) status.textContent = 'Trình duyệt đã chặn cửa sổ in. Vui lòng cho phép cửa sổ bật lên.';
  });
});

document.querySelector('[data-print-labels]')?.addEventListener('click', () => window.print());

window.addEventListener('afterprint', () => {
  window.opener?.postMessage({ type: 'vcraft:qr-printed' }, window.location.origin);
});

window.addEventListener('message', (event) => {
  if (event.origin !== window.location.origin || event.data?.type !== 'vcraft:qr-printed') return;
  const status = document.querySelector('[data-qr-print-status]');
  if (status) status.textContent = 'Đã gửi lệnh in nhãn QR.';
});
