@extends('layouts.workspace')

@section('title', 'Lô sản xuất | vCraft')
@push('styles') @vite('resources/css/pages/artisan-lots.css') @endpush

@section('content')
<div class="lots-page">
    <header class="lots-page__header">
        <div><p class="lots-page__eyebrow">A05 · T01</p><h1>Lô sản xuất</h1></div>
        <a class="btn" href="{{ route('artisan.lots.create') }}">Tạo lô sản xuất</a>
    </header>
    @if (session('success'))<p class="lots-alert" role="status">{{ session('success') }}</p>@endif
    @error('lot')<p class="lots-alert lots-alert--error" role="alert">{{ $message }}</p>@enderror

    <div class="lots-grid">
        @forelse ($lots as $lot)
            @php($cover = $lot->images->first())
            <article class="card lot-card">
                @if ($cover)
                    <img class="lot-card__image" src="{{ asset('storage/'.$cover->path_thumb) }}" alt="{{ $cover->alt }}" loading="lazy">
                @else
                    <div class="lot-card__placeholder" aria-label="Lô chưa có ảnh">Chưa có ảnh</div>
                @endif
                <div class="card__body">
                    <div class="lot-card__meta"><span>{{ $lot->code }}</span><span>{{ $lot->is_public ? 'Công khai' : 'Chưa công khai' }}</span></div>
                    <h2 class="card__title">{{ $lot->name }}</h2>
                    <p>{{ $lot->quantity }} sản phẩm · {{ $lot->milestones_count }} mốc</p>
                    <p class="lot-help">{{ $lot->materialBatches->count() }} lô nguyên liệu</p>
                    <div class="lot-actions">
                        <a class="btn btn--outline" href="{{ route('artisan.lots.edit', $lot) }}">Quản lý</a>
                        <form method="POST" action="{{ route('artisan.lots.destroy', $lot) }}" onsubmit="return confirm('Xóa lô, các mốc và toàn bộ ảnh liên quan?')">
                            @csrf @method('DELETE')<button class="btn btn--outline" type="submit">Xóa</button>
                        </form>
                    </div>
                </div>
            </article>
        @empty
            <div class="card card__body lots-empty"><h2>Chưa có lô sản xuất</h2><p>Tạo lô đầu tiên để ghi lại nguyên liệu và các mốc sản xuất.</p></div>
        @endforelse
    </div>
    {{ $lots->links() }}
</div>
@endsection
