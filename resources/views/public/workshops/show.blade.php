@extends('layouts.public')

@section('title', $workshop->name.' | vCraft')
@section('description', $workshop->short_intro)

@push('styles')
    @vite('resources/css/pages/workshops.css')
@endpush

@section('content')
    <article class="container workshop-showroom">
        <a class="workshop-showroom__back" href="{{ route('workshops.index') }}">← Tất cả hộ sản xuất</a>
        <div class="workshop-showroom__hero">
            <x-image :image="$workshop->images->first()" size="large" sizes="(max-width: 900px) 100vw, 50vw" :alt="'Ảnh xưởng '.$workshop->name" />
            <div class="workshop-showroom__heading">
                <span class="workshop-card__status {{ $workshop->is_open_for_visit ? 'workshop-card__status--open' : '' }}">{{ $workshop->is_open_for_visit ? 'Đang mở cửa' : 'Đang đóng cửa' }}</span>
                <h1>{{ $workshop->name }}</h1>
                <p>{{ $workshop->short_intro }}</p>
            </div>
        </div>
        <div class="workshop-showroom__content">
            <section aria-labelledby="story-title"><h2 id="story-title">Câu chuyện xưởng</h2><p class="workshop-showroom__story">{{ $workshop->family_history }}</p></section>
            <section aria-labelledby="visit-title"><h2 id="visit-title">Ghé thăm xưởng</h2><dl><dt>Địa chỉ</dt><dd>{{ $workshop->address }}</dd><dt>Giờ mở cửa</dt><dd>{{ $workshop->opening_hours ?: 'Chưa cập nhật' }}</dd>@if ($workshop->experience_info)<dt>Trải nghiệm</dt><dd>{{ $workshop->experience_info }}</dd>@endif</dl></section>
        </div>

        @if ($workshop->posts->isNotEmpty())
            <section class="workshop-showroom__posts" aria-labelledby="posts-title">
                <h2 id="posts-title">Chuyện nghề từ xưởng</h2>
                <div class="workshop-showroom__post-grid">
                    @foreach ($workshop->posts as $post)
                        <article class="card workshop-post-card">
                            <x-image :image="$post->images->first()" size="thumb" :alt="$post->title" />
                            <div class="card__body">
                                <h3 class="card__title"><a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a></h3>
                                @if ($post->excerpt)<p>{{ $post->excerpt }}</p>@endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif
    </article>
@endsection
