<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Khu làm việc | vCraft')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&family=Playfair+Display:wght@500;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/css/pages/workspace.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="workspace">
    <header class="workspace__header">
        <a class="workspace__brand" href="{{ route('home') }}">vCraft</a>
        <div class="workspace__account">
            @auth
                <span>{{ auth()->user()->name }}</span>
                @if (Route::has('logout'))
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="workspace__logout" type="submit">Đăng xuất</button>
                    </form>
                @endif
            @endauth
            <a href="{{ route('home') }}">Trang chủ</a>
        </div>
    </header>
    <div class="workspace__shell">
        <aside class="workspace__sidebar">
            <nav aria-label="Điều hướng khu làm việc">
                @auth
                    @if (auth()->user()->role === 'artisan')
                        <p class="workspace__label">Khu nghệ nhân</p>
                        <ul class="workspace__nav">
                            @if (Route::has('artisan.dashboard'))<li><a href="{{ route('artisan.dashboard') }}">Tổng quan</a></li>@endif
                            @if (Route::has('artisan.profile.edit'))<li><a href="{{ route('artisan.profile.edit') }}">Hồ sơ xưởng</a></li>@endif
                            @if (Route::has('artisan.certificates.index'))<li><a href="{{ route('artisan.certificates.index') }}">Chứng nhận</a></li>@endif
                            @if (Route::has('artisan.products.index'))<li><a href="{{ route('artisan.products.index') }}">Sản phẩm</a></li>@endif
                            @if (Route::has('artisan.lots.index'))<li><a href="{{ route('artisan.lots.index') }}">Lô sản xuất</a></li>@endif
                            @if (Route::has('artisan.materials.index'))<li><a href="{{ route('artisan.materials.index') }}">Nguyên liệu</a></li>@endif
                            @if (Route::has('artisan.posts.index'))<li><a href="{{ route('artisan.posts.index') }}">Bài viết</a></li>@endif
                            @if (Route::has('artisan.quotes.index'))<li><a href="{{ route('artisan.quotes.index') }}">Báo giá</a></li>@endif
                        </ul>
                    @elseif (auth()->user()->role === 'buyer')
                        <p class="workspace__label">Khu người mua</p>
                        <ul class="workspace__nav">
                            @if (Route::has('buyer.settings.edit'))<li><a href="{{ route('buyer.settings.edit') }}#thong-tin">Tài khoản</a></li><li><a href="{{ route('buyer.settings.edit') }}#bao-mat">Bảo mật và đăng nhập</a></li><li><a href="{{ route('buyer.settings.edit') }}#giao-dien">Giao diện</a></li>@endif
                            @if (Route::has('buyer.quotes.index'))<li><a href="{{ route('buyer.quotes.index') }}">Yêu cầu của tôi</a></li>@endif
                            @if (Route::has('buyer.quotes.create'))<li><a href="{{ route('buyer.quotes.create') }}">Tạo yêu cầu</a></li>@endif
                        </ul>
                    @endif
                @endauth
            </nav>
        </aside>
        <main class="workspace__main" id="main-content">
            @yield('content')
        </main>
    </div>
    @stack('scripts')
</body>
</html>
