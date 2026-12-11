// So sánh + chốt chào giá của người mua (B05, G06, T04) – docs/06 "So sánh chào giá"
// GT 4.1.1 Number(), 4.1.3 sort/reduce, 4.1.4 QuoteApi extends ApiClient, 4.4.7 confirm()
import { ApiError, QuoteApi } from '../api-client';

const REFRESH_MS = 15000;
const OPEN_STATUSES = ['sent', 'bidding'];
const money = new Intl.NumberFormat('vi-VN');

const root = document.querySelector('[data-quote-compare]');
if (root) {
  initCompare(root);
}

function initCompare(root) {
  const api = new QuoteApi({ bidsUrl: root.dataset.bidsUrl, acceptUrl: root.dataset.acceptUrl });
  const quantity = Number(root.dataset.quantity);
  const unit = root.dataset.unit ?? '';
  const form = root.querySelector('[data-compare-form]');
  const tbody = root.querySelector('[data-compare-body]');
  const totalEl = root.querySelector('[data-compare-total]');
  const submit = root.querySelector('[data-compare-submit]');
  const errorEl = root.querySelector('[data-compare-error]');
  const noticeEl = root.querySelector('[data-compare-notice]');
  const sortButtons = root.querySelectorAll('[data-sort]');

  const state = {
    bids: [],
    sortKey: 'unit_price',
    sortDir: 1,
    allocations: new Map(), // bid_id → chuỗi người dùng gõ
    open: OPEN_STATUSES.includes(root.dataset.status),
    busy: false,
    timer: null,
  };

  // Giữ số người dùng kịp gõ trước khi lần tải đầu xong
  tbody.querySelectorAll('[data-allocation]').forEach((input) => {
    if (input.value !== '') state.allocations.set(Number(input.closest('tr').dataset.bidId), input.value);
  });

  tbody.addEventListener('input', (event) => {
    if (!event.target.matches('[data-allocation]')) return;
    state.allocations.set(Number(event.target.closest('tr').dataset.bidId), event.target.value);
    hide(errorEl);
    updateTotal();
  });

  sortButtons.forEach((button) => {
    button.addEventListener('click', () => {
      const key = button.dataset.sort;
      state.sortDir = state.sortKey === key ? -state.sortDir : 1;
      state.sortKey = key;
      render();
    });
  });

  form.addEventListener('submit', onSubmit);

  updateTotal();
  refresh();
  if (state.open) {
    state.timer = setInterval(refresh, REFRESH_MS);
  }

  async function refresh() {
    if (document.hidden || state.busy || !state.open) return;

    try {
      const json = await api.getBids();
      const ids = new Set(json.data.map((bid) => bid.id));
      let dropped = false;
      for (const id of state.allocations.keys()) {
        if (!ids.has(id)) {
          state.allocations.delete(id);
          dropped = true;
        }
      }
      state.bids = json.data;
      render();

      if (dropped) {
        showNotice('Một hộ vừa rút chào giá; phần số lượng đã giao cho hộ đó được bỏ đi.');
      }
      // Ngừng tự làm mới khi trạng thái khác sent/bidding
      if (!OPEN_STATUSES.includes(json.status)) {
        stop('Yêu cầu đã chuyển sang trạng thái mới. Tải lại trang để xem kết quả.');
      }
    } catch (error) {
      if (error instanceof ApiError && [401, 403, 404].includes(error.status)) {
        stop(error.message);
      } else {
        showNotice('Chưa tải được chào giá mới, sẽ thử lại sau 15 giây.');
      }
    }
  }

  function sortedBids() {
    const { sortKey, sortDir } = state;
    // GT 4.1.3: sort trên bản sao, không đổi thứ tự gốc
    return [...state.bids].sort((a, b) => {
      if (sortKey === 'workshop') return a.workshop.name.localeCompare(b.workshop.name, 'vi') * sortDir;
      if (sortKey === 'delivery_date') return a.delivery_date.localeCompare(b.delivery_date) * sortDir;
      return (Number(a[sortKey]) - Number(b[sortKey])) * sortDir;
    });
  }

  function render() {
    const rows = sortedBids().map(renderRow);
    if (rows.length === 0) {
      const td = el('td', { colSpan: 7, className: 'compare-table__empty' },
        'Chưa có chào giá nào. Bảng tự cập nhật mỗi 15 giây.');
      rows.push(el('tr', {}, td));
    }
    tbody.replaceChildren(...rows);

    sortButtons.forEach((button) => {
      const th = button.closest('th');
      if (button.dataset.sort === state.sortKey) {
        th.setAttribute('aria-sort', state.sortDir === 1 ? 'ascending' : 'descending');
      } else {
        th.removeAttribute('aria-sort');
      }
    });
    updateTotal();
  }

  // Dựng DOM bằng textContent, không dùng innerHTML với dữ liệu người dùng
  function renderRow(bid, index) {
    const tr = el('tr', {});
    tr.dataset.bidId = String(bid.id);

    const link = el('a', { href: bid.workshop.url }, bid.workshop.name);
    const badge = el('span', { className: `quote-badge ${bid.on_time ? 'quote-badge--ok' : 'quote-badge--late'}` },
      bid.on_time ? 'Kịp hạn' : 'Trễ hạn');

    const hidden = el('input', { type: 'hidden', name: `allocations[${index}][bid_id]`, value: String(bid.id) });
    const input = el('input', {
      type: 'number',
      name: `allocations[${index}][allocated_quantity]`,
      min: '0',
      max: String(bid.quantity_offered),
      step: '1',
      inputMode: 'numeric',
      className: 'compare-table__qty',
      value: state.allocations.get(bid.id) ?? '',
      disabled: bid.status !== 'submitted' || !state.open,
    });
    input.dataset.allocation = '';
    input.setAttribute('aria-label', `Số lượng giao cho ${bid.workshop.name}`);

    const note = cell('Lời chào', bid.note ?? '');
    note.classList.add('quote-text');

    tr.append(
      cell('Hộ', link),
      cell('Đơn giá', `${money.format(bid.unit_price)} ₫`),
      cell('Nhận làm', `${money.format(bid.quantity_offered)} ${unit}`),
      cell('Thành tiền', `${money.format(bid.total_price)} ₫`),
      cell('Ngày giao', `${formatDate(bid.delivery_date)} `, badge),
      note,
      cell('Giao số lượng', hidden, input),
    );

    return tr;
  }

  function updateTotal() {
    const rows = [...tbody.querySelectorAll('tr[data-bid-id]')];
    let valid = true;

    rows.forEach((row) => {
      const input = row.querySelector('[data-allocation]');
      if (!input) return;
      const value = input.value === '' ? 0 : Number(input.value);
      const bad = !Number.isInteger(value) || value < 0 || value > Number(input.max);
      row.classList.toggle('compare-table__row--invalid', bad);
      input.setAttribute('aria-invalid', String(bad));
      if (bad) valid = false;
    });

    // GT 4.1.1 + 4.1.3: Number() tránh nối chuỗi "10" + "5"; reduce cộng tổng
    const total = [...state.allocations.values()].reduce((sum, value) => sum + (Number(value) || 0), 0);
    totalEl.textContent = `${money.format(total)} / ${money.format(quantity)} ${unit}`;
    root.classList.toggle('quote-compare--complete', total === quantity);

    submit.disabled = !(state.open && !state.busy && valid && total === quantity);
  }

  async function onSubmit(event) {
    event.preventDefault();
    if (submit.disabled) return;

    const allocations = [...state.allocations.entries()]
      .filter(([, value]) => Number(value) > 0)
      .map(([id, value]) => ({ bid_id: id, allocated_quantity: Number(value) }));

    if (!window.confirm(`Chốt chào giá với ${allocations.length} hộ? Sau khi chốt không thể thay đổi.`)) return;

    state.busy = true;
    updateTotal();
    hide(errorEl);

    try {
      const result = await api.accept(allocations);
      stop();
      window.location.assign(result.redirect);
    } catch (error) {
      if (error instanceof ApiError && error.status === 409) {
        // Tab khác vừa chốt, hoặc hộ vừa rút chào giá (T04)
        stop();
        showError(`Yêu cầu đã thay đổi, tải lại trang. ${error.message}`, true);
      } else if (error instanceof ApiError && error.status === 422) {
        const messages = Object.values(error.data?.errors ?? {}).flat();
        showError(messages.length ? messages.join(' ') : error.message);
      } else {
        showError(error.message || 'Không gửi được, hãy thử lại.');
      }
    } finally {
      state.busy = false;
      updateTotal();
    }
  }

  function stop(message) {
    clearInterval(state.timer);
    state.open = false;
    tbody.querySelectorAll('[data-allocation]').forEach((input) => { input.disabled = true; });
    updateTotal();
    if (message) showNotice(message);
  }

  function showNotice(message) {
    noticeEl.textContent = message;
    noticeEl.hidden = false;
  }

  function showError(message, withReload = false) {
    errorEl.replaceChildren(document.createTextNode(message));
    if (withReload) {
      const button = el('button', { type: 'button', className: 'btn btn--outline' }, 'Tải lại trang');
      button.addEventListener('click', () => window.location.reload());
      errorEl.append(' ', button);
    }
    errorEl.hidden = false;
  }
}

function cell(label, ...children) {
  const td = el('td', {}, ...children);
  td.dataset.label = label;
  return td;
}

function el(tag, props, ...children) {
  const node = Object.assign(document.createElement(tag), props);
  node.append(...children);
  return node;
}

function hide(node) {
  node.hidden = true;
}

// 2026-12-15 → 15/12/2026
function formatDate(iso) {
  return iso.split('-').reverse().join('/');
}
