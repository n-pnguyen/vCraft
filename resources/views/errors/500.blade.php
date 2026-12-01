@extends('layouts.public')

@section('title', '500 – Đã xảy ra lỗi | vCraft')

@section('content')
    <section class="error-page" aria-labelledby="error-title">
        <p class="error-page__code">500</p>
        <h1 class="error-page__title" id="error-title">Đã xảy ra lỗi</h1>
        <p class="error-page__description">Hệ thống đang gặp sự cố. Vui lòng thử lại sau.</p>
        <a class="error-page__link" href="{{ route('home') }}">Về trang chủ</a>
    </section>
@endsection
