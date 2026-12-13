@extends('layouts.workspace')

@section('title', 'Sửa '.$post->title.' | vCraft')
@push('styles') @vite('resources/css/pages/artisan-posts.css') @endpush
@push('scripts') @vite('resources/js/pages/artisan-posts.js') @endpush

@section('content')
<div class="posts-page posts-page--form">
    <header><p class="posts-page__eyebrow">A04</p><h1>Sửa bài kể chuyện</h1></header>
    @if (session('success'))<p class="posts-alert" role="status">{{ session('success') }}</p>@endif
    <form class="card card__body post-form" method="POST" action="{{ route('artisan.posts.update', $post) }}">
        @include('artisan.posts._form')
    </form>

    <section class="card card__body post-images">
        <h2>Ảnh bài viết</h2>
        <form method="POST" action="{{ route('ajax.images.store') }}" enctype="multipart/form-data" data-image-upload>
            @csrf
            <input type="hidden" name="owner_type" value="post">
            <input type="hidden" name="owner_id" value="{{ $post->id }}">
            <label class="post-field">Chọn ảnh JPEG, PNG hoặc WebP
                <input type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple data-image-input>
            </label>
            <div class="upload-preview" data-image-preview></div>
            <progress class="post-progress" max="100" value="0" data-image-progress></progress>
            <p class="post-field__error" data-image-errors aria-live="polite"></p>
            <button class="btn" type="submit">Tải ảnh lên</button>
        </form>
        <div class="post-images__grid" data-image-gallery>
            @forelse ($post->images as $image)
                <figure><x-image :image="$image" size="thumb" /></figure>
            @empty
                <p class="post-help">Bài viết chưa có ảnh.</p>
            @endforelse
        </div>
    </section>
</div>
@endsection
