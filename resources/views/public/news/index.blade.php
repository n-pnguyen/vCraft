@extends('layouts.public')
@section('title', 'Tin tức | vCraft')
@section('content')
<section class="container news">
    <h1>Tin từ làng gốm</h1>
    @include('public.news.grid')
    @if ($items->previousPageUrl())<a href="{{ $items->previousPageUrl() }}">← Trang trước</a>@endif
    @if ($items->nextPageUrl())<a href="{{ $items->nextPageUrl() }}">Trang sau →</a>@endif
</section>
@endsection
