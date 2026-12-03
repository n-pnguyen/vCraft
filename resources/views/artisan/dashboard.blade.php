{{-- Trang tạm (S1-1) để kiểm thử "vào đúng khu"; thay bằng Artisan\DashboardController@index --}}
@extends('layouts.workspace')

@section('title', 'Khu nghệ nhân | vCraft')

@section('content')
    <h1>Xin chào, {{ auth()->user()->name }}</h1>
@endsection
