<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Quản trị | vCraft')</title>
    {{-- Bootstrap 5 + jQuery chỉ nạp ở khu Admin (GT 5.3.1) --}}
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
    @stack('styles')
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-md navbar-dark bg-dark sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('admin.dashboard') }}">vCraft · Quản trị</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#admin-sidebar"
                    aria-controls="admin-sidebar" aria-expanded="false" aria-label="Mở menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="d-flex align-items-center gap-3 ms-auto text-white-50">
                <span class="d-none d-sm-inline">{{ auth()->user()->name }}</span>
                <a class="link-light" href="{{ route('home') }}">Trang chủ</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-outline-light btn-sm" type="submit">Đăng xuất</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <aside class="col-md-3 col-lg-2 bg-white border-end p-0 collapse d-md-block admin-sidebar" id="admin-sidebar">
                <nav class="nav flex-column py-3" aria-label="Menu quản trị">
                    <a class="nav-link @if (request()->routeIs('admin.dashboard')) active fw-semibold @endif"
                       href="{{ route('admin.dashboard') }}">Tổng quan</a>
                    {{-- C06: nhật ký hoạt động --}}
                    <a class="nav-link @if (request()->routeIs('admin.logs.*')) active fw-semibold @endif"
                       href="{{ route('admin.logs.index') }}">Nhật ký</a>
                    <a class="nav-link @if (request()->routeIs('admin.approvals.*')) active fw-semibold @endif"
                       href="{{ route('admin.approvals.index') }}">Duyệt hộ</a>
                    <a class="nav-link @if (request()->routeIs('admin.users.*')) active fw-semibold @endif"
                       href="{{ route('admin.users.index') }}">Người dùng</a>
                    <a class="nav-link @if (request()->routeIs('admin.news.*')) active fw-semibold @endif"
                       href="{{ route('admin.news.index') }}">Tin tức</a>
                    <a class="nav-link @if (request()->routeIs('admin.quotes.*')) active fw-semibold @endif"
                       href="{{ route('admin.quotes.index') }}">Báo giá</a>
                    {{-- D27: menu Kiểm duyệt sản phẩm, lô (C04) --}}
                    <a class="nav-link @if (request()->routeIs('admin.moderation.*')) active fw-semibold @endif"
                       href="{{ route('admin.moderation.index') }}">Kiểm duyệt</a>
                </nav>
            </aside>

            <main class="col-md-9 col-lg-10 py-4 px-md-4">
                @if (session('status'))
                    <div class="alert alert-success">{{ session('status') }}</div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    {{-- Toast dựng bằng JS (bootstrap.Toast, GT 5.3.5) --}}
    <div class="toast-container position-fixed bottom-0 end-0 p-3" id="admin-toasts" aria-live="polite"></div>

    @stack('scripts')
</body>
</html>
