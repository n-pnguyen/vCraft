{{-- Duyệt hộ sản xuất (C01, S1-2): Bootstrap table + modal, thao tác bằng jQuery AJAX --}}
@extends('layouts.admin')

@section('title', 'Duyệt hộ | Quản trị vCraft')

@php
    $styleLabels = ['traditional' => 'Truyền thống', 'modern' => 'Hiện đại', 'mixed' => 'Kết hợp'];
@endphp

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <h1 class="h3 mb-0">Duyệt hộ sản xuất</h1>
        <span class="badge text-bg-warning fs-6">
            <span id="pending-count">{{ $pending->total() }}</span> đơn chờ duyệt
        </span>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="approval-table">
                <thead class="table-light">
                    <tr>
                        <th scope="col">Hộ / chủ hộ</th>
                        <th scope="col" class="d-none d-lg-table-cell">Danh mục</th>
                        <th scope="col" class="d-none d-md-table-cell">Ngày gửi</th>
                        <th scope="col">Trạng thái</th>
                        <th scope="col" class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pending as $artisan)
                        @php $workshop = $artisan->workshop; @endphp
                        <tr data-id="{{ $artisan->id }}"
                            data-name="{{ $workshop?->name }}"
                            data-approve-url="{{ route('ajax.admin.approvals.approve', $artisan) }}"
                            data-reject-url="{{ route('ajax.admin.approvals.reject', $artisan) }}">
                            <td>
                                <div class="fw-semibold">{{ $workshop?->name ?? '(chưa có hồ sơ xưởng)' }}</div>
                                <div class="small text-muted">{{ $artisan->name }} · {{ $artisan->email }}</div>
                                <button type="button" class="btn btn-link btn-sm p-0 js-toggle-details">Xem chi tiết hồ sơ</button>

                                {{-- Chi tiết hồ sơ, mở/đóng bằng .slideToggle() (GT 5.2.8) --}}
                                <div class="approval-details small mt-2">
                                    @if ($workshop)
                                        <dl class="row mb-0">
                                            <dt class="col-sm-4">Điện thoại</dt>
                                            <dd class="col-sm-8">{{ $artisan->phone ?: '—' }}</dd>
                                            <dt class="col-sm-4">Phong cách</dt>
                                            <dd class="col-sm-8">{{ $styleLabels[$workshop->style] ?? $workshop->style }}</dd>
                                            <dt class="col-sm-4">Địa chỉ</dt>
                                            <dd class="col-sm-8">{{ $workshop->address }}</dd>
                                            <dt class="col-sm-4">Thành lập / số đời</dt>
                                            <dd class="col-sm-8">{{ $workshop->founded_year ?? '—' }} / {{ $workshop->generations ?? '—' }}</dd>
                                            <dt class="col-sm-4">Giờ mở cửa</dt>
                                            <dd class="col-sm-8">{{ $workshop->opening_hours ?: '—' }}</dd>
                                            <dt class="col-sm-4">Giới thiệu ngắn</dt>
                                            <dd class="col-sm-8">{{ $workshop->short_intro }}</dd>
                                            <dt class="col-sm-4">Lịch sử gia đình</dt>
                                            <dd class="col-sm-8 approval-details__history">{{ $workshop->family_history }}</dd>
                                        </dl>
                                    @endif
                                </div>
                            </td>
                            <td class="d-none d-lg-table-cell">
                                @foreach ($workshop?->categories ?? [] as $category)
                                    <span class="badge text-bg-secondary">{{ $category->name }}</span>
                                @endforeach
                            </td>
                            <td class="d-none d-md-table-cell text-nowrap">{{ $artisan->created_at?->format('d/m/Y H:i') }}</td>
                            <td><span class="badge text-bg-warning js-status">Chờ duyệt</span></td>
                            <td class="text-end">
                                <div class="d-inline-flex flex-wrap justify-content-end gap-1">
                                    @if ($workshop)
                                        <button type="button" class="btn btn-outline-secondary btn-sm js-show-profile"
                                                data-proof-url="{{ $workshop->membership_proof_path ? route('admin.approvals.proof', $artisan) : '' }}"
                                                data-lat="{{ $workshop->latitude }}" data-lng="{{ $workshop->longitude }}"
                                                data-address="{{ $workshop->address }}">
                                            Giấy tờ &amp; vị trí
                                        </button>
                                        <button type="button" class="btn btn-success btn-sm js-approve">Duyệt</button>
                                        <button type="button" class="btn btn-outline-danger btn-sm js-reject">Từ chối</button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr class="js-empty-row">
                            <td colspan="5" class="text-center text-muted py-5">Không có đơn nào đang chờ duyệt.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $pending->links('pagination::bootstrap-5') }}</div>

    {{-- Modal: ảnh giấy xác nhận + bản đồ nhỏ (docs/04 mục 8.3 bước 3) --}}
    <div class="modal fade" id="profile-modal" tabindex="-1" aria-labelledby="profile-modal-title" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="profile-modal-title">Hồ sơ hộ</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-lg-6">
                            <h3 class="h6">Giấy xác nhận hội viên</h3>
                            <a class="d-block js-proof-link" href="#" target="_blank" rel="noopener">
                                <img class="img-fluid rounded border approval-proof js-proof-img" src="" alt="Ảnh giấy xác nhận hội viên làng nghề">
                            </a>
                            <p class="text-muted small mb-0 js-proof-empty" hidden>Hộ không có ảnh giấy xác nhận.</p>
                        </div>
                        <div class="col-lg-6">
                            <h3 class="h6">Vị trí xưởng</h3>
                            <div class="approval-map rounded border" id="approval-map"
                                 data-bounds="{{ json_encode($villageBounds) }}"
                                 role="application" aria-label="Bản đồ vị trí xưởng"></div>
                            <p class="small text-muted mt-2 mb-0 js-location-text"></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal: từ chối, bắt buộc lý do (TC03) --}}
    <div class="modal fade" id="reject-modal" tabindex="-1" aria-labelledby="reject-modal-title" aria-hidden="true">
        <div class="modal-dialog">
            <form class="modal-content" id="reject-form" novalidate>
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="reject-modal-title">Từ chối đơn <span class="js-reject-name"></span></h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                </div>
                <div class="modal-body">
                    <label class="form-label" for="reject-reason">Lý do từ chối <span class="text-danger">*</span></label>
                    <textarea class="form-control" id="reject-reason" name="reject_reason" rows="3" maxlength="255" required></textarea>
                    <div class="invalid-feedback js-reject-error"></div>
                    <div class="form-text">Lý do được báo cho hộ khi đăng nhập.</div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-danger">Từ chối đơn</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    @vite('resources/js/admin/approvals.js')
@endpush
