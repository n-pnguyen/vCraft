{{-- Trang tạm (S1-1); S1-2 đổi sang layouts.admin, S3-3 thay bằng Admin\DashboardController@index --}}
@extends('layouts.public')

@section('title', 'Quản trị | vCraft')

@section('content')
    <div class="container">
        <h1>Xin chào, {{ auth()->user()->name }}</h1>
    </div>
@endsection
