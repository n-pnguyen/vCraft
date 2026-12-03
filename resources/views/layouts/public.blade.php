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
                    <li><button class="theme-toggle" type="button" data-theme-toggle aria-label="Chuyển sang chế độ tối" title="Chuyển chế độ sáng/tối"><span data-theme-toggle-icon aria-hidden="true">☾</span></button></li>
                    @guest
                        @if (Route::has('login'))<li><a class="site-nav__link" href="{{ route('login') }}">Đăng nhập</a></li>@endif
                    @endguest
                    @auth
                        <li class="account-menu">
                            <details class="account-menu__details">
                                <summary class="account-menu__trigger" aria-label="Mở menu tài khoản">
                                    <span class="account-menu__avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(trim(auth()->user()->name), 0, 1)) }}</span>
                                    <span class="account-menu__name">{{ auth()->user()->name }}</span>
                                    <span aria-hidden="true">⌄</span>
                                </summary>
                                <div class="account-menu__panel">
                                    <p class="account-menu__identity">{{ auth()->user()->name }}<span>{{ auth()->user()->email }}</span></p>
                                    @if (auth()->user()->role === 'buyer' && Route::has('buyer.settings.edit'))
                                        <a class="account-menu__item" href="{{ route('buyer.settings.edit') }}">Cài đặt tài khoản</a>
                                    @elseif (auth()->user()->role === 'artisan' && Route::has('artisan.dashboard'))
                                        <a class="account-menu__item" href="{{ route('artisan.dashboard') }}">Khu nghệ nhân</a>
                                        @if (Route::has('artisan.profile.edit'))<a class="account-menu__item" href="{{ route('artisan.profile.edit') }}">Hồ sơ xưởng</a>@endif
                                    @elseif (auth()->user()->role === 'admin' && Route::has('admin.dashboard'))
                                        <a class="account-menu__item" href="{{ route('admin.dashboard') }}">Khu quản trị</a>
                                    @endif
                                    @if (Route::has('logout'))
                                        <form method="POST" action="{{ route('logout') }}">@csrf<button class="account-menu__item account-menu__logout" type="submit">Đăng xuất</button></form>
                                    @endif
                                </div>
                            </details>
                        </li>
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
