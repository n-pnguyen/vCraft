@extends('layouts.public')

@section('title', '419 – Phiên làm việc đã hết hạn | vCraft')

@section('content')
    <section class="error-page" aria-labelledby="error-title">
        <p class="error-page__code">419</p>
        <h1 class="error-page__title" id="error-title">Phiên làm việc đã hết hạn</h1>
        <p class="error-page__description">Vui lòng tải lại trang và thử lại.</p>
        <a class="error-page__link" href="{{ route('home') }}">Về trang chủ</a>
    </section>
@endsection
