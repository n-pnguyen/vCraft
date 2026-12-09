@extends('layouts.public')
@section('title', $lot->name.' | Hành trình gốm vCraft')
@section('description', 'Khám phá hành trình lô '.$lot->code.' của '.$lot->workshop->name.'.')
@push('styles')
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $lot->name }} | vCraft">
    <meta property="og:description" content="{{ $lot->story ?: 'Khám phá hành trình của lô gốm '.$lot->code }}">
    <meta property="og:url" content="{{ route('trace.lot', $lot->qr_token) }}">
    @if ($lot->images->first()?->path_large)<meta property="og:image" content="{{ url(Storage::disk('public')->url($lot->images->first()->path_large)) }}">@endif
    @vite('resources/css/pages/trace.css')
@endpush
@push('scripts') @vite('resources/js/pages/trace.js') @endpush
@section('content')
<article class="container trace" data-share-url="{{ route('trace.lot', $lot->qr_token) }}" data-share-title="{{ $lot->name }}">
    <header class="trace__hero">
        @if ($lot->images->isNotEmpty())<x-image :image="$lot->images->first()" size="large" class="trace__cover" :alt="'Ảnh lô '.$lot->name" />@else<div class="trace__cover trace__placeholder">Ảnh lô đang được cập nhật</div>@endif
        <div><p class="trace__eyebrow">HÀNH TRÌNH CỦA GỐM</p><h1>{{ $lot->name }}</h1><p class="trace__code">Mã lô: {{ $lot->code }}</p><p>Được tạo nên tại <a href="{{ route('workshops.show', $lot->workshop->slug) }}">{{ $lot->workshop->name }}</a></p><p class="trace__story">{{ $lot->story }}</p><button class="trace__share" type="button" data-share>Chia sẻ hành trình</button><p class="trace__share-status" aria-live="polite" data-share-status></p></div>
    </header>
    <section class="trace__section" aria-labelledby="timeline-title"><p class="trace__eyebrow">TỪ ĐẤT ĐẾN TÁC PHẨM</p><h2 id="timeline-title">Dấu mốc của lô gốm</h2>
        @forelse ($lot->milestones as $milestone)
            @if ($loop->first)<ol class="trace-timeline">@endif
            <li class="trace-timeline__item" data-reveal><time datetime="{{ $milestone->happened_on->format('Y-m-d') }}">{{ $milestone->happened_on->format('d/m/Y') }}</time><h3>{{ $milestone->title ?: (\App\Models\LotMilestone::STAGE_LABELS[$milestone->stage] ?? 'Công đoạn') }}</h3><p>{{ $milestone->description }}</p>@if ($milestone->images->isNotEmpty())<div class="trace-gallery" aria-label="Ảnh công đoạn">@foreach ($milestone->images as $image)<x-image :image="$image" size="medium" class="trace-gallery__image" :alt="$image->alt ?: 'Ảnh công đoạn '.$milestone->title" />@endforeach</div>@endif</li>
            @if ($loop->last)</ol>@endif
        @empty <p>Chưa có mốc hành trình được cập nhật.</p> @endforelse
    </section>
    <section class="trace__section" aria-labelledby="materials-title"><p class="trace__eyebrow">CHẤT LIỆU LÀM NÊN GỐM</p><h2 id="materials-title">Nguyên liệu</h2><div class="trace-grid">@forelse ($lot->materialBatches as $material)<article class="trace-card"><h3>{{ \App\Models\MaterialBatch::TYPE_LABELS[$material->material_type] ?? 'Nguyên liệu' }}</h3><p>{{ $material->source_location }}</p><p>Mã: {{ $material->code }}</p>@if (Route::has('trace.material'))<a href="{{ route('trace.material', $material->qr_token) }}">Xem nguồn gốc →</a>@endif</article>@empty<p>Thông tin nguyên liệu đang được cập nhật.</p>@endforelse</div></section>
    <section class="trace__section" aria-labelledby="products-title"><p class="trace__eyebrow">TỪ LÔ GỐM NÀY</p><h2 id="products-title">Sản phẩm cùng lô</h2><div class="trace-grid">@forelse ($products as $product)<article class="trace-card">@if ($product->images->isNotEmpty())<x-image :image="$product->images->first()" size="thumb" class="trace-card__image" :alt="'Ảnh '.$product->name" />@endif<h3>{{ $product->name }}</h3><p>{{ number_format($product->price, 0, ',', '.') }} đ / {{ $product->unit }}</p>@if (Route::has('products.show'))<a href="{{ route('products.show', $product->slug) }}">Xem sản phẩm →</a>@endif</article>@empty<p>Chưa có sản phẩm công khai trong lô này.</p>@endforelse</div>@if ($products->hasPages())<nav class="trace-pagination" aria-label="Phân trang sản phẩm">@if (!$products->onFirstPage())<a href="{{ $products->previousPageUrl() }}">← Trang trước</a>@endif <span>Trang {{ $products->currentPage() }} / {{ $products->lastPage() }}</span> @if ($products->hasMorePages())<a href="{{ $products->nextPageUrl() }}">Trang sau →</a>@endif</nav>@endif</section>
</article>
@endsection
