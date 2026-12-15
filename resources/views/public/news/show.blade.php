@extends('layouts.public')
@section('title', $item->title.' | vCraft')
@push('styles')
    @vite('resources/css/pages/news.css')
@endpush
@section('content')
<article class="container news news--article">
    <a href="{{ route('news.index') }}">← Tin tức</a>
    <p>{{ \App\Services\PublicNewsService::LABELS[$item->category] }} · {{ $item->published_at->format('d/m/Y') }}</p>
    <h1>{{ $item->title }}</h1>
    <p><strong>{{ $item->summary }}</strong></p>
    @if ($item->images->first())
        <x-image :image="$item->images->first()" size="medium" sizes="(max-width:800px) 100vw,800px" :alt="$item->title" />
    @endif
    <div class="news__body">{{ $item->body }}</div>
</article>
@endsection
