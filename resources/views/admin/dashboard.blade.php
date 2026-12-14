{{-- Dashboard quản trị (C06, S3-3): số liệu từ StatsRepository (PDO – GT 7.3), cảnh báo đăng nhập sai (GT 8.2.3) --}}
@extends('layouts.admin')

@section('title', 'Tổng quan | Quản trị vCraft')

@php
    $workshopLabels = \App\Http\Controllers\Admin\UserController::STATUS_LABELS;
    $quoteLabels = [
        'draft' => 'Nháp',
        'sent' => 'Đã gửi',
        'bidding' => 'Đang chào giá',
        'accepted' => 'Đã chốt',
        'in_production' => 'Đang sản xuất',
        'delivered' => 'Đã giao',
        'cancelled' => 'Đã hủy',
    ];
@endphp

@section('content')
    <h1 class="h3 mb-3">Xin chào, {{ auth()->user()->name }}</h1>

    {{-- Cảnh báo quản trị viên: đăng nhập sai bất thường trong 24h (GT 8.2.3) --}}
    @if ($loginAlert)
        <div class="alert alert-danger d-flex flex-wrap align-items-center justify-content-between gap-2" role="alert" id="login-alert">
            <div>
                <strong>Cảnh báo bảo mật:</strong>
                {{ $failedLogins }} lần đăng nhập sai trong 24 giờ qua (ngưỡng {{ $alertThreshold }}).
                Có thể đang bị dò mật khẩu.
            </div>
            <a class="btn btn-sm btn-light" href="{{ route('admin.logs.index', ['hanh-dong' => 'login_failed']) }}">Xem nhật ký</a>
        </div>
    @endif

    {{-- 4 thẻ số liệu: lưới row / col-md-3 (GT 5.3.3) --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted small mb-1">Hộ đang hoạt động</p>
                    <p class="display-6 mb-0" data-stat="workshops-active">{{ $workshops['active'] }}</p>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted small mb-1">Hộ chờ duyệt</p>
                    <p class="display-6 mb-0" data-stat="workshops-pending">{{ $workshops['pending'] }}</p>
                    @if ($workshops['pending'] > 0)
                        <a class="small" href="{{ route('admin.approvals.index') }}">Duyệt ngay</a>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted small mb-1">Yêu cầu đang nhận chào giá</p>
                    <p class="display-6 mb-0" data-stat="quotes-open">{{ $quotes['sent'] + $quotes['bidding'] }}</p>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card shadow-sm h-100 {{ $loginAlert ? 'border-danger text-bg-danger' : '' }}">
                <div class="card-body">
                    <p class="small mb-1 {{ $loginAlert ? '' : 'text-muted' }}">Đăng nhập sai (24h)</p>
                    <p class="display-6 mb-0" data-stat="failed-logins">{{ $failedLogins }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12 col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white fw-semibold">Hộ theo trạng thái tài khoản</div>
                <table class="table table-sm mb-0">
                    <tbody>
                        @foreach ($workshops as $status => $total)
                            <tr>
                                <td>{{ $workshopLabels[$status] ?? $status }}</td>
                                <td class="text-end">{{ $total }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="fw-semibold">
                            <td>Tổng</td>
                            <td class="text-end">{{ array_sum($workshops) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white fw-semibold">Yêu cầu báo giá theo trạng thái</div>
                <table class="table table-sm mb-0">
                    <tbody>
                        @foreach ($quotes as $status => $total)
                            <tr>
                                <td>{{ $quoteLabels[$status] ?? $status }}</td>
                                <td class="text-end">{{ $total }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="fw-semibold">
                            <td>Tổng</td>
                            <td class="text-end">{{ array_sum($quotes) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white fw-semibold">Sản phẩm theo danh mục</div>
                <table class="table table-sm mb-0">
                    <tbody>
                        @foreach ($products as $row)
                            <tr>
                                <td>{{ $row['name'] }}</td>
                                <td class="text-end">{{ $row['total'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="fw-semibold">
                            <td>Tổng</td>
                            <td class="text-end">{{ array_sum(array_column($products, 'total')) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
@endsection
