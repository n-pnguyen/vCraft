@extends('layouts.workspace')
@section('title', 'Chứng nhận | vCraft')
@push('styles') @vite('resources/css/pages/workshop-profile.css') @endpush
@section('content')
<div class="profile-page">
    <header class="profile-page__header"><div><p class="profile-page__eyebrow">A01</p><h1>Chứng nhận</h1></div><a class="btn" href="{{ route('artisan.certificates.create') }}">Thêm chứng nhận</a></header>
    @if (session('success'))<p class="profile-alert" role="status">{{ session('success') }}</p>@endif
    <div class="certificate-grid">
        @forelse ($certificates as $certificate)
            <article class="card card__body"><h2 class="card__title">{{ $certificate->title }}</h2><p>{{ $certificate->issuer ?: 'Chưa ghi nơi cấp' }}</p><p>{{ $certificate->issued_on?->format('d/m/Y') ?: 'Chưa ghi ngày cấp' }}</p>
                <div class="certificate-actions"><a class="btn btn--outline" href="{{ route('artisan.certificates.show', $certificate) }}">Xem</a><a class="btn btn--outline" href="{{ route('artisan.certificates.edit', $certificate) }}">Sửa</a>
                    <form method="POST" action="{{ route('artisan.certificates.destroy', $certificate) }}" onsubmit="return confirm('Xóa chứng nhận này?')">@csrf @method('DELETE')<button class="btn btn--outline" type="submit">Xóa</button></form>
                </div>
            </article>
        @empty
            <div class="card card__body"><p>Chưa có chứng nhận. Hãy thêm tệp PDF hoặc ảnh đầu tiên.</p></div>
        @endforelse
    </div>
</div>
@endsection
