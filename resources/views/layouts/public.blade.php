<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('description', 'Khám phá làng gốm Bát Tràng và những câu chuyện làm nghề cùng vCraft.')">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'vCraft – Làng gốm Bát Tràng')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&family=Playfair+Display:wght@500;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="site">
    <header class="site-header">
        <div class="container site-header__inner">
            <a class="site-header__brand" href="{{ route('home') }}">vCraft</a>
            <button class="site-header__toggle" type="button" data-menu-toggle aria-controls="public-menu" aria-expanded="false" hidden>Menu</button>
            <nav class="site-nav" id="public-menu" data-menu aria-label="Điều hướng chính">
                <ul class="site-nav__list">
                    <li><a class="site-nav__link" href="{{ route('home') }}">Trang chủ</a></li>
                    @if (Route::has('map'))<li><a class="site-nav__link" href="{{ route('map') }}">Bản đồ</a></li>@endif
                    @if (Route::has('search'))<li><a class="site-nav__link" href="{{ route('search') }}">Tìm kiếm</a></li>@endif
                    @if (Route::has('workshops.index'))<li><a class="site-nav__link" href="{{ route('workshops.index') }}">Hộ sản xuất</a></li>@endif
                    @if (Route::has('products.index'))<li><a class="site-nav__link" href="{{ route('products.index') }}">Sản phẩm</a></li>@endif
                    @if (Route::has('news.index'))<li><a class="site-nav__link" href="{{ route('news.index') }}">Tin tức</a></li>@endif
                    @if (Route::has('explore'))<li><a class="site-nav__link" href="{{ route('explore') }}">Khám phá cùng linh thú</a></li>@endif
                    @guest
                        @if (Route::has('login'))<li><a class="site-nav__link" href="{{ route('login') }}">Đăng nhập</a></li>@endif
                        @if (Route::has('register.buyer'))<li><a class="site-nav__link" href="{{ route('register.buyer') }}">Đăng ký</a></li>@endif
                    @endguest
                    @auth
                        @if (auth()->user()->role === \App\Models\User::ROLE_ADMIN && Route::has('admin.dashboard'))
                            <li><a class="site-nav__link" href="{{ route('admin.dashboard') }}">Quản trị</a></li>
                        @elseif (auth()->user()->role === \App\Models\User::ROLE_ARTISAN && Route::has('artisan.dashboard'))
                            <li><a class="site-nav__link" href="{{ route('artisan.dashboard') }}">Xưởng của tôi</a></li>
                        @elseif (auth()->user()->role === \App\Models\User::ROLE_BUYER && Route::has('buyer.quotes.index'))
                            <li><a class="site-nav__link" href="{{ route('buyer.quotes.index') }}">Yêu cầu báo giá</a></li>
                        @endif
                        <li><span class="site-nav__link site-nav__name">{{ auth()->user()->name }}</span></li>
                        @if (Route::has('logout'))
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="site-nav__link site-nav__logout" type="submit">Đăng xuất</button>
                                </form>
                            </li>
                        @endif
                    @endauth
                </ul>
            </nav>
        </div>
    </header>
    <main class="site__main" id="main-content">
        @yield('content')
    </main>
    <footer class="site-footer">
        <div class="container site-footer__inner">
            <div><p class="site-footer__brand">vCraft</p><p class="site-footer__text">Triển lãm số làng gốm Bát Tràng</p></div>
            <p class="site-footer__text">&copy; {{ date('Y') }} vCraft</p>
        </div>
    </footer>
    @stack('scripts')
</body>
</html>
