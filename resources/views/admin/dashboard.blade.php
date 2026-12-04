{{-- Trang tạm; S3-3 thay bằng Admin\DashboardController@index --}}
@extends('layouts.admin')

@section('title', 'Tổng quan | Quản trị vCraft')

@section('content')
    <h1 class="h3 mb-3">Xin chào, {{ auth()->user()->name }}</h1>
    <p class="text-muted">Số liệu tổng quan sẽ có ở S3-3.</p>
    <a class="btn btn-primary" href="{{ route('admin.approvals.index') }}">Xem đơn hộ chờ duyệt</a>
@endsection
