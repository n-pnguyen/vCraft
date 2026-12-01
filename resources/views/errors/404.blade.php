@extends('layouts.public')

@section('title', '404 – Không tìm thấy trang | vCraft')

@section('content')
    <section class="error-page" aria-labelledby="error-title">
        <p class="error-page__code">404</p>
        <h1 class="error-page__title" id="error-title">Không tìm thấy trang</h1>
        <p class="error-page__description">Trang bạn tìm kiếm không tồn tại hoặc đã được chuyển đi.</p>
        <a class="error-page__link" href="{{ route('home') }}">Về trang chủ</a>
    </section>
@endsection
