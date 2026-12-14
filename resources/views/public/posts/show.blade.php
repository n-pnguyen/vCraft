@extends('layouts.public')

@section('title', $post->title.' | vCraft')
@section('description', $post->excerpt ?: $post->title)
@push('styles') @vite('resources/css/pages/posts.css') @endpush

@section('content')
<article class="container story-post">
    <a class="story-post__back" href="{{ route('workshops.show', $post->workshop) }}">← {{ $post->workshop->name }}</a>
    <header class="story-post__header">
        <p class="story-post__eyebrow">Câu chuyện từ xưởng</p>
        <h1>{{ $post->title }}</h1>
        @if ($post->excerpt)<p class="story-post__excerpt">{{ $post->excerpt }}</p>@endif
        <time datetime="{{ $post->published_at->toAtomString() }}">{{ $post->published_at->format('d/m/Y') }}</time>
    </header>

    @if ($post->images->first())
        <x-image :image="$post->images->first()" size="large" :alt="$post->title" />
    @endif
    <div class="story-post__body">{{ $post->body }}</div>

    @if ($post->images->count() > 1)
        <div class="story-post__gallery">
            @foreach ($post->images->skip(1) as $image)
                <x-image :image="$image" size="medium" />
            @endforeach
        </div>
    @endif
</article>
@endsection
