@extends('layouts.workspace')

@section('title', 'Cài đặt tài khoản | vCraft')

@push('styles')
    @vite('resources/css/pages/auth.css')
@endpush

@section('content')
    <div class="account-settings-page">
    <section class="account-settings" id="thong-tin" aria-labelledby="settings-title">
        <p class="auth__eyebrow">TÀI KHOẢN CỦA BẠN</p>
        <h1 class="auth__title" id="settings-title">Cài đặt tài khoản</h1>
        <p class="auth__lead">Xem và quản lý thông tin tài khoản của bạn.</p>
        <h2 class="account-settings__section-label">Thông tin cá nhân</h2>
        <dl class="account-settings__list">
            <div class="account-settings__row"><dt>Họ tên</dt><dd>{{ auth()->user()->name }}</dd></div>
            <div class="account-settings__row"><dt>Email</dt><dd>{{ auth()->user()->email }}</dd></div>
            <div class="account-settings__row"><dt>Số điện thoại</dt><dd>{{ auth()->user()->phone ?: 'Chưa cập nhật' }}</dd></div>
        </dl>
        @if (session('status'))<p class="auth__alert auth__alert--success" role="status">{{ session('status') }}</p>@endif
        <details class="account-settings__editor" @if ($errors->any() && ! $errors->passwordUpdate->any()) open @endif>
            <summary class="account-settings__action">Chỉnh sửa thông tin</summary>
        <form class="auth-form account-settings__form" method="POST" action="{{ route('buyer.settings.update') }}">
            @csrf
            @method('PUT')
            <div class="auth-form__field">
                <label class="auth-form__label" for="name">Họ tên</label>
                <input class="auth-form__input" id="name" name="name" value="{{ old('name', auth()->user()->name) }}" maxlength="100" autocomplete="name" required @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
                @error('name')<p class="auth-form__error" id="name-error">{{ $message }}</p>@enderror
            </div>
            <div class="auth-form__field">
                <label class="auth-form__label" for="email">Email</label>
                <input class="auth-form__input" id="email" name="email" type="email" value="{{ old('email', auth()->user()->email) }}" maxlength="150" autocomplete="email" required @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                @error('email')<p class="auth-form__error" id="email-error">{{ $message }}</p>@enderror
            </div>
            <div class="auth-form__field">
                <label class="auth-form__label" for="phone">Số điện thoại <span class="auth-form__hint">(không bắt buộc)</span></label>
                <input class="auth-form__input" id="phone" name="phone" type="tel" value="{{ old('phone', auth()->user()->phone) }}" autocomplete="tel" @error('phone') aria-invalid="true" aria-describedby="phone-error" @enderror>
                @error('phone')<p class="auth-form__error" id="phone-error">{{ $message }}</p>@enderror
            </div>
            <button class="btn account-settings__submit" type="submit">Lưu thay đổi</button>
        </form>
        </details>
    </section>
    <section class="account-settings" id="bao-mat" aria-labelledby="security-title">
        <p class="auth__eyebrow">BẢO MẬT</p>
        <h2 class="account-settings__heading" id="security-title">Đổi mật khẩu</h2>
        <p class="auth__lead">Nhập mật khẩu hiện tại để tạo mật khẩu mới.</p>
        @if (session('password_status'))<p class="auth__alert auth__alert--success" role="status">{{ session('password_status') }}</p>@endif
        <details class="account-settings__editor" @if ($errors->passwordUpdate->any()) open @endif>
            <summary class="account-settings__action">Đổi mật khẩu</summary>
        <form class="auth-form account-settings__form" method="POST" action="{{ route('buyer.settings.password.update') }}">
            @csrf
            @method('PUT')
            <div class="auth-form__field">
                <label class="auth-form__label" for="current_password">Mật khẩu hiện tại</label>
                <input class="auth-form__input" id="current_password" name="current_password" type="password" autocomplete="current-password" required @if ($errors->passwordUpdate->has('current_password')) aria-invalid="true" aria-describedby="current-password-error" @endif>
                @if ($errors->passwordUpdate->has('current_password'))<p class="auth-form__error" id="current-password-error">{{ $errors->passwordUpdate->first('current_password') }}</p>@endif
            </div>
            <div class="auth-form__field">
                <label class="auth-form__label" for="new_password">Mật khẩu mới <span class="auth-form__hint">(ít nhất 8 ký tự)</span></label>
                <input class="auth-form__input" id="new_password" name="password" type="password" minlength="8" autocomplete="new-password" required @if ($errors->passwordUpdate->has('password')) aria-invalid="true" aria-describedby="new-password-error" @endif>
                @if ($errors->passwordUpdate->has('password'))<p class="auth-form__error" id="new-password-error">{{ $errors->passwordUpdate->first('password') }}</p>@endif
            </div>
            <div class="auth-form__field">
                <label class="auth-form__label" for="password_confirmation">Xác nhận mật khẩu mới</label>
                <input class="auth-form__input" id="password_confirmation" name="password_confirmation" type="password" minlength="8" autocomplete="new-password" required>
            </div>
            <label class="auth-form__check"><input type="checkbox" data-password-visibility> Hiện mật khẩu</label>
            <button class="btn account-settings__submit" type="submit">Đổi mật khẩu</button>
        </form>
        </details>
    </section>
    <section class="account-settings" id="giao-dien" aria-labelledby="appearance-title">
        <p class="auth__eyebrow">GIAO DIỆN</p>
        <h2 class="account-settings__heading" id="appearance-title">Chế độ hiển thị</h2>
        <p class="auth__lead">Chọn màu giao diện phù hợp với bạn.</p>
        <div class="auth-form__field">
            <label class="auth-form__label" for="theme-choice">Chế độ</label>
            <select class="auth-form__input" id="theme-choice" data-theme-choice>
                <option value="system">Theo hệ thống</option>
                <option value="light">Sáng</option>
                <option value="dark">Tối</option>
            </select>
            <p class="auth-form__hint">Lựa chọn được lưu trên trình duyệt này.</p>
            <p class="auth-form__hint" data-theme-message role="status" hidden></p>
        </div>
    </section>
    </div>
@endsection

@push('scripts')
    @vite('resources/js/pages/account-settings.js')
@endpush
