{{-- Quản lý người dùng (C01, S1-2): lọc, khóa/mở khóa bằng Bootstrap Modal + jQuery AJAX --}}
@extends('layouts.admin')

@section('title', 'Người dùng | Quản trị vCraft')

@php
    $statusBadges = [
        'pending' => 'text-bg-warning',
        'active' => 'text-bg-success',
        'locked' => 'text-bg-danger',
        'rejected' => 'text-bg-secondary',
    ];
@endphp

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <h1 class="h3 mb-0">Người dùng</h1>
        <a class="btn btn-primary" href="{{ route('admin.users.create') }}">+ Cấp tài khoản hộ</a>
    </div>

    @error('user')
        <div class="alert alert-warning">{{ $message }}</div>
    @enderror

    {{-- Mật khẩu tạm chỉ có trong phiên flash nên chỉ hiện 1 lần (docs/04 mục 8.3 bước 5) --}}
    @if (session('temp_account'))
        <div class="alert alert-info" role="alert">
            <h2 class="h6 alert-heading">Thông tin đăng nhập tạm – chỉ hiện một lần</h2>
            <p class="mb-1">Email: <strong>{{ session('temp_account.email') }}</strong></p>
            <p class="mb-2">Mật khẩu tạm: <code class="fs-6 user-temp-password">{{ session('temp_account.password') }}</code></p>
            <p class="small mb-0">Hãy chép lại và gửi cho hộ. Tải lại trang thì thông tin này sẽ mất.</p>
        </div>
    @endif

    {{-- Bộ lọc bằng query string (GET) --}}
    <form class="row g-2 align-items-end mb-3" method="GET" action="{{ route('admin.users.index') }}">
        <div class="col-12 col-md-4">
            <label class="form-label small mb-1" for="filter-q">Tên hoặc email</label>
            <input class="form-control" type="search" id="filter-q" name="q" value="{{ $filters['q'] }}">
        </div>
        <div class="col-6 col-md-3">
            <label class="form-label small mb-1" for="filter-role">Vai trò</label>
            <select class="form-select" id="filter-role" name="vai-tro">
                <option value="">Tất cả</option>
                @foreach ($roleLabels as $value => $label)
                    <option value="{{ $value }}" @selected($filters['role'] === $value)>{{ $label }}</option>
                @endforeach
            </select>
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
        <div class="col-12 col-md-2 d-grid">
            <button class="btn btn-outline-secondary" type="submit">Lọc</button>
        </div>
    </form>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="users-table">
                <thead class="table-light">
                    <tr>
                        <th scope="col">Người dùng</th>
                        <th scope="col">Vai trò</th>
                        <th scope="col" class="d-none d-md-table-cell">Ngày tạo</th>
                        <th scope="col">Trạng thái</th>
                        <th scope="col" class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr data-email="{{ $user->email }}"
                            data-lock-url="{{ route('admin.users.lock', $user) }}"
                            data-unlock-url="{{ route('admin.users.unlock', $user) }}">
                            <td>
                                <div class="fw-semibold">{{ $user->name }}</div>
                                <div class="small text-muted">{{ $user->email }}</div>
                                @if ($user->workshop)
                                    <div class="small">Hộ: {{ $user->workshop->name }}</div>
                                @endif
                            </td>
                            <td>{{ $roleLabels[$user->role] ?? $user->role }}</td>
                            <td class="d-none d-md-table-cell text-nowrap">{{ $user->created_at?->format('d/m/Y') }}</td>
                            <td>
                                <span class="badge {{ $statusBadges[$user->status] ?? 'text-bg-light' }} js-status">
                                    {{ $statusLabels[$user->status] ?? $user->status }}
                                </span>
                            </td>
                            <td class="text-end">
                                @if ($user->is(auth()->user()))
                                    <span class="small text-muted">Tài khoản của bạn</span>
                                @elseif ($user->status === 'active')
                                    <button type="button" class="btn btn-outline-danger btn-sm js-toggle-lock" data-action="lock">Khóa</button>
                                @elseif ($user->status === 'locked')
                                    <button type="button" class="btn btn-outline-success btn-sm js-toggle-lock" data-action="unlock">Mở khóa</button>
                                @elseif ($user->status === 'pending')
                                    <a class="btn btn-link btn-sm" href="{{ route('admin.approvals.index') }}">Tới trang duyệt</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-5">Không có người dùng phù hợp.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $users->links('pagination::bootstrap-5') }}</div>

    {{-- Modal xác nhận khóa/mở khóa (GT 5.3.4) --}}
    <div class="modal fade" id="lock-modal" tabindex="-1" aria-labelledby="lock-modal-title" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="lock-modal-title">Khóa tài khoản</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-2 js-lock-question"></p>
                    <p class="small text-muted mb-0 js-lock-note"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="button" class="btn btn-danger js-lock-confirm">Khóa</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    @vite('resources/js/admin/users.js')
@endpush
