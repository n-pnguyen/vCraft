@extends('layouts.public')

@section('title', '403 – Không có quyền truy cập | vCraft')

@section('content')
    <section class="error-page" aria-labelledby="error-title">
        <p class="error-page__code">403</p>
        <h1 class="error-page__title" id="error-title">Không có quyền truy cập</h1>
        <p class="error-page__description">Bạn không có quyền xem trang này.</p>
        <a class="error-page__link" href="{{ route('home') }}">Về trang chủ</a>
    </section>
@endsection
