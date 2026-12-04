// Trang duyệt hộ (C01, S1-2): jQuery AJAX + Bootstrap Modal/Toast + bản đồ nhỏ Leaflet
// GT 5.2.6 duyệt DOM, 5.2.7 sự kiện, 5.2.8 hiệu ứng, 5.2.9 $.ajax, 5.3.5 JavaScript API của Bootstrap
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

const $ = window.$;
const bootstrap = window.bootstrap;

const $table = $('#approval-table');
const $count = $('#pending-count');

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

function errorMessage(xhr) {
  return xhr.responseJSON?.message || 'Có lỗi xảy ra, vui lòng thử lại.';
}

// Dòng đã xử lý: đổi badge, mờ dần rồi xóa, cập nhật bộ đếm
function finishRow($row, label, badgeClass) {
  $row.find('.js-status').removeClass('text-bg-warning').addClass(badgeClass).text(label);
  $row.find('button').prop('disabled', true);
  $row.fadeOut(600, () => {
    $row.remove();
    $count.text(Math.max(0, Number($count.text()) - 1));
    if ($table.find('tbody tr').length === 0) {
      $table.find('tbody').append(
        '<tr><td colspan="5" class="text-center text-muted py-5">Không có đơn nào đang chờ duyệt.</td></tr>',
      );
    }
  });
}

// Đơn đã được Admin khác xử lý (409): bỏ dòng khỏi bảng
function handleConflict($row, xhr) {
  showToast(errorMessage(xhr), 'warning');
  if (xhr.status === 409) {
    finishRow($row, 'Đã xử lý', 'text-bg-secondary');
  }
}

// Mở/đóng chi tiết hồ sơ
$table.on('click', '.js-toggle-details', function () {
  const $details = $(this).siblings('.approval-details');
  const opening = !$details.is(':visible');   // đọc trước khi animation bắt đầu
  $details.slideToggle(200);
  $(this).text(opening ? 'Ẩn chi tiết hồ sơ' : 'Xem chi tiết hồ sơ');
});

// ---- Duyệt ----
$table.on('click', '.js-approve', function () {
  const $btn = $(this);
  const $row = $btn.closest('tr');

  if (!window.confirm(`Duyệt hộ "${$row.data('name')}"?`)) return;

  $btn.prop('disabled', true).text('Đang duyệt…');
  $.ajax({
    url: $row.data('approve-url'),
    method: 'PATCH',
    dataType: 'json',
    headers: { Accept: 'application/json' },
  })
    .done((res) => {
      $row.addClass('table-success');
      finishRow($row, 'Đã duyệt', 'text-bg-success');
      showToast(res.message);
    })
    .fail((xhr) => {
      $btn.prop('disabled', false).text('Duyệt');
      handleConflict($row, xhr);
    });
});

// ---- Từ chối: modal nhập lý do ----
const rejectModalEl = document.getElementById('reject-modal');
const rejectModal = new bootstrap.Modal(rejectModalEl);
const $rejectForm = $('#reject-form');
const $reason = $('#reject-reason');
const $reasonError = $rejectForm.find('.js-reject-error');
let $rejectRow = null;

function setReasonError(message) {
  $reason.toggleClass('is-invalid', Boolean(message));
  $reasonError.text(message || '');
}

$table.on('click', '.js-reject', function () {
  $rejectRow = $(this).closest('tr');
  $rejectForm.find('.js-reject-name').text($rejectRow.data('name'));
  $reason.val('');
  setReasonError('');
  rejectModal.show();
});

rejectModalEl.addEventListener('shown.bs.modal', () => $reason.trigger('focus'));

$rejectForm.on('submit', function (e) {
  e.preventDefault();
  if (!$rejectRow) return;

  const reason = $reason.val().trim();
  if (!reason) {
    setReasonError('Vui lòng nhập lý do từ chối.');
    return;
  }

  const $row = $rejectRow;
  const $submit = $rejectForm.find('[type="submit"]').prop('disabled', true);

  $.ajax({
    url: $row.data('reject-url'),
    method: 'PATCH',
    dataType: 'json',
    headers: { Accept: 'application/json' },
    data: { reject_reason: reason },
  })
    .done((res) => {
      rejectModal.hide();
      $row.addClass('table-danger');
      finishRow($row, 'Đã từ chối', 'text-bg-danger');
      showToast(res.message, 'danger');
    })
    .fail((xhr) => {
      if (xhr.status === 422) {
        setReasonError(xhr.responseJSON?.errors?.reject_reason?.[0] || errorMessage(xhr));
        return;
      }
      rejectModal.hide();
      handleConflict($row, xhr);
    })
    .always(() => $submit.prop('disabled', false));
});

// ---- Modal hồ sơ: ảnh giấy xác nhận + bản đồ nhỏ (cách làm như pages/artisan-register.js) ----
const profileModalEl = document.getElementById('profile-modal');
const profileModal = new bootstrap.Modal(profileModalEl);
const mapEl = document.getElementById('approval-map');
const $profile = $(profileModalEl);
let map = null;
let marker = null;
let currentPoint = null;

function initMap() {
  const bounds = L.latLngBounds(JSON.parse(mapEl.dataset.bounds));
  map = L.map(mapEl).fitBounds(bounds);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; OpenStreetMap',
  }).addTo(map);
  // Khung làng Bát Tràng, giống trang đăng ký hộ
  L.rectangle(bounds, { color: '#1F4E8C', weight: 1, fillOpacity: 0.05 }).addTo(map);
}

$table.on('click', '.js-show-profile', function () {
  const $btn = $(this);
  const $row = $btn.closest('tr');
  const proofUrl = $btn.data('proof-url');

  $profile.find('.modal-title').text(`Hồ sơ: ${$row.data('name')}`);
  $profile.find('.js-proof-img').attr('src', proofUrl || '').closest('a').attr('href', proofUrl || '#').prop('hidden', !proofUrl);
  $profile.find('.js-proof-empty').prop('hidden', Boolean(proofUrl));

  const lat = Number($btn.data('lat'));
  const lng = Number($btn.data('lng'));
  currentPoint = lat && lng ? L.latLng(lat, lng) : null;
  $profile.find('.js-location-text').text(
    currentPoint ? `${$btn.data('address')} (${lat.toFixed(7)}, ${lng.toFixed(7)})` : 'Hộ chưa chọn vị trí trên bản đồ.',
  );

  profileModal.show();
});

// Leaflet cần kích thước thật của khung, nên vẽ sau khi modal hiện xong
profileModalEl.addEventListener('shown.bs.modal', () => {
  if (!map) initMap();
  map.invalidateSize();

  if (marker) {
    marker.remove();
    marker = null;
  }
  if (currentPoint) {
    marker = L.circleMarker(currentPoint, { radius: 9, color: '#B5562F', fillOpacity: 0.8 }).addTo(map);
    map.setView(currentPoint, 17);
  }
});
