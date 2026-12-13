@extends('layouts.workspace')

@section('title', 'Yêu cầu báo giá của tôi | vCraft')
@push('styles') @vite('resources/css/pages/quote.css') @endpush

@section('content')
<div class="quote-page">
    <header class="quote-page__header">
        <div><p class="quote-page__eyebrow">B03 · B04</p><h1>Yêu cầu báo giá của tôi</h1></div>
        <a class="btn" href="{{ route('buyer.quotes.create') }}">Tạo yêu cầu</a>
    </header>
    @if (session('success'))<p class="quote-alert" role="status">{{ session('success') }}</p>@endif
    @error('quote')<p class="quote-alert quote-alert--error" role="alert">{{ $message }}</p>@enderror

    @if ($quotes->isEmpty())
        <div class="card card__body quote-empty">
            <h2>Chưa có yêu cầu nào</h2>
            <p>Tạo yêu cầu báo giá để các hộ sản xuất phù hợp gửi chào giá cho bạn.</p>
        </div>
    @else
        <div class="quote-table-wrap">
            <table class="quote-table">
                <thead>
                    <tr><th scope="col">Mã</th><th scope="col">Tiêu đề</th><th scope="col">Loại</th><th scope="col">Số lượng</th><th scope="col">Hạn chào giá</th><th scope="col">Trạng thái</th></tr>
                </thead>
                <tbody>
                    @foreach ($quotes as $quote)
                        <tr>
                            <td data-label="Mã"><a href="{{ route('buyer.quotes.show', $quote) }}">{{ $quote->code }}</a></td>
                            <td data-label="Tiêu đề">{{ $quote->title }}<br><small>{{ $quote->category->name }}</small></td>
                            <td data-label="Loại">{{ $quote->type === 'direct' ? 'Đặt thẳng: '.($quote->targetWorkshop?->name ?? '—') : 'Yêu cầu chung' }}</td>
                            <td data-label="Số lượng">{{ number_format($quote->quantity, 0, ',', '.') }} {{ $quote->unit }}</td>
                            <td data-label="Hạn chào giá">{{ $quote->bidding_deadline->format('H:i d/m/Y') }}</td>
                            <td data-label="Trạng thái"><x-quote-status :status="$quote->status" /></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $quotes->links() }}
    @endif
</div>
@endsection
