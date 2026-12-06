@extends('layouts.workspace')
@section('title', 'Tạo lô nguyên liệu | vCraft')
@push('styles') @vite('resources/css/pages/artisan-lots.css') @endpush
@section('content')
<div class="lots-page lots-page--form"><header><p class="lots-page__eyebrow">A06</p><h1>Tạo lô nguyên liệu</h1></header><form class="card card__body lot-form" method="POST" action="{{ route('artisan.materials.store') }}">@include('artisan.materials._form')</form></div>
@endsection
