@extends('layouts.workspace')
@section('title', 'Sửa '.$product->name.' | vCraft')
@push('styles') @vite('resources/css/pages/artisan-products.css') @endpush
@push('scripts') @vite('resources/js/pages/artisan-products.js') @endpush
@section('content')
<div class="products-page products-page--form">
    <header><p class="products-page__eyebrow">A02</p><h1>Sửa sản phẩm</h1></header>
    @if (session('success'))<p class="products-alert" role="status">{{ session('success') }}</p>@endif
    <form class="card card__body product-form" method="POST" action="{{ route('artisan.products.update', $product) }}">@include('artisan.products._form')</form>

    <section class="card card__body product-images">
        <h2>Ảnh sản phẩm</h2>
        <form method="POST" action="{{ route('ajax.images.store') }}" enctype="multipart/form-data" data-image-upload>
            @csrf
            <input type="hidden" name="owner_type" value="product"><input type="hidden" name="owner_id" value="{{ $product->id }}">
            <label class="product-field">Chọn ảnh JPEG, PNG hoặc WebP
                <input type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple data-image-input>
            </label>
            <div class="upload-preview" data-image-preview></div>
            <progress class="product-progress" max="100" value="0" data-image-progress></progress>
            <p class="product-field__error" data-image-errors aria-live="polite"></p>
            <button class="btn" type="submit">Tải ảnh lên</button>
        </form>
        <div class="product-images__grid" data-image-gallery>
            @forelse ($product->images as $image)
                <figure><img src="{{ asset('storage/'.$image->path_thumb) }}" alt="{{ $image->alt }}" loading="lazy"><figcaption>{{ $image->alt }}</figcaption></figure>
            @empty
                <p class="product-help">Sản phẩm chưa có ảnh.</p>
            @endforelse
        </div>
    </section>
</div>
@endsection
