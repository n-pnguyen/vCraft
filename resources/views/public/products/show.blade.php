@extends('layouts.public')

@section('title', $product->name.' | vCraft')
@section('description', $product->description)

@push('styles')
    @vite('resources/css/pages/catalog.css')
    @vite('resources/css/pages/product-detail.css')
@endpush

@section('content')
<article class="product-detail container">
    <nav class="product-detail__breadcrumb" aria-label="Đường dẫn">
        <a href="{{ route('home') }}">Trang chủ</a><span aria-hidden="true">/</span>
        <a href="{{ route('products.index') }}">Sản phẩm</a><span aria-hidden="true">/</span>
        <span aria-current="page">{{ $product->name }}</span>
    </nav>

    <div class="product-detail__layout">
        <section class="product-detail__gallery" aria-label="Ảnh sản phẩm">
            @if ($product->images->isNotEmpty())
                <x-image :image="$product->images->first()" size="medium" class="product-detail__main-image" data-product-main :alt="$product->images->first()->alt ?: $product->name" />
                @if ($product->images->count() > 1)
                    <div class="product-detail__thumbnails" aria-label="Chọn ảnh sản phẩm">
                        @foreach ($product->images as $image)
                            @php
                                $longest = max($image->width, $image->height, 1);
                                $srcset = [];
                                foreach (['thumb' => 400, 'medium' => 800, 'large' => 1600] as $variant => $maxSize) {
                                    $path = $image->{'path_'.$variant};
                                    $width = max(1, (int) round($image->width * min(1, $maxSize / $longest)));
                                    if ($path) $srcset[$width] = Storage::disk('public')->url($path).' '.$width.'w';
                                }
                                $alt = $image->alt ?: $product->name;
                            @endphp
                            <button class="product-detail__thumbnail" type="button" data-product-image
                                data-src="{{ Storage::disk('public')->url($image->path_medium ?: $image->path_thumb) }}"
                                data-srcset="{{ implode(', ', $srcset) }}" data-alt="{{ $alt }}"
                                aria-label="Xem ảnh {{ $loop->iteration }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">
                                <x-image :image="$image" size="thumb" :alt="$alt" />
                            </button>
                        @endforeach
                    </div>
                @endif
            @else
                <div class="product-detail__placeholder" role="img" aria-label="Chưa có ảnh {{ $product->name }}">Ảnh sản phẩm đang được cập nhật</div>
            @endif
        </section>

        <section class="product-detail__information">
            <p class="product-detail__eyebrow">{{ $product->category->name }} · {{ $product->workshop->name }}</p>
            <h1>{{ $product->name }}</h1>
            <p class="product-detail__price">{{ number_format($product->price, 0, ',', '.') }} đ <span>/ {{ $product->unit }}</span></p>
            @if ($product->is_unique)<span class="badge badge--unique">Độc bản</span>@endif
            <p class="product-detail__description">{{ $product->description }}</p>

            <dl class="product-detail__specifications">
                <div><dt>Kích thước</dt><dd>{{ $product->dimensions ?: 'Đang cập nhật' }}</dd></div>
                <div><dt>Men gốm</dt><dd>{{ $product->glaze ?: 'Đang cập nhật' }}</dd></div>
                <div><dt>Lô sản xuất</dt><dd>{{ $product->productionLot->code }}</dd></div>
            </dl>

            <a class="product-detail__workshop" href="{{ route('workshops.show', $product->workshop->slug) }}">
                <x-image :image="$product->workshop->images->first()" size="thumb" :alt="$product->workshop->name" />
                <span><strong>{{ $product->workshop->name }}</strong><small>{{ $product->workshop->address }}</small></span>
                <span aria-hidden="true">→</span>
            </a>

            @if ($lotQr)
                <div class="product-detail__trace">
                    <img src="{{ $lotQr }}" alt="Mã QR truy xuất lô {{ $product->productionLot->code }}" loading="lazy" width="112" height="112">
                    <div><h2>Truy xuất nguồn gốc</h2><p>Quét mã hoặc xem nhật ký hành trình của lô gốm.</p><a href="{{ route('trace.lot', $product->productionLot->qr_token) }}">Xem hành trình lô hàng →</a></div>
                </div>
            @endif

            @if (Route::has('buyer.quotes.create'))
                @auth
                    @if (auth()->user()->role === \App\Models\User::ROLE_BUYER)
                        <a class="btn product-detail__quote" href="{{ route('buyer.quotes.create') }}">Yêu cầu báo giá số lượng lớn</a>
                    @endif
                @else
                    <a class="btn product-detail__quote" href="{{ route('login') }}">Đăng nhập để yêu cầu báo giá</a>
                @endauth
            @endif
        </section>
    </div>

    @if ($relatedProducts->isNotEmpty())
        <section class="product-detail__related">
            <h2>Sản phẩm cùng lô</h2>
            <div class="product-grid">
                @foreach ($relatedProducts as $relatedProduct)
                    <x-product-card :product="$relatedProduct" />
                @endforeach
            </div>
            @if ($relatedProducts->hasPages())
                <nav class="product-detail__pagination" aria-label="Phân trang sản phẩm cùng lô">
                    @if ($relatedProducts->previousPageUrl())<a href="{{ $relatedProducts->previousPageUrl() }}">Trang trước</a>@endif
                    @if ($relatedProducts->nextPageUrl())<a href="{{ $relatedProducts->nextPageUrl() }}">Trang sau</a>@endif
                </nav>
            @endif
        </section>
    @endif
    @if ($recent->isNotEmpty())
        <section class="product-detail__related">
            <h2>Đã xem gần đây</h2>
            <div class="catalog-grid">
                @foreach ($recent as $item)
                    <x-product-card :product="$item" />
                @endforeach
            </div>
        </section>
    @endif
</article>
@endsection

@push('scripts')
    @vite('resources/js/pages/product-detail.js')
@endpush
