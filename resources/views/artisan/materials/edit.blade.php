@extends('layouts.workspace')
@section('title', 'Sửa '.$material->code.' | vCraft')
@push('styles') @vite('resources/css/pages/artisan-lots.css') @endpush
@push('scripts') @vite('resources/js/pages/artisan-lots.js') @endpush
@section('content')
<div class="lots-page lots-page--form">
    <header><p class="lots-page__eyebrow">{{ $material->code }} · A06</p><h1>Sửa lô nguyên liệu</h1></header>
    @if (session('success'))<p class="lots-alert" role="status">{{ session('success') }}</p>@endif
    <form class="card card__body lot-form" method="POST" action="{{ route('artisan.materials.update', $material) }}">@include('artisan.materials._form')</form>
    <section class="card card__body lot-section">
        <h2>Ảnh nguồn nguyên liệu</h2>
        <form method="POST" action="{{ route('ajax.images.store') }}" enctype="multipart/form-data" data-image-upload>
            @csrf
            <input type="hidden" name="owner_type" value="material_batch"><input type="hidden" name="owner_id" value="{{ $material->id }}">
            <label class="lot-field">Chọn ảnh JPEG, PNG hoặc WebP
                <input type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple data-image-input>
            </label>
            <div class="upload-preview" data-image-preview></div>
            <progress class="lot-progress" max="100" value="0" data-image-progress></progress>
            <p class="lot-field__error" data-image-errors aria-live="polite"></p>
            <button class="btn" type="submit">Tải ảnh lên</button>
        </form>
        <div class="lot-images" data-image-gallery>
            @forelse ($material->images as $image)<img src="{{ asset('storage/'.$image->path_thumb) }}" alt="{{ $image->alt }}" loading="lazy">@empty<p class="lot-help">Lô nguyên liệu chưa có ảnh.</p>@endforelse
        </div>
    </section>
</div>
@endsection
