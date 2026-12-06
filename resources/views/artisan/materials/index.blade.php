@extends('layouts.workspace')
@section('title', 'Lô nguyên liệu | vCraft')
@push('styles') @vite('resources/css/pages/artisan-lots.css') @endpush
@section('content')
<div class="lots-page">
    <header class="lots-page__header">
        <div><p class="lots-page__eyebrow">A06</p><h1>Lô nguyên liệu</h1></div>
        <a class="btn" href="{{ route('artisan.materials.create') }}">Thêm lô nguyên liệu</a>
    </header>
    @if (session('success'))<p class="lots-alert" role="status">{{ session('success') }}</p>@endif
    <div class="lots-grid">
        @forelse ($materials as $material)
            @php($cover = $material->images->first())
            <article class="card lot-card">
                @if ($cover)
                    <img class="lot-card__image" src="{{ asset('storage/'.$cover->path_thumb) }}" alt="{{ $cover->alt }}" loading="lazy">
                @else<div class="lot-card__placeholder">Chưa có ảnh</div>@endif
                <div class="card__body">
                    <div class="lot-card__meta"><span>{{ $material->code }}</span><span>{{ $material->received_on->format('d/m/Y') }}</span></div>
                    <h2 class="card__title">{{ \App\Models\MaterialBatch::TYPE_LABELS[$material->material_type] }}</h2>
                    <p>{{ $material->source_location }}</p>
                    <p class="lot-help">Đang dùng cho {{ $material->productionLots->count() }} lô sản xuất</p>
                    <div class="lot-actions">
                        <a class="btn btn--outline" href="{{ route('artisan.materials.edit', $material) }}">Sửa</a>
                        <form method="POST" action="{{ route('artisan.materials.destroy', $material) }}" onsubmit="return confirm('Xóa lô nguyên liệu và ảnh liên quan?')">
                            @csrf @method('DELETE')<button class="btn btn--outline" type="submit">Xóa</button>
                        </form>
                    </div>
                </div>
            </article>
        @empty<div class="card card__body lots-empty"><h2>Chưa có lô nguyên liệu</h2><p>Hãy khai báo nguồn đất, men hoặc vật liệu đầu tiên.</p></div>@endforelse
    </div>
    {{ $materials->links() }}
</div>
@endsection
