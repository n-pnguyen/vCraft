<div class="catalog-grid" data-product-items>
    @foreach ($products as $product)<x-product-card :product="$product" />@endforeach
</div>
@if ($products->hasMorePages())
    <div class="catalog-more" data-product-more><a href="{{ $products->nextPageUrl() }}" data-load-more>Xem thêm sản phẩm</a></div>
@endif
