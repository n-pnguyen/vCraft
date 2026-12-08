@extends('layouts.workspace')
@section('title', 'Quản lý '.$lot->name.' | vCraft')
@push('styles') @vite('resources/css/pages/artisan-lots.css') @endpush
@push('scripts') @vite('resources/js/pages/artisan-lots.js') @endpush
@section('content')
<div class="lots-page lots-page--form">
    <header class="lots-page__header">
        <div><p class="lots-page__eyebrow">{{ $lot->code }} · A05 · T01</p><h1>{{ $lot->name }}</h1></div>
        <span class="lot-status">{{ $lot->is_public ? 'Đang công khai' : 'Chưa công khai' }}</span>
    </header>
    @if (session('success'))<p class="lots-alert" role="status">{{ session('success') }}</p>@endif
    @error('is_public')<p class="lots-alert lots-alert--error" role="alert">{{ $message }}</p>@enderror

    <form class="card card__body lot-form" method="POST" action="{{ route('artisan.lots.update', $lot) }}">@include('artisan.lots._form')</form>

    <section class="card card__body lot-section lot-qr">
        <div>
            <h2>Mã QR truy xuất</h2>
            <p class="lot-help">T02 · QR dùng URL ngắn <code>/qr/{{ $lot->qr_token }}</code>.</p>
            <div class="lot-actions">
                <a class="btn" href="{{ route('artisan.lots.print', $lot) }}"
                   data-qr-print data-print-window="inqr">In 12 nhãn QR</a>
            </div>
            <p class="lot-help" data-qr-print-status aria-live="polite"></p>
        </div>
        <img class="lot-qr__image" src="{{ $qrDataUri }}" alt="Mã QR truy xuất lô {{ $lot->code }}">
    </section>

    <section class="card card__body lot-section">
        <div class="lots-page__header"><div><h2>Ảnh đại diện lô</h2><p class="lot-help">Ảnh được xử lý qua ImageService.</p></div></div>
        <form method="POST" action="{{ route('ajax.images.store') }}" enctype="multipart/form-data" data-image-upload>
            @csrf
            <input type="hidden" name="owner_type" value="production_lot"><input type="hidden" name="owner_id" value="{{ $lot->id }}">
            <label class="lot-field">Chọn ảnh JPEG, PNG hoặc WebP
                <input type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple data-image-input>
            </label>
            <div class="upload-preview" data-image-preview></div>
            <progress class="lot-progress" max="100" value="0" data-image-progress></progress>
            <p class="lot-field__error" data-image-errors aria-live="polite"></p>
            <button class="btn" type="submit">Tải ảnh lên</button>
        </form>
        <div class="lot-images" data-image-gallery>
            @forelse ($lot->images as $image)
                <figure><img src="{{ asset('storage/'.$image->path_thumb) }}" alt="{{ $image->alt }}" loading="lazy"><figcaption>{{ $image->alt }}</figcaption></figure>
            @empty<p class="lot-help">Lô chưa có ảnh.</p>@endforelse
        </div>
    </section>

    <section class="card card__body lot-section">
        <h2>Thêm mốc thời gian</h2>
        <form class="milestone-form" action="{{ route('ajax.milestones.store', $lot) }}" data-milestone-form data-method="POST">
            @csrf
            @include('artisan.lots._milestone-fields', ['milestone' => null])
            <p class="lot-field__error" data-milestone-errors aria-live="polite"></p>
            <button class="btn" type="submit">Thêm mốc</button>
        </form>
    </section>

    <section class="lot-section">
        <h2>Nhật ký sản xuất</h2>
        <div class="milestone-list">
            @forelse ($lot->milestones as $milestone)
                <article class="card card__body milestone-card">
                    <form class="milestone-form" action="{{ route('ajax.milestones.update', $milestone) }}" data-milestone-form data-method="PUT">
                        @csrf
                        @include('artisan.lots._milestone-fields', ['milestone' => $milestone])
                        <p class="lot-field__error" data-milestone-errors aria-live="polite"></p>
                        <div class="lot-actions">
                            <button class="btn btn--outline" type="submit">Lưu mốc</button>
                            <button class="btn btn--outline" type="button" data-milestone-delete data-url="{{ route('ajax.milestones.destroy', $milestone) }}">Xóa mốc</button>
                        </div>
                    </form>
                    <form method="POST" action="{{ route('ajax.images.store') }}" enctype="multipart/form-data" data-image-upload>
                        @csrf
                        <input type="hidden" name="owner_type" value="lot_milestone"><input type="hidden" name="owner_id" value="{{ $milestone->id }}">
                        <label class="lot-field">Ảnh chứng minh mốc
                            <input type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple data-image-input>
                        </label>
                        <div class="upload-preview" data-image-preview></div>
                        <progress class="lot-progress" max="100" value="0" data-image-progress></progress>
                        <p class="lot-field__error" data-image-errors aria-live="polite"></p>
                        <button class="btn btn--outline" type="submit">Tải ảnh mốc</button>
                        <div class="lot-images" data-image-gallery>
                            @foreach ($milestone->images as $image)<img src="{{ asset('storage/'.$image->path_thumb) }}" alt="{{ $image->alt }}" loading="lazy">@endforeach
                        </div>
                    </form>
                </article>
            @empty
                <div class="card card__body"><p>Chưa có mốc thời gian.</p></div>
            @endforelse
        </div>
    </section>

    @unless ($lot->is_public)
        <form method="POST" action="{{ route('artisan.lots.publish', $lot) }}">
            @csrf @method('PATCH')
            <button class="btn" type="submit">Công khai lô</button>
        </form>
    @endunless
</div>
@endsection
