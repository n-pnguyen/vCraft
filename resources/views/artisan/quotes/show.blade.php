@extends('layouts.workspace')

@section('title', 'Yêu cầu '.$quote->code.' | vCraft')
@push('styles') @vite('resources/css/pages/quote.css') @endpush

@php
    // T04: form chỉ hiện khi còn nhận chào giá; server vẫn khóa dòng và kiểm tra lại
    $hasOpenBid = $bid?->status === \App\Models\Bid::STATUS_SUBMITTED;
    $showForm = $isOpen;
    $formBid = $hasOpenBid ? $bid : null;
@endphp

@section('content')
<div class="quote-page">
    <header class="quote-page__header">
        <div>
            <p class="quote-page__eyebrow">{{ $quote->code }} · {{ $quote->type === 'direct' ? 'Đặt thẳng xưởng' : 'Yêu cầu chung' }}</p>
            <h1>{{ $quote->title }}</h1>
            <x-quote-status :status="$quote->status" />
        </div>
        <a class="btn btn--outline" href="{{ route('artisan.quotes.index') }}">← Hộp thư báo giá</a>
    </header>
    @if (session('success'))<p class="quote-alert" role="status">{{ session('success') }}</p>@endif
    @error('quote')<p class="quote-alert quote-alert--error" role="alert">{{ $message }}</p>@enderror

    <div class="quote-detail">
        <section class="card card__body quote-detail__main" aria-labelledby="quote-info">
            <h2 id="quote-info" class="card__title">Thông tin yêu cầu</h2>
            <dl class="quote-dl">
                <dt>Danh mục</dt><dd>{{ $quote->category->name }}</dd>
                <dt>Số lượng</dt><dd>{{ number_format($quote->quantity, 0, ',', '.') }} {{ $quote->unit }}</dd>
                <dt>Ngân sách / đơn vị</dt><dd>{{ $quote->budget_per_unit !== null ? number_format($quote->budget_per_unit, 0, ',', '.').' ₫' : 'Chưa nêu' }}</dd>
                <dt>Hạn nhận chào giá</dt><dd>{{ $quote->bidding_deadline->format('H:i d/m/Y') }}</dd>
                <dt>Hạn giao hàng</dt><dd>{{ $quote->needed_by->format('d/m/Y') }}</dd>
            </dl>
            <h3>Yêu cầu kỹ thuật</h3>
            {{-- D23: văn bản thuần, xuống dòng nhờ CSS white-space --}}
            <p class="quote-text">{{ $quote->description }}</p>
        </section>

        <section id="chao-gia" class="card card__body quote-detail__aside" aria-labelledby="bid-title">
            <h2 id="bid-title" class="card__title">Chào giá của xưởng</h2>

            @if ($bid)
                <dl class="quote-dl bid-summary">
                    <dt>Trạng thái</dt><dd><span class="bid-status bid-status--{{ $bid->status }}">{{ \App\Models\Bid::label($bid->status) }}</span></dd>
                    <dt>Đơn giá</dt><dd>{{ number_format($bid->unit_price, 0, ',', '.') }} ₫</dd>
                    <dt>Nhận làm</dt><dd>{{ number_format($bid->quantity_offered, 0, ',', '.') }} {{ $quote->unit }}</dd>
                    <dt>Thành tiền</dt><dd><strong>{{ number_format($bid->total_price, 0, ',', '.') }} ₫</strong></dd>
                    <dt>Ngày giao</dt>
                    <dd>
                        {{ $bid->delivery_date->format('d/m/Y') }}
                        @if ($bid->delivery_date->lte($quote->needed_by))<span class="quote-badge quote-badge--ok">Kịp hạn</span>@else<span class="quote-badge quote-badge--late">Trễ hạn</span>@endif
                    </dd>
                    @if ($bid->allocated_quantity)<dt>Được giao</dt><dd>{{ number_format($bid->allocated_quantity, 0, ',', '.') }} {{ $quote->unit }}</dd>@endif
                    @if ($bid->confirmed_at)
                        <dt>Đã nhận đơn</dt>
                        <dd>{{ $bid->confirmed_at->format('H:i d/m/Y') }}@if ($bid->productionLot) · lô {{ $bid->productionLot->code }}@endif</dd>
                    @endif
                    @if ($bid->note)<dt>Lời chào</dt><dd class="quote-text">{{ $bid->note }}</dd>@endif
                </dl>
            @endif

            @if ($needsConfirm)
                {{-- T03: hộ được chọn nhận đơn + chọn lô; hộ cuối cùng xác nhận → Đang sản xuất --}}
                <form class="quote-form bid-form" method="POST" action="{{ route('artisan.bids.confirm', $bid) }}"
                      onsubmit="return confirm('Nhận đơn này và bắt đầu sản xuất với lô đã chọn?')">
                    @csrf @method('PATCH')
                    <h3 class="bid-form__title">Nhận đơn, bắt đầu sản xuất</h3>
                    @if ($lots->isEmpty())
                        <p class="quote-field__hint">Xưởng chưa có lô sản xuất. <a href="{{ route('artisan.lots.create') }}">Tạo lô đầu tiên</a> rồi quay lại xác nhận.</p>
                    @else
                        <div class="quote-field">
                            <label for="production_lot_id">Lô sản xuất cho đơn này</label>
                            <select id="production_lot_id" name="production_lot_id" required>
                                <option value="">– Chọn lô –</option>
                                @foreach ($lots as $lot)
                                    <option value="{{ $lot->id }}" @selected((int) old('production_lot_id') === $lot->id)>{{ $lot->code }} · {{ $lot->name }}</option>
                                @endforeach
                            </select>
                            <p class="quote-field__hint">Người mua quét QR của lô này để xem hành trình sản xuất.</p>
                            @error('production_lot_id')<p class="quote-field__error">{{ $message }}</p>@enderror
                        </div>
                        <div class="quote-form__actions">
                            <button class="btn" type="submit">Nhận đơn, bắt đầu sản xuất</button>
                        </div>
                    @endif
                </form>
            @elseif ($showForm)
                <form class="quote-form bid-form" method="POST" action="{{ $formBid ? route('artisan.bids.update', $quote) : route('artisan.bids.store', $quote) }}">
                    @csrf
                    @if ($formBid) @method('PUT') @endif
                    <h3 class="bid-form__title">{{ $formBid ? 'Sửa chào giá' : ($bid ? 'Gửi lại chào giá' : 'Gửi chào giá') }}</h3>

                    <div class="quote-field">
                        <label for="unit_price">Đơn giá (₫ / {{ $quote->unit }})</label>
                        <input id="unit_price" name="unit_price" type="number" min="1" step="1" required inputmode="numeric"
                               value="{{ old('unit_price', $formBid?->unit_price) }}">
                        @error('unit_price')<p class="quote-field__error">{{ $message }}</p>@enderror
                    </div>
                    <div class="quote-field">
                        <label for="quantity_offered">Số lượng nhận làm</label>
                        <input id="quantity_offered" name="quantity_offered" type="number" min="1" max="{{ $quote->quantity }}" step="1" required inputmode="numeric"
                               value="{{ old('quantity_offered', $formBid?->quantity_offered ?? $quote->quantity) }}">
                        <p class="quote-field__hint">Tối đa {{ number_format($quote->quantity, 0, ',', '.') }}; có thể nhận một phần đơn.</p>
                        @error('quantity_offered')<p class="quote-field__error">{{ $message }}</p>@enderror
                    </div>
                    <div class="quote-field">
                        <label for="delivery_date">Ngày giao</label>
                        <input id="delivery_date" name="delivery_date" type="date" required min="{{ now()->addDay()->toDateString() }}"
                               value="{{ old('delivery_date', $formBid?->delivery_date?->toDateString()) }}">
                        <p class="quote-field__hint">Giao trước hoặc đúng {{ $quote->needed_by->format('d/m/Y') }} được gắn nhãn "Kịp hạn".</p>
                        @error('delivery_date')<p class="quote-field__error">{{ $message }}</p>@enderror
                    </div>
                    <div class="quote-field">
                        <label for="note">Lời chào (uy tín, ưu đãi, giao sớm…)</label>
                        <textarea id="note" name="note" rows="4" maxlength="2000">{{ old('note', $formBid?->note) }}</textarea>
                        @error('note')<p class="quote-field__error">{{ $message }}</p>@enderror
                    </div>
                    <div class="quote-form__actions">
                        <button class="btn" type="submit">{{ $formBid ? 'Lưu chào giá' : 'Gửi chào giá' }}</button>
                    </div>
                </form>

                @if ($hasOpenBid)
                    <form class="bid-withdraw" method="POST" action="{{ route('artisan.bids.destroy', $quote) }}" onsubmit="return confirm('Rút chào giá này? Bạn có thể gửi lại khi yêu cầu còn hạn.')">
                        @csrf @method('DELETE')
                        <button class="btn btn--outline" type="submit">Rút chào giá</button>
                    </form>
                @endif
            @elseif (! $bid)
                <p class="quote-field__hint">Yêu cầu không còn nhận chào giá.</p>
            @else
                <p class="quote-field__hint">Chào giá đã khóa, không thể sửa.</p>
            @endif
        </section>
    </div>
</div>
@endsection
