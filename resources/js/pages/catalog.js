// GT 6.5: tải thêm mẩu HTML, vẫn giữ liên kết phân trang khi không có JavaScript.
const catalog = document.querySelector('[data-ajax-url]');
catalog?.addEventListener('click', async (event) => {
    const link = event.target.closest('[data-load-more]');
    if (!link) return;
    event.preventDefault();
    if (link.dataset.loading) return;
    link.dataset.loading = 'true';
    const original = link.textContent;
    link.textContent = 'Đang tải…';
    try {
        const url = new URL(catalog.dataset.ajaxUrl, location.origin);
        url.search = new URL(link.href).search;
        const response = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
        if (!response.ok) throw new Error('Không tải được sản phẩm');
        const fragment = document.createElement('template');
        fragment.innerHTML = await response.text();
        const items = fragment.content.querySelector('[data-product-items]');
        if (!items) throw new Error('Dữ liệu không hợp lệ');
        catalog.querySelector('[data-product-items]').append(...items.children);
        const next = fragment.content.querySelector('[data-product-more]');
        const current = link.closest('[data-product-more]');
        if (next) current.replaceWith(next); else current.remove();
    } catch {
        link.textContent = original;
        delete link.dataset.loading;
        link.insertAdjacentText('afterend', ' Không tải được, vui lòng thử lại.');
    }
});

const filters = document.querySelector('.catalog-filter');
filters?.addEventListener('submit', event => {
    event.preventDefault();
    const url = new URL(filters.action);
    for (const [key, value] of new FormData(filters)) {
        if (value && key !== '_token') url.searchParams.set(key, value);
    }
    history.replaceState(null, '', url);
    location.reload();
});
