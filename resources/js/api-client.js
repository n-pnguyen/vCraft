// Gọi AJAX nội bộ bằng fetch, tự gắn X-CSRF-TOKEN (docs/05 mục 9.6) – GT 4.1.4 lớp, kế thừa

// Lỗi kèm mã HTTP để trang xử lý riêng 409 / 422
export class ApiError extends Error {
  constructor(message, status, data = null) {
    super(message);
    this.name = 'ApiError';
    this.status = status;
    this.data = data;
  }
}

export class ApiClient {
  constructor() {
    this.csrfToken = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
  }

  async request(method, url, body) {
    const options = {
      method,
      credentials: 'same-origin',
      headers: {
        Accept: 'application/json', // lỗi trả JSON (422, 409) thay vì chuyển trang
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': this.csrfToken,
      },
    };
    if (body !== undefined) {
      options.headers['Content-Type'] = 'application/json';
      options.body = JSON.stringify(body);
    }

    const response = await fetch(url, options);
    const data = response.status === 204 ? null : await response.json().catch(() => null);

    if (!response.ok) {
      throw new ApiError(data?.message ?? `Lỗi máy chủ (${response.status}).`, response.status, data);
    }

    return data;
  }

  get(url) {
    return this.request('GET', url);
  }

  post(url, body = {}) {
    return this.request('POST', url, body);
  }

  patch(url, body = {}) {
    return this.request('PATCH', url, body);
  }
}

// Báo giá của người mua: lấy danh sách chào giá, chốt (B05)
export class QuoteApi extends ApiClient {
  constructor({ bidsUrl, acceptUrl }) {
    super();
    this.bidsUrl = bidsUrl;
    this.acceptUrl = acceptUrl;
  }

  getBids() {
    return this.get(this.bidsUrl);
  }

  // allocations: [{ bid_id, allocated_quantity }]
  accept(allocations) {
    return this.post(this.acceptUrl, { allocations });
  }
}
