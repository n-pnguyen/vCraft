// Trang giám sát báo giá Admin (C05, S2-4)
// Mời thêm hộ / hủy yêu cầu qua Bootstrap Modal + jQuery $.ajax, không tải lại trang.
// Server trả 409 khi trạng thái đã đổi (T04, D13), 422 khi dữ liệu sai.
// GT 5.2.7 sự kiện, 5.2.9 $.ajax, 5.3.4 Modal, 5.3.5 JavaScript API của Bootstrap
const $ = window.$;
const bootstrap = window.bootstrap;

// Toast thông báo; dùng .text() để không chèn HTML từ phản hồi (chống XSS)
function showToast(message, type = 'success') {
  const $toast = $(`
    <div class="toast align-items-center text-bg-${type} border-0" role="status" aria-live="polite" aria-atomic="true">
      <div class="d-flex">
        <div class="toast-body"></div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Đóng"></button>
      </div>
    </div>`);
  $toast.find('.toast-body').text(message);
  $('#admin-toasts').append($toast);
  $toast.on('hidden.bs.toast', () => $toast.remove());
  new bootstrap.Toast($toast[0], { delay: 5000 }).show();
}

// Lấy thông báo lỗi đầu tiên: 422 có errors theo trường, 409 chỉ có message
function errorMessage(xhr) {
  const json = xhr.responseJSON || {};
  const firstError = json.errors ? Object.values(json.errors)[0]?.[0] : null;
  return firstError || json.message || 'Có lỗi xảy ra, vui lòng thử lại.';
}

const $table = $('#quotes-table');

if ($table.length) {
  const workshops = $table.data('workshops') || [];
  let $currentRow = null;

  // ---- Mời thêm hộ ----
  const inviteModalEl = document.getElementById('invite-modal');
  const inviteModal = new bootstrap.Modal(inviteModalEl);
  const $invite = $(inviteModalEl);
  const $inviteList = $invite.find('.js-invite-list');
  const $inviteConfirm = $invite.find('.js-invite-confirm');

  function renderInviteList($row) {
    const invited = $row.data('invited') || [];
    const categoryId = Number($row.data('category-id'));

    // Bỏ hộ đã mời; hộ cùng danh mục xếp lên đầu (D26)
    const candidates = workshops
      .filter((w) => !invited.includes(w.id))
      .map((w) => ({ ...w, same: w.categories.includes(categoryId) }))
      .sort((a, b) => Number(b.same) - Number(a.same) || a.name.localeCompare(b.name, 'vi'));

    $inviteList.empty();
    $invite.find('.js-invite-error').text('');

    if (!candidates.length) {
      $inviteList.append($('<p class="text-muted mb-0">').text('Mọi hộ đang hoạt động đều đã được mời.'));
      $inviteConfirm.prop('disabled', true);
      return;
    }

    candidates.forEach((w) => {
      const id = `invite-ws-${w.id}`;
      const $item = $('<div class="form-check">');
      $item.append($('<input class="form-check-input" type="checkbox">').attr({ id, value: w.id }));
      const $label = $('<label class="form-check-label">').attr('for', id).text(w.name);
      if (w.same) $label.append(' ', $('<span class="badge text-bg-light border">').text('Cùng danh mục'));
      $item.append($label);
      $inviteList.append($item);
    });
    $inviteConfirm.prop('disabled', false);
  }

  $table.on('click', '.js-invite', function () {
    $currentRow = $(this).closest('tr');
    $invite.find('.modal-title').text(`Mời thêm hộ – ${$currentRow.data('code')}`);
    $invite.find('.js-invite-note').text('Hộ được mời sẽ thấy yêu cầu trong hộp thư báo giá và gửi chào giá được ngay.');
    renderInviteList($currentRow);
    inviteModal.show();
  });

  $inviteConfirm.on('click', () => {
    const ids = $inviteList.find('input:checked').map((_, el) => Number(el.value)).get();
    if (!ids.length) {
      $invite.find('.js-invite-error').text('Vui lòng chọn ít nhất một hộ.');
      return;
    }
    const $row = $currentRow;
    $inviteConfirm.prop('disabled', true);

    $.ajax({
      url: $row.data('invite-url'),
      method: 'POST',
      dataType: 'json',
      contentType: 'application/json',
      data: JSON.stringify({ workshop_ids: ids }),
      headers: { Accept: 'application/json' },
    })
      .done((res) => {
        // Cập nhật danh sách đã mời để lần mở modal sau không hiện lại
        const invited = ($row.data('invited') || []).concat(res.invited.map((w) => w.id));
        $row.data('invited', invited);
        $row.find('.js-invited-count').text(invited.length);
        showToast(res.message);
        inviteModal.hide();
      })
      .fail((xhr) => {
        if (xhr.status === 422) {
          $invite.find('.js-invite-error').text(errorMessage(xhr));
          return;
        }
        // 409: yêu cầu vừa chốt/hủy/quá hạn → ẩn nút mời
        if (xhr.status === 409) $row.find('.js-invite').remove();
        showToast(errorMessage(xhr), 'warning');
        inviteModal.hide();
      })
      .always(() => $inviteConfirm.prop('disabled', false));
  });

  // ---- Hủy yêu cầu ----
  const cancelModalEl = document.getElementById('cancel-modal');
  const cancelModal = new bootstrap.Modal(cancelModalEl);
  const $cancel = $(cancelModalEl);
  const $reason = $cancel.find('#cancel-reason');
  const $cancelSubmit = $cancel.find('button[type="submit"]');

  function setReasonError(message) {
    $reason.toggleClass('is-invalid', Boolean(message));
    $cancel.find('.js-cancel-error').text(message || '');
  }

  $table.on('click', '.js-cancel', function () {
    $currentRow = $(this).closest('tr');
    $cancel.find('.js-cancel-question').text(`Hủy yêu cầu ${$currentRow.data('code')}?`);
    $reason.val('');
    setReasonError('');
    cancelModal.show();
  });

  $cancel.find('.js-cancel-form').on('submit', (e) => {
    e.preventDefault();
    const reason = $reason.val().trim();
    if (!reason) {
      setReasonError('Vui lòng nhập lý do hủy.');
      return;
    }
    const $row = $currentRow;
    $cancelSubmit.prop('disabled', true);

    $.ajax({
      url: $row.data('cancel-url'),
      method: 'PATCH',
      dataType: 'json',
      contentType: 'application/json',
      data: JSON.stringify({ reason }),
      headers: { Accept: 'application/json' },
    })
      .done((res) => {
        $row.find('.js-status')
          .attr('class', 'badge text-bg-secondary js-status')
          .text(res.status_label);
        $row.find('.js-invite, .js-cancel').remove();
        showToast(res.message);
        cancelModal.hide();
      })
      .fail((xhr) => {
        if (xhr.status === 422) {
          setReasonError(errorMessage(xhr));
          return;
        }
        if (xhr.status === 409) $row.find('.js-invite, .js-cancel').remove();
        showToast(errorMessage(xhr), 'warning');
        cancelModal.hide();
      })
      .always(() => $cancelSubmit.prop('disabled', false));
  });
}
