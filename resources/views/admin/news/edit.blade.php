{{-- Sửa tin tức (C02, C03, S2-4) --}}
@extends('layouts.admin')

@section('title', 'Sửa tin tức | Quản trị vCraft')

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <h1 class="h3 mb-0">Sửa tin tức</h1>
        <a class="btn btn-outline-secondary" href="{{ route('admin.news.index') }}">← Danh sách tin</a>
    </div>

    <form method="POST" action="{{ route('admin.news.update', $news) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.news._form')

        <div class="d-flex gap-2 mt-3">
            <button class="btn btn-primary" type="submit">Lưu thay đổi</button>
            <a class="btn btn-outline-secondary" href="{{ route('admin.news.index') }}">Hủy</a>
        </div>
    </form>
@endsection

@push('scripts')
    @vite('resources/js/admin/news.js')
@endpush
