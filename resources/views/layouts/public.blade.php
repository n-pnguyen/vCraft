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
    @vite('resources/css/pages/public-ui.css')
</head>
<body class="site site--public">
    <div class="glaze" aria-hidden="true">
        <canvas class="glaze__base"></canvas>
        <canvas class="glaze__wash"></canvas>
    </div>
    <div class="page-transition" aria-hidden="true"><svg class="page-transition__lotus page-transition__lotus--one" viewBox="0 0 240 170" focusable="false"><path d="M120 155C73 154 38 135 30 101c29 3 53 13 69 30-13-35-7-65 21-96 28 31 34 61 21 96 16-17 40-27 69-30-8 34-43 53-90 54Z"/><path d="M120 155c-22-29-23-63 0-120 23 57 22 91 0 120Z"/><path d="M30 101c30 2 59 19 90 54M210 101c-30 2-59 19-90 54"/></svg><svg class="page-transition__lotus page-transition__lotus--two" viewBox="0 0 240 170" focusable="false"><path d="M120 155C73 154 38 135 30 101c29 3 53 13 69 30-13-35-7-65 21-96 28 31 34 61 21 96 16-17 40-27 69-30-8 34-43 53-90 54Z"/><path d="M120 155c-22-29-23-63 0-120 23 57 22 91 0 120Z"/><path d="M30 101c30 2 59 19 90 54M210 101c-30 2-59 19-90 54"/></svg><span>vCraft</span></div>
    <header class="site-header">
        <div class="container site-header__inner">
            <a class="site-header__brand" href="{{ route('home') }}">vCraft</a>
            @unless(request()->routeIs('login', 'register.buyer', 'register.artisan'))
            <button class="site-header__toggle" type="button" data-menu-toggle aria-controls="public-menu" aria-expanded="false" hidden>Menu</button>
            <nav class="site-nav" id="public-menu" data-menu aria-label="Điều hướng chính">
                <ul class="site-nav__list">
                    <li><a class="site-nav__link{{ request()->routeIs('home') ? ' is-active' : '' }}" href="{{ route('home') }}">Trang chủ</a></li>
                    @if (Route::has('map'))<li><a class="site-nav__link{{ request()->routeIs('map') ? ' is-active' : '' }}" href="{{ route('map') }}">Bản đồ</a></li>@endif
                    @if (Route::has('workshops.index'))<li><a class="site-nav__link{{ request()->routeIs('workshops.*') ? ' is-active' : '' }}" href="{{ route('workshops.index') }}">Hộ sản xuất</a></li>@endif
                    @if (Route::has('products.index'))<li><a class="site-nav__link{{ request()->routeIs('products.*', 'categories.*') ? ' is-active' : '' }}" href="{{ route('products.index') }}">Sản phẩm</a></li>@endif
                    @if (Route::has('news.index'))<li><a class="site-nav__link{{ request()->routeIs('news.*') ? ' is-active' : '' }}" href="{{ route('news.index') }}">Tin tức</a></li>@endif
                    @if (Route::has('explore'))<li><a class="site-nav__link{{ request()->routeIs('explore') ? ' is-active' : '' }}" href="{{ route('explore') }}">Game</a></li>@endif
                </ul>
            </nav>
            <div class="site-header__account">
                    @guest
                        @if (Route::has('login'))<a class="site-nav__link site-nav__link--login" href="{{ route('login') }}">Đăng nhập / Đăng ký</a>@endif
                    @endguest
                    @auth
                        <div class="account-menu" data-account-menu>
                            <button class="account-menu__trigger" type="button" data-account-toggle aria-label="Menu tài khoản" aria-expanded="false" aria-controls="account-menu-panel"><span class="account-menu__avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(trim(auth()->user()->name), 0, 1)) }}</span></button>
                            <div class="account-menu__panel" id="account-menu-panel" data-account-panel hidden>
                                <div class="account-menu__identity"><span class="account-menu__avatar account-menu__avatar--large" aria-hidden="true">{{ mb_strtoupper(mb_substr(trim(auth()->user()->name), 0, 1)) }}</span><p>{{ auth()->user()->name }}<span>{{ match (auth()->user()->role) { 'admin' => 'Quản trị viên', 'artisan' => 'Nghệ nhân', 'buyer' => 'Người mua', default => 'Thành viên' } }}</span></p></div>
                                @if (auth()->user()->role === \App\Models\User::ROLE_ADMIN && Route::has('admin.dashboard'))<a class="account-menu__item" href="{{ route('admin.dashboard') }}">Quản trị</a>
                                @elseif (auth()->user()->role === \App\Models\User::ROLE_ARTISAN && Route::has('artisan.dashboard'))<a class="account-menu__item" href="{{ route('artisan.dashboard') }}">Xưởng của tôi</a>
                                @elseif (auth()->user()->role === \App\Models\User::ROLE_BUYER && Route::has('buyer.quotes.index'))<a class="account-menu__item" href="{{ route('buyer.quotes.index') }}">Yêu cầu báo giá của tôi</a>@endif
                                <a class="account-menu__item" href="{{ route('account.edit') }}">Cài đặt tài khoản</a>
                                <form method="POST" action="{{ route('logout') }}">@csrf<button class="account-menu__item" type="submit">Đăng xuất</button></form>
                            </div>
                        </div>
                    @endauth
            </div>
            @endunless
        </div>
    </header>
    <main class="site__main page-reveal" id="main-content">
        @yield('content')
    </main>
    <footer class="site-footer">
        <div class="container site-footer__inner">
            <div><p class="site-footer__brand">vCraft</p><p class="site-footer__text">Triển lãm số làng gốm Bát Tràng</p></div>
            <p class="site-footer__text">&copy; {{ date('Y') }} vCraft</p>
        </div>
    </footer>
    @stack('scripts')
    @unless(request()->routeIs('explore', 'login', 'register.buyer', 'register.artisan'))
        @include('partials.mascot', ['full' => false])
    @endunless
    @vite('resources/js/mascot/main.jsx')
</body>
</html>
