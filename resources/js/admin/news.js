// Trang tin tức Admin (C02, C03, S2-4)
// - Danh sách: modal xác nhận xóa
// - Form: xem trước ảnh bìa, chỉ bật "Nổi bật" khi chuyên mục là Xúc tiến (server vẫn kiểm tra – D26)
// GT 5.2.7 sự kiện, 5.3.4 Modal, 5.3.5 JavaScript API của Bootstrap
const $ = window.$;
const bootstrap = window.bootstrap;

// ---- Danh sách: xóa ----
const deleteModalEl = document.getElementById('delete-news-modal');

if (deleteModalEl) {
  const modal = new bootstrap.Modal(deleteModalEl);
  const $modal = $(deleteModalEl);

  $(document).on('click', '.js-delete-news', function () {
    // .text() để tiêu đề không bị hiểu là HTML (chống XSS)
    $modal.find('.js-delete-title').text($(this).data('title'));
    $modal.find('form').attr('action', $(this).data('url'));
    modal.show();
  });
}

// ---- Form: ảnh bìa + nổi bật ----
const $cover = $('#cover');
const $preview = $('#cover-preview');

if ($cover.length) {
  let objectUrl = null;

  $cover.on('change', function () {
    const file = this.files[0];
    if (objectUrl) URL.revokeObjectURL(objectUrl);
    if (!file) return;

    objectUrl = URL.createObjectURL(file);
    $preview.attr({ src: objectUrl, alt: 'Xem trước ảnh bìa mới' }).removeClass('d-none');
  });
}

const $category = $('#category');
const $featured = $('#is_featured');

if ($category.length && $featured.length) {
  const allowed = $featured.data('featured-category');

  const syncFeatured = () => {
    const ok = $category.val() === allowed;
    $featured.prop('disabled', !ok);
    if (!ok) $featured.prop('checked', false);
  };

  $category.on('change', syncFeatured);
  syncFeatured();
}
