// Trang người dùng (C01, S1-2)
// - Danh sách: khóa/mở khóa qua Bootstrap Modal + jQuery $.ajax, không tải lại trang
// - Cấp tài khoản hộ: click bản đồ Leaflet chọn tọa độ (giống trang đăng ký hộ)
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
  new bootstrap.Toast($toast[0], { delay: 4000 }).show();
}

// ---- Danh sách: khóa / mở khóa ----
const $table = $('#users-table');

if ($table.length) {
  const modalEl = document.getElementById('lock-modal');
  const modal = new bootstrap.Modal(modalEl);
  const $modal = $(modalEl);
  const $confirm = $modal.find('.js-lock-confirm');
  let $currentRow = null;
  let currentAction = null;

  const TEXT = {
    lock: {
      title: 'Khóa tài khoản',
      question: (email) => `Khóa tài khoản ${email}?`,
      note: 'Người này bị đăng xuất ở lần bấm kế tiếp và không đăng nhập được. Hộ bị khóa sẽ ẩn khỏi bản đồ và lời mời báo giá.',
      button: 'Khóa',
      buttonClass: 'btn-danger',
    },
    unlock: {
      title: 'Mở khóa tài khoản',
      question: (email) => `Mở khóa tài khoản ${email}?`,
      note: 'Tài khoản trở lại trạng thái hoạt động, bộ đếm đăng nhập sai được xóa.',
      button: 'Mở khóa',
      buttonClass: 'btn-success',
    },
  };

  // Vẽ lại ô trạng thái và nút sau khi đổi
  function renderRow($row, status, label) {
    const isLocked = status === 'locked';
    $row.find('.js-status')
      .removeClass('text-bg-success text-bg-danger text-bg-warning text-bg-secondary')
      .addClass(isLocked ? 'text-bg-danger' : 'text-bg-success')
      .text(label);
    $row.find('.js-toggle-lock')
      .data('action', isLocked ? 'unlock' : 'lock')
      .attr('data-action', isLocked ? 'unlock' : 'lock')
      .toggleClass('btn-outline-danger', !isLocked)
      .toggleClass('btn-outline-success', isLocked)
      .text(isLocked ? 'Mở khóa' : 'Khóa')
      .prop('disabled', false);
  }

  $table.on('click', '.js-toggle-lock', function () {
    $currentRow = $(this).closest('tr');
    currentAction = $(this).attr('data-action');
    const t = TEXT[currentAction];

    $modal.find('.modal-title').text(t.title);
    $modal.find('.js-lock-question').text(t.question($currentRow.data('email')));
    $modal.find('.js-lock-note').text(t.note);
    $confirm.text(t.button).removeClass('btn-danger btn-success').addClass(t.buttonClass);
    modal.show();
  });

  $confirm.on('click', () => {
    if (!$currentRow) return;
    const $row = $currentRow;
    const $btn = $row.find('.js-toggle-lock').prop('disabled', true);
    $confirm.prop('disabled', true);

    $.ajax({
      url: $row.data(currentAction === 'lock' ? 'lock-url' : 'unlock-url'),
      method: 'PATCH',
      dataType: 'json',
      headers: { Accept: 'application/json' },
    })
      .done((res) => {
        renderRow($row, res.status, res.status_label);
        showToast(res.message, res.status === 'locked' ? 'danger' : 'success');
      })
      .fail((xhr) => {
        $btn.prop('disabled', false);
        // 409: tự khóa mình, hoặc trạng thái đã đổi (Admin khác vừa xử lý)
        showToast(xhr.responseJSON?.message || 'Có lỗi xảy ra, vui lòng thử lại.', 'warning');
      })
      .always(() => {
        $confirm.prop('disabled', false);
        modal.hide();
      });
  });
}

// ---- Cấp tài khoản hộ: chọn tọa độ ----
const mapEl = document.getElementById('location-map');

if (mapEl) {
  // Chỉ nạp Leaflet ở trang tạo, trang danh sách không cần
  Promise.all([import('leaflet'), import('leaflet/dist/leaflet.css')]).then(([{ default: L }]) => {
    const latInput = document.getElementById('latitude');
    const lngInput = document.getElementById('longitude');
    const text = document.getElementById('location-text');
    const bounds = L.latLngBounds(JSON.parse(mapEl.dataset.bounds));

    const map = L.map(mapEl, { maxBounds: bounds.pad(0.5) }).fitBounds(bounds);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      maxZoom: 19,
      attribution: '&copy; OpenStreetMap',
    }).addTo(map);
    L.rectangle(bounds, { color: '#1F4E8C', weight: 1, fillOpacity: 0.05 }).addTo(map);

    let marker = null;
    const setPoint = (latlng) => {
      if (!bounds.contains(latlng)) {
        text.textContent = 'Vị trí phải nằm trong khu làng Bát Tràng (khung xanh).';
        return;
      }
      const lat = latlng.lat.toFixed(7);
      const lng = latlng.lng.toFixed(7);
      latInput.value = lat;
      lngInput.value = lng;
      text.textContent = `Đã chọn: ${lat}, ${lng}`;

      if (marker) {
        marker.setLatLng(latlng);
      } else {
        marker = L.circleMarker(latlng, { radius: 9, color: '#B5562F', fillOpacity: 0.8 }).addTo(map);
      }
    };

    map.on('click', (e) => setPoint(e.latlng));

    // Giữ điểm đã chọn khi form bị trả về do lỗi
    if (mapEl.dataset.lat && mapEl.dataset.lng) {
      setPoint(L.latLng(Number(mapEl.dataset.lat), Number(mapEl.dataset.lng)));
    }
  });
}
