@extends('layouts.workspace')

@section('title', 'Viết bài mới | vCraft')
@push('styles') @vite('resources/css/pages/artisan-posts.css') @endpush

@section('content')
<div class="posts-page posts-page--form">
    <header><p class="posts-page__eyebrow">A04</p><h1>Viết bài kể chuyện</h1></header>
    <form class="card card__body post-form" method="POST" action="{{ route('artisan.posts.store') }}">
        @include('artisan.posts._form')
    </form>
</div>
@endsection
