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
</div></section>
@endsection
