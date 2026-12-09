@extends('layouts.workspace')

@section('title', 'Yêu cầu '.$quote->code.' | vCraft')
@push('styles') @vite('resources/css/pages/quote.css') @endpush

@php
    // T04: ẩn nút theo bảng chuyển; server vẫn kiểm tra lại
    $isDraft = $quote->status === \App\Models\QuoteRequest::STATUS_DRAFT;
    $canSend = \App\Services\QuoteStateMachine::canTransition($quote->status, \App\Models\QuoteRequest::STATUS_SENT);
    $canCancel = \App\Services\QuoteStateMachine::canTransition($quote->status, \App\Models\QuoteRequest::STATUS_CANCELLED);
@endphp

@section('content')
<div class="quote-page">
    <header class="quote-page__header">
        <div>
            <p class="quote-page__eyebrow">{{ $quote->code }} · {{ $quote->type === 'direct' ? 'Đặt hàng trực tiếp' : 'Yêu cầu chung' }}</p>
            <h1>{{ $quote->title }}</h1>
            <x-quote-status :status="$quote->status" />
        </div>
        <a class="btn btn--outline" href="{{ route('buyer.quotes.index') }}">← Yêu cầu của tôi</a>
    </header>
    @if (session('success'))<p class="quote-alert" role="status">{{ session('success') }}</p>@endif
    @error('quote')<p class="quote-alert quote-alert--error" role="alert">{{ $message }}</p>@enderror
    @error('reason')<p class="quote-alert quote-alert--error" role="alert">{{ $message }}</p>@enderror

    <div class="quote-detail">
        <section class="card card__body quote-detail__main" aria-labelledby="quote-info">
            <h2 id="quote-info" class="card__title">Thông tin yêu cầu</h2>
            <dl class="quote-dl">
                <dt>Danh mục</dt><dd>{{ $quote->category->name }}</dd>
                @if ($quote->targetWorkshop)<dt>Hộ nhận đơn</dt><dd>{{ $quote->targetWorkshop->name }}</dd>@endif
                <dt>Số lượng</dt><dd>{{ number_format($quote->quantity, 0, ',', '.') }} {{ $quote->unit }}</dd>
                <dt>Ngân sách / đơn vị</dt><dd>{{ $quote->budget_per_unit !== null ? number_format($quote->budget_per_unit, 0, ',', '.').' ₫' : 'Chưa nêu' }}</dd>
                <dt>Hạn nhận chào giá</dt><dd>{{ $quote->bidding_deadline->format('H:i d/m/Y') }}</dd>
                <dt>Hạn giao hàng</dt><dd>{{ $quote->needed_by->format('d/m/Y') }}</dd>
                <dt>Địa chỉ giao</dt><dd class="quote-text">{{ $quote->delivery_address }}</dd>
                <dt>Điện thoại</dt><dd>{{ $quote->contact_phone }}</dd>
                @if (! $isDraft)<dt>Số hộ được mời</dt><dd>{{ $quote->invited_workshops_count }}</dd>@endif
                @if ($quote->cancel_reason)<dt>Lý do hủy</dt><dd>{{ $quote->cancel_reason }}</dd>@endif
            </dl>
            <h3>Yêu cầu kỹ thuật</h3>
            {{-- D23: văn bản thuần; xuống dòng nhờ CSS white-space, không dùng {!! !!} --}}
            <p class="quote-text">{{ $quote->description }}</p>

            @if ($isDraft || $canSend || $canCancel)
                <div class="quote-actions">
                    @if ($isDraft)
                        <a class="btn btn--outline" href="{{ route('buyer.quotes.edit', $quote) }}">Sửa</a>
                    @endif
                    @if ($canSend)
                        <form method="POST" action="{{ route('buyer.quotes.send', $quote) }}" onsubmit="return confirm('Gửi yêu cầu đến các hộ? Đã gửi thì không sửa được.')">
                            @csrf @method('PATCH')
                            <button class="btn" type="submit">Gửi yêu cầu</button>
                        </form>
                    @endif
                    @if ($isDraft)
                        <form method="POST" action="{{ route('buyer.quotes.destroy', $quote) }}" onsubmit="return confirm('Xóa yêu cầu nháp này?')">
                            @csrf @method('DELETE')
                            <button class="btn btn--outline" type="submit">Xóa nháp</button>
                        </form>
                    @endif
                </div>
            @endif

            @if ($canCancel)
                <details class="quote-cancel" @if ($errors->has('reason')) open @endif>
                    <summary>Hủy yêu cầu</summary>
                    <form method="POST" action="{{ route('buyer.quotes.cancel', $quote) }}" onsubmit="return confirm('Hủy yêu cầu này? Không thể hoàn tác.')">
                        @csrf @method('PATCH')
                        <label for="reason">Lý do hủy</label>
                        <input id="reason" name="reason" type="text" maxlength="255" required value="{{ old('reason') }}">
                        <button class="btn quote-cancel__submit" type="submit">Xác nhận hủy</button>
                    </form>
                </details>
            @endif
        </section>

        <section class="card card__body quote-detail__aside" aria-labelledby="quote-timeline">
            <h2 id="quote-timeline" class="card__title">Dòng thời gian</h2>
            <x-quote-status :status="$quote->status" :logs="$quote->statusLogs" />
        </section>
    </div>
</div>
@endsection
