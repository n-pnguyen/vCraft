@extends('layouts.workspace')
@section('title', $certificate->title.' | vCraft')
@push('styles') @vite('resources/css/pages/workshop-profile.css') @endpush
@section('content')
<div class="profile-page profile-page--narrow"><header class="profile-page__header"><div><h1>{{ $certificate->title }}</h1><p>{{ $certificate->issuer }} {{ $certificate->issued_on?->format('d/m/Y') }}</p></div><a class="btn btn--outline" href="{{ route('artisan.certificates.index') }}">Quay lại</a></header>
    @php($fileUrl = Storage::disk('public')->url($certificate->file_path))
    <div class="card card__body certificate-preview">
        @if (Str::endsWith(Str::lower($certificate->file_path), '.pdf'))
            {{-- GT 2.14.1: nhúng tài liệu PDF bằng object. --}}
            <object data="{{ $fileUrl }}" type="application/pdf"><p>Trình duyệt không hiển thị được PDF. <a href="{{ $fileUrl }}">Tải tệp chứng nhận</a>.</p></object>
        @else
            <img src="{{ $fileUrl }}" alt="Chứng nhận {{ $certificate->title }}" loading="lazy">
        @endif
    </div>
</div>
@endsection
