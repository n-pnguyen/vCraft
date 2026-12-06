@extends('layouts.workspace')
@section('title', 'Tạo lô sản xuất | vCraft')
@push('styles') @vite('resources/css/pages/artisan-lots.css') @endpush
@section('content')
<div class="lots-page lots-page--form">
    <header><p class="lots-page__eyebrow">A05</p><h1>Tạo lô sản xuất</h1></header>
    <form class="card card__body lot-form" method="POST" action="{{ route('artisan.lots.store') }}">@include('artisan.lots._form')</form>
</div>
@endsection
