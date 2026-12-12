{{-- Giám sát yêu cầu báo giá (C05, S2-4): mời thêm hộ, hủy yêu cầu vi phạm bằng Bootstrap Modal + jQuery AJAX --}}
@extends('layouts.admin')

@section('title', 'Báo giá | Quản trị vCraft')

@php
    $statusBadges = [
        'sent' => 'text-bg-info',
        'bidding' => 'text-bg-primary',
        'accepted' => 'text-bg-warning',
        'in_production' => 'text-bg-dark',
        'delivered' => 'text-bg-success',
        'cancelled' => 'text-bg-secondary',
    ];
    // Hộ active cho modal "Mời thêm hộ": JS lọc theo từng yêu cầu (đã mời, cùng danh mục)
    $workshopData = $workshops->map(fn ($w) => [
        'id' => $w->id,
        'name' => $w->name,
        'categories' => $w->categories->pluck('id')->all(),
    ])->values();
@endphp

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <h1 class="h3 mb-0">Giám sát báo giá</h1>
    </div>

    <p class="text-muted small">
        Danh sách không gồm yêu cầu nháp. Chỉ yêu cầu chung đang nhận chào giá mới mời thêm hộ được (đơn lớn cần nhiều hộ, G06).
    </p>

    @error('quote')
        <div class="alert alert-warning">{{ $message }}</div>
    @enderror
    @error('workshop_ids')
        <div class="alert alert-warning">{{ $message }}</div>
    @enderror
    @error('reason')
        <div class="alert alert-warning">{{ $message }}</div>
    @enderror

    {{-- Bộ lọc bằng query string (GET) --}}
    <form class="row g-2 align-items-end mb-3" method="GET" action="{{ route('admin.quotes.index') }}">
        <div class="col-12 col-md-4">
            <label class="form-label small mb-1" for="filter-q">Mã hoặc tiêu đề</label>
            <input class="form-control" type="search" id="filter-q" name="q" value="{{ $filters['q'] }}">
        </div>
        <div class="col-6 col-md-3">
            <label class="form-label small mb-1" for="filter-status">Trạng thái</label>
            <select class="form-select" id="filter-status" name="trang-thai">
                <option value="">Tất cả</option>
                @foreach ($statusLabels as $value => $label)
                    <option value="{{ $value }}" @selected($filters['status'] === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-md-3">
            <label class="form-label small mb-1" for="filter-type">Loại</label>
            <select class="form-select" id="filter-type" name="loai">
                <option value="">Tất cả</option>
                @foreach ($typeLabels as $value => $label)
                    <option value="{{ $value }}" @selected($filters['type'] === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-12 col-md-2 d-grid">
            <button class="btn btn-outline-secondary" type="submit">Lọc</button>
        </div>
    </form>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="quotes-table" data-workshops="{{ $workshopData->toJson() }}">
                <thead class="table-light">
                    <tr>
                        <th scope="col">Yêu cầu</th>
                        <th scope="col" class="d-none d-lg-table-cell">Người mua</th>
                        <th scope="col" class="d-none d-md-table-cell">Số lượng · hạn</th>
                        <th scope="col" class="text-center">Hộ mời / chào giá</th>
                        <th scope="col">Trạng thái</th>
                        <th scope="col" class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($quotes as $quote)
                        <tr data-code="{{ $quote->code }}"
                            data-category-id="{{ $quote->category_id }}"
                            data-invited="{{ $quote->invitedWorkshops->pluck('id')->toJson() }}"
                            data-invite-url="{{ route('admin.quotes.invite', $quote) }}"
                            data-cancel-url="{{ route('admin.quotes.cancel', $quote) }}">
                            <td>
                                <div class="small text-muted">{{ $quote->code }} · {{ $typeLabels[$quote->type] ?? $quote->type }}</div>
                                <div class="fw-semibold">{{ $quote->title }}</div>
                                <div class="small">
                                    {{ $quote->category?->name }}
                                    @if ($quote->targetWorkshop)
                                        · Hộ: {{ $quote->targetWorkshop->name }}
                                    @endif
                                </div>
                                @if ($quote->cancel_reason)
                                    <div class="small text-danger">Lý do hủy: {{ $quote->cancel_reason }}</div>
                                @endif
                            </td>
                            <td class="d-none d-lg-table-cell">
                                <div>{{ $quote->buyer?->name }}</div>
                                <div class="small text-muted">{{ $quote->buyer?->email }}</div>
                            </td>
                            <td class="d-none d-md-table-cell text-nowrap">
                                <div>{{ number_format($quote->quantity, 0, ',', '.') }} {{ $quote->unit }}</div>
                                <div class="small text-muted">Chào giá đến {{ $quote->bidding_deadline?->format('H:i d/m/Y') }}</div>
                                <div class="small text-muted">Giao trước {{ $quote->needed_by?->format('d/m/Y') }}</div>
                            </td>
                            <td class="text-center text-nowrap">
                                <span class="js-invited-count">{{ $quote->invitedWorkshops->count() }}</span> /
                                {{ $quote->open_bids_count }}
                            </td>
                            <td>
                                <span class="badge {{ $statusBadges[$quote->status] ?? 'text-bg-light' }} js-status">
                                    {{ $statusLabels[$quote->status] ?? $quote->status }}
                                </span>
                            </td>
                            <td class="text-end text-nowrap">
                                {{-- Ẩn nút theo trạng thái (T04); server vẫn kiểm tra lại dưới khóa (D26) --}}
                                @if (\App\Services\QuoteMonitorService::canInvite($quote))
                                    <button type="button" class="btn btn-outline-primary btn-sm js-invite">Mời thêm hộ</button>
                                @endif
                                @if (\App\Services\QuoteMonitorService::canCancel($quote))
                                    <button type="button" class="btn btn-outline-danger btn-sm js-cancel">Hủy</button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">Không có yêu cầu báo giá phù hợp.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $quotes->links('pagination::bootstrap-5') }}</div>

    {{-- Modal mời thêm hộ (GT 5.3.4); danh sách hộ do JS dựng --}}
    <div class="modal fade" id="invite-modal" tabindex="-1" aria-labelledby="invite-modal-title" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="invite-modal-title">Mời thêm hộ</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                </div>
                <div class="modal-body">
                    <p class="small text-muted js-invite-note"></p>
                    <div class="js-invite-list"></div>
                    <div class="invalid-feedback d-block js-invite-error"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                    <button type="button" class="btn btn-primary js-invite-confirm">Mời</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal hủy yêu cầu: bắt buộc lý do --}}
    <div class="modal fade" id="cancel-modal" tabindex="-1" aria-labelledby="cancel-modal-title" aria-hidden="true">
        <div class="modal-dialog">
            <form class="modal-content js-cancel-form" novalidate>
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="cancel-modal-title">Hủy yêu cầu</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-2 js-cancel-question"></p>
                    <label class="form-label" for="cancel-reason">Lý do hủy <span class="text-danger">*</span></label>
                    <textarea class="form-control" id="cancel-reason" name="reason" rows="3" maxlength="255" required></textarea>
                    <div class="invalid-feedback js-cancel-error"></div>
                    <p class="small text-muted mt-2 mb-0">Các chào giá đang mở sẽ bị từ chối. Không thể hoàn tác.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                    <button type="submit" class="btn btn-danger">Hủy yêu cầu</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    @vite('resources/js/admin/quotes.js')
@endpush
