@extends('layouts.workspace')

@section('title', 'Bài kể chuyện | vCraft')
@push('styles') @vite('resources/css/pages/artisan-posts.css') @endpush

@section('content')
<div class="posts-page">
    <header class="posts-page__header">
        <div><p class="posts-page__eyebrow">A04</p><h1>Bài kể chuyện</h1></div>
        <a class="btn" href="{{ route('artisan.posts.create') }}">Viết bài mới</a>
    </header>
    @if (session('success'))<p class="posts-alert" role="status">{{ session('success') }}</p>@endif

    <div class="posts-grid">
        @forelse ($posts as $post)
            <article class="card post-card">
                <x-image :image="$post->images->first()" size="thumb" :alt="$post->title" />
                <div class="card__body">
                    <p class="post-card__status">{{ $post->published_at ? 'Đã công khai' : 'Bản nháp' }}</p>
                    <h2 class="card__title">{{ $post->title }}</h2>
                    @if ($post->excerpt)<p>{{ $post->excerpt }}</p>@endif
                    <div class="post-actions">
                        <a class="btn btn--outline" href="{{ route('artisan.posts.edit', $post) }}">Sửa</a>
                        @if ($post->published_at)<a class="btn btn--outline" href="{{ route('posts.show', $post) }}">Xem</a>@endif
                        <form method="POST" action="{{ route('artisan.posts.destroy', $post) }}" onsubmit="return confirm('Xóa bài viết và toàn bộ ảnh?')">
                            @csrf @method('DELETE')
                            <button class="btn btn--outline" type="submit">Xóa</button>
                        </form>
                    </div>
                </div>
            </article>
        @empty
            <div class="card card__body posts-empty"><h2>Chưa có bài viết</h2><p>Hãy kể câu chuyện đầu tiên về xưởng hoặc sản phẩm của bạn.</p></div>
        @endforelse
    </div>
    {{ $posts->links() }}
</div>
@endsection
