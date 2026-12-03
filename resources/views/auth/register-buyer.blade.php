@extends('layouts.public')

@section('title', 'Đăng ký người mua | vCraft')
@section('description', 'Tạo tài khoản người mua để gửi yêu cầu báo giá tới các hộ gốm Bát Tràng.')

@push('styles')
    @vite('resources/css/pages/auth.css')
@endpush

@section('content')
    <section class="auth container">
        <div class="auth__card">
            <p class="auth__eyebrow">BẮT ĐẦU HÀNH TRÌNH</p>
            <h1 class="auth__title">Đăng ký người mua</h1>
            <p class="auth__lead">Tạo tài khoản để kết nối với những hộ làm gốm Bát Tràng.</p>

            <form class="auth-form" method="POST" action="{{ route('register.buyer.store') }}">
                @csrf

                <div class="auth-form__field">
                    <label class="auth-form__label" for="name">Họ tên</label>
                    <input class="auth-form__input" id="name" name="name" type="text" value="{{ old('name') }}"
                           maxlength="100" autocomplete="name" required>
                    @error('name')<p class="auth-form__error">{{ $message }}</p>@enderror
                </div>

                <div class="auth-form__field">
                    <label class="auth-form__label" for="email">Email</label>
                    <input class="auth-form__input" id="email" name="email" type="email" value="{{ old('email') }}"
                           maxlength="150" autocomplete="email" required>
                    @error('email')<p class="auth-form__error">{{ $message }}</p>@enderror
                </div>

                <div class="auth-form__field">
                    <label class="auth-form__label" for="phone">Số điện thoại <span class="auth-form__hint">(không bắt buộc)</span></label>
                    <input class="auth-form__input" id="phone" name="phone" type="tel" value="{{ old('phone') }}"
                           pattern="(0|\+84)[0-9]{9,10}" placeholder="0912345678" autocomplete="tel">
                    @error('phone')<p class="auth-form__error">{{ $message }}</p>@enderror
                </div>

                <div class="auth-form__field">
                    <label class="auth-form__label" for="password">Mật khẩu <span class="auth-form__hint">(ít nhất 8 ký tự)</span></label>
                    <input class="auth-form__input" id="password" name="password" type="password" minlength="8"
                           autocomplete="new-password" required>
                    @error('password')<p class="auth-form__error">{{ $message }}</p>@enderror
                </div>

                <div class="auth-form__field">
                    <label class="auth-form__label" for="password_confirmation">Nhập lại mật khẩu</label>
                    <input class="auth-form__input" id="password_confirmation" name="password_confirmation" type="password"
                           autocomplete="new-password" required>
                </div>

                <button class="btn auth-form__submit" type="submit">Đăng ký</button>
            </form>

            <p class="auth__links">Đã có tài khoản? <a href="{{ route('login') }}">Đăng nhập</a></p>
        </div>
    </section>
@endsection
