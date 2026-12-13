@extends('layouts.workspace')

@section('title', 'Sửa yêu cầu '.$quote->code.' | vCraft')
@push('styles') @vite('resources/css/pages/quote.css') @endpush

@section('content')
<div class="quote-page">
    <header class="quote-page__header">
        <div><p class="quote-page__eyebrow">{{ $quote->code }} · Nháp</p><h1>Sửa yêu cầu</h1></div>
        <a class="btn btn--outline" href="{{ route('buyer.quotes.show', $quote) }}">← Quay lại</a>
    </header>
    @error('quote')<p class="quote-alert quote-alert--error" role="alert">{{ $message }}</p>@enderror

    @if ($quote->targetWorkshop)
        <p class="quote-alert">Đặt hàng trực tiếp với <strong>{{ $quote->targetWorkshop->name }}</strong>.</p>
    @endif

    <form class="card card__body quote-form" method="POST" action="{{ route('buyer.quotes.update', $quote) }}">
        @csrf
        @method('PUT')
        @include('buyer.quotes._form', ['target' => $quote->targetWorkshop])
        <div class="quote-form__actions"><button class="btn" type="submit">Lưu thay đổi</button></div>
    </form>
</div>
@endsection
