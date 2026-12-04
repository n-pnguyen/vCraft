@extends('layouts.workspace')

@section('title', 'Sản phẩm | vCraft')
@push('styles') @vite('resources/css/pages/artisan-products.css') @endpush

@section('content')
<div class="products-page">
    <header class="products-page__header">
        <div><p class="products-page__eyebrow">A02</p><h1>Sản phẩm của xưởng</h1></div>
        <a class="btn" href="{{ route('artisan.products.create') }}">Thêm sản phẩm</a>
    </header>
    @if (session('success'))<p class="products-alert" role="status">{{ session('success') }}</p>@endif

    <div class="products-grid">
        @forelse ($products as $product)
            @php($cover = $product->images->first())
            <article class="card product-card">
                @if ($cover)
                    <img class="product-card__image" src="{{ asset('storage/'.$cover->path_thumb) }}" alt="{{ $cover->alt }}" loading="lazy">
                @else
                    <div class="product-card__placeholder" aria-label="Sản phẩm chưa có ảnh">Chưa có ảnh</div>
                @endif
                <div class="card__body">
                    <div class="product-card__meta"><span>{{ $product->category->name }}</span><span>{{ $product->status === 'published' ? 'Công khai' : 'Đang ẩn' }}</span></div>
                    <h2 class="card__title">{{ $product->name }}</h2>
                    <p>{{ number_format($product->price, 0, ',', '.') }} VNĐ / {{ $product->unit }}</p>
                    <p class="product-help">Lô: {{ $product->productionLot->code }}</p>
                    <div class="product-actions">
                        <a class="btn btn--outline" href="{{ route('artisan.products.edit', $product) }}">Sửa</a>
                        <form method="POST" action="{{ route('artisan.products.destroy', $product) }}" onsubmit="return confirm('Xóa sản phẩm và toàn bộ ảnh?')">
                            @csrf @method('DELETE')<button class="btn btn--outline" type="submit">Xóa</button>
                        </form>
                    </div>
                </div>
            </article>
        @empty
            <div class="card card__body products-empty"><h2>Chưa có sản phẩm</h2><p>Hãy tạo sản phẩm đầu tiên và gắn với một lô có nhật ký.</p></div>
        @endforelse
    </div>
    {{ $products->links() }}
</div>
@endsection
