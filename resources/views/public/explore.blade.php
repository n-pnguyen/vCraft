@extends('layouts.public')
@section('title', 'Khám phá cùng Bé Bình Gốm | vCraft')
@section('content')
    <div class="container mascot-page">
        @include('partials.mascot', ['full' => true])
    </div>
@endsection
