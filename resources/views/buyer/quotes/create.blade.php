@extends('layouts.workspace')

@section('title', 'Tạo yêu cầu báo giá | vCraft')
@push('styles') @vite('resources/css/pages/quote.css') @endpush

@section('content')
<div class="quote-page">
    <header class="quote-page__header">
        <div>
            <p class="quote-page__eyebrow">{{ $target ? 'B04 · Đặt hàng trực tiếp' : 'B03 · Yêu cầu chung' }}</p>
            <h1>{{ $target ? 'Đặt hàng trực tiếp với '.$target->name : 'Tạo yêu cầu báo giá' }}</h1>
        </div>
        <a class="btn btn--outline" href="{{ route('buyer.quotes.index') }}">← Yêu cầu của tôi</a>
    </header>

    @if ($target)
        <p class="quote-alert">Yêu cầu này chỉ gửi đến <strong>{{ $target->name }}</strong> ({{ $target->owner_name }}).</p>
    @endif

    <form class="card card__body quote-form" method="POST" action="{{ route('buyer.quotes.store') }}">
        @csrf
        @if ($target)<input type="hidden" name="ho" value="{{ $target->slug }}">@endif
        @include('buyer.quotes._form')
        <div class="quote-form__actions">
            <button class="btn" type="submit">Lưu nháp</button>
            <p class="quote-field__hint">Lưu nháp xong bạn kiểm tra lại rồi bấm "Gửi yêu cầu". Đã gửi thì không sửa được.</p>
        </div>
    </form>
</div>
@endsection
