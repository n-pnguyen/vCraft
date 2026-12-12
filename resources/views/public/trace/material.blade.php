@extends('layouts.public')
@section('title', 'Nguồn gốc nguyên liệu '.$material->code.' | vCraft')
@section('description', 'Nguồn gốc nguyên liệu '.$material->code.' của '.$material->workshop->name.'.')
@push('styles') @vite('resources/css/pages/trace.css') @endpush
@section('content')
<article class="container trace"><header class="trace__hero">
    @if ($material->images->isNotEmpty())<x-image :image="$material->images->first()" size="large" class="trace__cover" :alt="'Ảnh nguyên liệu '.$material->code" />@else<div class="trace__cover trace__placeholder">Ảnh nguyên liệu đang được cập nhật</div>@endif
    <div><p class="trace__eyebrow">NGUỒN GỐC NGUYÊN LIỆU</p><h1>{{ \App\Models\MaterialBatch::TYPE_LABELS[$material->material_type] ?? 'Nguyên liệu' }}</h1><p class="trace__code">Mã: {{ $material->code }}</p><p>Được sử dụng tại <a href="{{ route('workshops.show', $material->workshop->slug) }}">{{ $material->workshop->name }}</a></p><p class="trace__story">{{ $material->description }}</p></div>
</header><section class="trace__section"><h2>Thông tin nguyên liệu</h2><dl><dt>Nguồn gốc</dt><dd>{{ $material->source_location }}</dd>@if ($material->supplier)<dt>Nhà cung cấp</dt><dd>{{ $material->supplier }}</dd>@endif<dt>Ngày nhận</dt><dd>{{ $material->received_on->format('d/m/Y') }}</dd>@if ($material->quantity_note)<dt>Số lượng</dt><dd>{{ $material->quantity_note }}</dd>@endif</dl></section>
<section class="trace__section"><h2>Lô gốm sử dụng nguyên liệu</h2><div class="trace-grid">@forelse ($lots as $lot)<article class="trace-card"><h3>{{ $lot->name }}</h3><p>{{ $lot->code }}</p><a href="{{ route('trace.lot', $lot->qr_token) }}">Xem hành trình →</a></article>@empty<p>Chưa có lô công khai sử dụng nguyên liệu này.</p>@endforelse</div>@if ($lots->hasPages())<nav class="trace-pagination" aria-label="Phân trang lô">@if (!$lots->onFirstPage())<a href="{{ $lots->previousPageUrl() }}">← Trang trước</a>@endif <span>Trang {{ $lots->currentPage() }} / {{ $lots->lastPage() }}</span> @if ($lots->hasMorePages())<a href="{{ $lots->nextPageUrl() }}">Trang sau →</a>@endif</nav>@endif</section></article>
@endsection
