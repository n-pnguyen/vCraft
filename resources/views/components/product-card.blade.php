@props(['product'])
<article class="product-card">
    @if ($product->images->first()?->path_medium)
        <img class="product-card__image" src="{{ Storage::disk('public')->url($product->images->first()->path_medium) }}" alt="{{ $product->images->first()->alt ?: $product->name }}" loading="lazy">
    @else
        <div class="product-card__placeholder" role="img" aria-label="Chưa có ảnh {{ $product->name }}">Ảnh sản phẩm đang cập nhật</div>
    @endif
    <div class="product-card__body"><p class="product-card__workshop">{{ $product->workshop->name }}</p><h2>{{ $product->name }}</h2><p class="product-card__price">{{ number_format($product->price, 0, ',', '.') }} đ <span>/ {{ $product->unit }}</span></p>
        @if ($product->is_unique)<span class="product-card__badge">Độc bản</span>@endif
        @if (Route::has('products.show'))<a href="{{ route('products.show', $product->slug) }}">Xem sản phẩm →</a>@endif
    </div>
</article>
