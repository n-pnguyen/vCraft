@extends('layouts.public')
@section('title', 'Thông tin tài khoản | vCraft')
@push('styles')
    @vite(['resources/css/pages/auth.css', 'resources/css/pages/account.css'])
@endpush
@push('scripts')
    @vite(['resources/js/pages/auth.js', 'resources/js/pages/account.js'])
@endpush
@section('content')
@php
    $user = auth()->user();
    $role = match ($user->role) {
        'admin' => 'Quản trị viên', 'artisan' => 'Nghệ nhân', 'buyer' => 'Người mua', default => 'Thành viên'
    };
    $canChangePassword = Route::has('account.password.update');
    $tabs = [
        'ho-so' => ['Hồ sơ', 'họ tên email vai trò số điện thoại', 'M5 21v-2a7 5 0 0 1 14 0v2 M16 7a4 4 0 1 1-8 0 4 4 0 1 1 8 0'],
        'bao-mat' => ['Bảo mật và đăng nhập', 'đổi mật khẩu', 'M5 10h14v11H5z M8 10V7a4 4 0 0 1 8 0v3 M12 14v3'],
        'giao-dien' => ['Giao diện', 'sáng tối hệ thống cỡ chữ', 'M21 12a9 9 0 1 1-18 0 9 9 0 1 1 18 0 M12 3v18'],
        'cai-dat-chung' => ['Cài đặt chung', 'hiệu ứng chuột chuyển động', 'M3 7h4m4 0h10M3 17h10m4 0h4M7 5h4v4H7zM13 15h4v4h-4z']
    ];
    if (!$canChangePassword) unset($tabs['bao-mat']);
@endphp
<div class="settings container" data-default="{{ $canChangePassword && $errors->hasAny(['password','current_password','password_confirmation']) ? 'bao-mat' : 'ho-so' }}">
    <aside class="settings__sidebar">
        <h1>Cài đặt</h1>
        <input class="settings__search" type="search" placeholder="Tìm trong cài đặt" aria-label="Tìm trong cài đặt">
        <nav aria-label="Cài đặt tài khoản">
            @foreach($tabs as $id => [$label, $keywords, $icon])
                <a href="#{{ $id }}" data-keywords="{{ $keywords }}">
                    <svg aria-hidden="true" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" stroke-linecap="round"><path d="{{ $icon }}"/></svg>
                    {{ $label }}
                </a>
            @endforeach
            <p hidden role="status">Không tìm thấy mục phù hợp.</p>
        </nav>
        <form method="POST" action="{{ route('logout') }}">@csrf
            <button class="settings__logout">Đăng xuất</button>
        </form>
    </aside>
    <div class="settings__body">
        @if (session('status'))<p class="settings__notice" role="status">{{ session('status') }}</p>@endif
        <section id="ho-so">
            <h2>Thông tin tài khoản</h2>
            <div class="settings__identity">
                <span aria-hidden="true">{{ mb_strtoupper(mb_substr(trim($user->name), 0, 1)) }}</span>
                <div><strong>{{ $user->name }}</strong><br>{{ $role }}</div>
            </div>
            <div class="settings__row"><strong>Email đăng nhập</strong><span>{{ $user->email }}</span></div>
            <form class="auth-form" method="POST" action="{{ route('account.update') }}">@csrf @method('PUT')
                <div class="auth-form__field"><label class="auth-form__label" for="account-name">Họ tên</label><input class="auth-form__input" id="account-name" name="name" autocomplete="name" value="{{ old('name', $user->name) }}" maxlength="100" required @error('name') aria-invalid="true" aria-describedby="account-name-error" @enderror>@error('name')<p class="auth-form__error" id="account-name-error">{{ $message }}</p>@enderror</div>
                <div class="auth-form__field"><label class="auth-form__label" for="account-phone">Số điện thoại</label><input class="auth-form__input" id="account-phone" name="phone" autocomplete="tel" type="tel" value="{{ old('phone', $user->phone) }}" @error('phone') aria-invalid="true" aria-describedby="account-phone-error" @enderror>@error('phone')<p class="auth-form__error" id="account-phone-error">{{ $message }}</p>@enderror</div>
                <button class="auth-form__submit" type="submit">Lưu thay đổi</button>
            </form>
        </section>
        @if ($canChangePassword)
        <section id="bao-mat">
            <h2>Đổi mật khẩu</h2>
            <p>Dùng ít nhất 8 ký tự cho mật khẩu mới.</p>
            <form class="auth-form" method="POST" action="{{ route('account.password.update') }}">
                @csrf
                @method('PUT')
                <div class="auth-form__field">
                    <label class="auth-form__label" for="current-password">Mật khẩu hiện tại</label>
                    <input class="auth-form__input" id="current-password" name="current_password" type="password" autocomplete="current-password" required @error('current_password') aria-invalid="true" aria-describedby="current-password-error" @enderror>
                    @error('current_password')<p class="auth-form__error" id="current-password-error">{{ $message }}</p>@enderror
                </div>
                <div class="auth-form__field">
                    <label class="auth-form__label" for="new-password">Mật khẩu mới</label>
                    <input class="auth-form__input" id="new-password" name="password" type="password" autocomplete="new-password" minlength="8" required @error('password') aria-invalid="true" aria-describedby="new-password-error" @enderror>
                    @error('password')<p class="auth-form__error" id="new-password-error">{{ $message }}</p>@enderror
                </div>
                <div class="auth-form__field">
                    <label class="auth-form__label" for="new-password-confirmation">Nhập lại mật khẩu mới</label>
                    <input class="auth-form__input" id="new-password-confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" required>
                </div>
                <button class="auth-form__submit" type="submit">Đổi mật khẩu</button>
            </form>
        </section>
        @endif
        <section id="giao-dien">
            <h2>Giao diện</h2>
            <p>Các lựa chọn áp dụng cho trang công khai và tài khoản trên trình duyệt này.</p>
            <fieldset class="settings__themes">
                <legend>Chế độ màu</legend>
                @foreach(['light' => 'Sáng', 'dark' => 'Tối', 'system' => 'Hệ thống'] as $mode => $name)
                    <label><span class="settings__swatch settings__swatch--{{ $mode }}"></span>
                        <input type="radio" name="theme" value="{{ $mode }}"> {{ $name }}
                    </label>
                @endforeach
            </fieldset>
            <label class="settings__row">Cỡ chữ
                <select name="size"><option value="small">Nhỏ</option><option value="normal">Mặc định</option><option value="large">Lớn</option></select>
            </label>
        </section>
        <section id="cai-dat-chung">
            <h2>Cài đặt chung</h2>
            <p>vCraft ưu tiên tùy chọn giảm chuyển động trên thiết bị của bạn.</p>
            <label class="settings__row">Hiệu ứng chuyển động <input type="checkbox" name="motion" role="switch"></label>
            <label class="settings__row">Ánh sáng theo chuột <input type="checkbox" name="glow" role="switch"></label>
            <button type="button" class="settings__reset">Khôi phục giao diện mặc định</button>
        </section>
        <p role="status" class="settings__feedback"></p>
    </div>
</div>
@endsection
