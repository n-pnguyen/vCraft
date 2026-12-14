@extends('layouts.public')
@section('title', 'Khám phá cùng Bé Bình Gốm | vCraft')
@section('content')
    <div class="container mascot-page" style="--quiz-cover: url('{{ asset('images/gom-minh-hoa.jpg') }}')">
        @include('partials.mascot', ['full' => true])
    </div>
@endsection
