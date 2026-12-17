@extends('layouts.public')

@section('title', 'Đăng nhập | vCraft')
@section('description', 'Đăng nhập vCraft để gửi yêu cầu báo giá hoặc quản lý xưởng gốm.')

@push('styles')
    @vite('resources/css/pages/auth.css')
@endpush

@section('content')
    <x-auth-shell>
            <h1 class="auth__title">Chào mừng trở lại</h1>
            <p class="auth__lead">Đăng nhập để tiếp tục cùng vCraft.</p>

            @if (session('status'))
                <p class="auth__alert auth__alert--success" role="status">{{ session('status') }}</p>
            @endif

            {{-- GT 8.2.2: xác thực bằng form --}}
            <form class="auth-form" method="POST" action="{{ route('login.store') }}">
                @csrf

                <div class="auth-form__field">
                    <label class="auth-form__label" for="email">Email</label>
                    <input class="auth-form__input @error('email') auth-form__input--invalid @enderror" id="email" name="email" type="email"
                           value="{{ old('email') }}" autocomplete="email" required
                           @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                    @error('email')<p class="auth-form__error" id="email-error">{{ $message }}</p>@enderror
                </div>

                <div class="auth-form__field">
                    <label class="auth-form__label" for="password">Mật khẩu</label>
                    <input class="auth-form__input @error('password') auth-form__input--invalid @enderror" id="password" name="password" type="password"
                           autocomplete="current-password" required>
                    @error('password')<p class="auth-form__error">{{ $message }}</p>@enderror
                </div>

                <label class="auth-form__check">
                    <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                    Ghi nhớ đăng nhập
                </label>

                <button class="btn auth-form__submit" type="submit">Đăng nhập</button>
            </form>

            <div class="auth__guest">
                <span>hoặc</span>
                <a href="{{ route('home') }}">Tiếp tục với tư cách khách <span aria-hidden="true">→</span></a>
                <small>Khám phá làng gốm mà không cần tài khoản.</small>
            </div>

            <p class="auth__links">
                Bạn là hộ sản xuất? <a href="{{ route('register.artisan') }}">Gửi đơn đăng ký hộ</a>
            </p>
    </x-auth-shell>
@endsection
