{{-- Nhật ký hoạt động (C06, S3-3, GT 8.2.3): lọc theo hành động, khoảng ngày; phân trang --}}
@extends('layouts.admin')

@section('title', 'Nhật ký hoạt động | Quản trị vCraft')

@php
    // Màu nhãn: cảnh báo bảo mật đỏ/vàng, thao tác quản trị xanh, còn lại xám
    $actionBadges = [
        'login_failed' => 'text-bg-warning',
        'forbidden_access' => 'text-bg-danger',
        'user_locked' => 'text-bg-danger',
        'artisan_rejected' => 'text-bg-secondary',
        'artisan_approved' => 'text-bg-success',
        'bid_accepted' => 'text-bg-success',
        'content_hidden' => 'text-bg-dark',
    ];
    // subject_type lưu tên lớp model (getMorphClass) → nhãn tiếng Việt
    $subjectLabels = [
        'User' => 'Người dùng',
        'Workshop' => 'Hộ',
        'Bid' => 'Chào giá',
        'QuoteRequest' => 'Yêu cầu báo giá',
        'Product' => 'Sản phẩm',
        'ProductionLot' => 'Lô sản xuất',
    ];
@endphp

@section('content')
    <h1 class="h3 mb-3">Nhật ký hoạt động</h1>

    @if ($errors->any())
        <div class="alert alert-warning">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Bộ lọc bằng query string (GET) --}}
    <form class="row g-2 align-items-end mb-3" method="GET" action="{{ route('admin.logs.index') }}">
        <div class="col-12 col-md-4">
            <label class="form-label small mb-1" for="filter-action">Hành động</label>
            <select class="form-select" id="filter-action" name="hanh-dong">
                <option value="">Tất cả</option>
                @foreach ($actionLabels as $value => $label)
                    <option value="{{ $value }}" @selected($filters['action'] === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-md-3">
            <label class="form-label small mb-1" for="filter-from">Từ ngày</label>
            <input class="form-control" type="date" id="filter-from" name="tu-ngay" value="{{ $filters['from'] }}">
        </div>
        <div class="col-6 col-md-3">
            <label class="form-label small mb-1" for="filter-to">Đến ngày</label>
            <input class="form-control" type="date" id="filter-to" name="den-ngay" value="{{ $filters['to'] }}">
        </div>
        <div class="col-12 col-md-2 d-grid">
            <button class="btn btn-outline-secondary" type="submit">Lọc</button>
        </div>
    </form>

    <p class="text-muted small mb-2">Tìm thấy {{ $logs->total() }} dòng.</p>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-sm table-hover align-middle mb-0" id="logs-table">
                <thead class="table-light">
                    <tr>
                        <th scope="col">Thời gian</th>
                        <th scope="col">Người thực hiện</th>
                        <th scope="col">Hành động</th>
                        <th scope="col">Đối tượng</th>
                        <th scope="col" class="d-none d-lg-table-cell">IP</th>
                        <th scope="col" class="d-none d-md-table-cell">Chi tiết</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logs as $log)
                        @php
                            $meta = $log->meta ?? [];
                            $bySystem = ($meta['by'] ?? null) === 'system';
                        @endphp
                        <tr>
                            <td class="text-nowrap small">{{ $log->created_at?->format('d/m/Y H:i:s') }}</td>
                            <td>
                                {{-- D24: việc hệ thống chịu trách nhiệm hiện "Hệ thống", vẫn ghi người gửi request --}}
                                @if ($bySystem)
                                    <span class="fw-semibold">Hệ thống</span>
                                    @if ($log->user)
                                        <div class="small text-muted">theo yêu cầu của {{ $log->user->name }}</div>
                                    @endif
                                @elseif ($log->user)
                                    {{ $log->user->name }}
                                    <div class="small text-muted">{{ $log->user->email }}</div>
                                @else
                                    <span class="text-muted">Khách</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $actionBadges[$log->action] ?? 'text-bg-light border' }}">
                                    {{ $actionLabels[$log->action] ?? $log->action }}
                                </span>
                            </td>
                            <td class="small">
                                @if ($log->subject_type)
                                    @php $type = class_basename($log->subject_type); @endphp
                                    {{ $subjectLabels[$type] ?? $type }} #{{ $log->subject_id }}
                                @else
                                    <span class="text-muted">–</span>
                                @endif
                            </td>
                            <td class="d-none d-lg-table-cell small text-nowrap">{{ $log->ip }}</td>
                            <td class="d-none d-md-table-cell small">
                                @foreach ($meta as $key => $value)
                                    @continue($key === 'by')
                                    <div>
                                        <span class="text-muted">{{ $key }}:</span>
                                        {{ is_string($value) || is_int($value) || is_float($value) ? $value : json_encode($value, JSON_UNESCAPED_UNICODE) }}
                                    </div>
                                @endforeach
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Không có dòng nhật ký nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $logs->links('pagination::bootstrap-5') }}</div>
@endsection
