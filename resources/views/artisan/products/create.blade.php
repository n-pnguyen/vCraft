@extends('layouts.workspace')
@section('title', 'Thêm sản phẩm | vCraft')
@push('styles') @vite('resources/css/pages/artisan-products.css') @endpush
@section('content')
<div class="products-page products-page--form"><header><p class="products-page__eyebrow">A02</p><h1>Thêm sản phẩm</h1><p class="product-help">Lưu thông tin trước, sau đó tải nhiều ảnh ở trang chỉnh sửa.</p></header>
    <form class="card card__body product-form" method="POST" action="{{ route('artisan.products.store') }}">@include('artisan.products._form')</form>
</div>
@endsection
