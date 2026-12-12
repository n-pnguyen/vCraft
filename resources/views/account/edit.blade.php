@extends('layouts.public')
@section('title', 'Thông tin tài khoản | vCraft')
@push('styles') @vite('resources/css/pages/auth.css') @endpush
@section('content')
<section class="auth container"><div class="auth__card"><h1 class="auth__title">Thông tin tài khoản</h1><p>Email: {{ auth()->user()->email }}</p>
    @if (session('status'))<p role="status">{{ session('status') }}</p>@endif
    <form class="auth-form" method="POST" action="{{ route('account.update') }}">@csrf @method('PUT')
        <div class="auth-form__field"><label class="auth-form__label" for="account-name">Họ tên</label><input class="auth-form__input" id="account-name" name="name" value="{{ old('name', auth()->user()->name) }}" maxlength="100" required @error('name') aria-invalid="true" aria-describedby="account-name-error" @enderror>@error('name')<p class="auth-form__error" id="account-name-error">{{ $message }}</p>@enderror</div>
        <div class="auth-form__field"><label class="auth-form__label" for="account-phone">Số điện thoại</label><input class="auth-form__input" id="account-phone" name="phone" type="tel" value="{{ old('phone', auth()->user()->phone) }}" @error('phone') aria-invalid="true" aria-describedby="account-phone-error" @enderror>@error('phone')<p class="auth-form__error" id="account-phone-error">{{ $message }}</p>@enderror</div>
        <button class="auth-form__submit" type="submit">Lưu thay đổi</button>
    </form>
    <hr>
    <h2>Đổi mật khẩu</h2>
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
</div></section>
@endsection
