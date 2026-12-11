@extends('layouts.workspace')

@section('title', 'Yêu cầu '.$quote->code.' | vCraft')
@push('styles') @vite('resources/css/pages/quote.css') @endpush
@inject('qr', 'App\Services\QrService')

@php
    // T04: ẩn nút theo bảng chuyển; server vẫn kiểm tra lại
    $isDraft = $quote->status === \App\Models\QuoteRequest::STATUS_DRAFT;
    $canSend = \App\Services\QuoteStateMachine::canTransition($quote->status, \App\Models\QuoteRequest::STATUS_SENT);
    $canCancel = \App\Services\QuoteStateMachine::canTransition($quote->status, \App\Models\QuoteRequest::STATUS_CANCELLED);
    $canDeliver = \App\Services\QuoteStateMachine::canTransition($quote->status, \App\Models\QuoteRequest::STATUS_DELIVERED);

    // B05: bảng so sánh khi còn nhận chào giá; sau khi chốt chỉ xem kết quả
    $isComparing = in_array($quote->status, \App\Services\BidService::OPEN_STATUSES, true);
    $acceptedBids = $quote->bids->where('status', \App\Models\Bid::STATUS_ACCEPTED);
    $rejectedCount = $quote->bids->where('status', \App\Models\Bid::STATUS_REJECTED)->count();
    $isDecided = $acceptedBids->isNotEmpty();
    $isDelivered = $quote->status === \App\Models\QuoteRequest::STATUS_DELIVERED;

    // Thanh trạng thái 6 bước (docs/06 "So sánh chào giá")
    $steps = ['draft' => 'Nháp', 'sent' => 'Đã gửi', 'bidding' => 'Đang chào giá', 'accepted' => 'Đã chốt', 'in_production' => 'Đang sản xuất', 'delivered' => 'Đã giao'];
    $currentStep = array_search($quote->status, array_keys($steps), true);
    $vnd = fn (int $n): string => number_format($n, 0, ',', '.');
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
    @error('allocations')<p class="quote-alert quote-alert--error" role="alert">{{ $message }}</p>@enderror

    @if ($currentStep !== false)
        <ol class="quote-steps" aria-label="Tiến trình yêu cầu">
            @foreach ($steps as $code => $stepLabel)
                <li @class([
                    'quote-steps__item',
                    'quote-steps__item--done' => $loop->index < $currentStep,
                    'quote-steps__item--current' => $loop->index === $currentStep,
                ]) @if ($loop->index === $currentStep) aria-current="step" @endif>{{ $stepLabel }}</li>
            @endforeach
        </ol>
    @endif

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

            @if ($isDraft || $canSend || $canCancel || $canDeliver)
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
                    @if ($canDeliver)
                        <form method="POST" action="{{ route('buyer.quotes.delivered', $quote) }}" onsubmit="return confirm('Xác nhận đã nhận đủ hàng? Không thể hoàn tác.')">
                            @csrf @method('PATCH')
                            <button class="btn" type="submit">Đã nhận hàng</button>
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

    @if ($isComparing)
        {{-- B05, G06: quote-compare.js làm mới 15 giây, sắp xếp, tính tổng, gửi bằng fetch (409 khi xung đột) --}}
        <section class="card card__body quote-compare" aria-labelledby="compare-title"
                 data-quote-compare
                 data-status="{{ $quote->status }}"
                 data-quantity="{{ $quote->quantity }}"
                 data-unit="{{ $quote->unit }}"
                 data-bids-url="{{ route('ajax.quotes.bids', $quote) }}"
                 data-accept-url="{{ route('buyer.quotes.accept', $quote) }}">
            <h2 id="compare-title" class="card__title">So sánh chào giá</h2>
            <p class="quote-field__hint">Giao số lượng cho một hoặc nhiều hộ (mỗi hộ không quá số họ nhận làm). Nút Chốt bật khi tổng bằng {{ $vnd($quote->quantity) }} {{ $quote->unit }}.</p>
            <p class="quote-alert" data-compare-notice role="status" hidden></p>

            <form method="POST" action="{{ route('buyer.quotes.accept', $quote) }}" data-compare-form>
                @csrf
                <div class="quote-compare__scroll">
                    {{-- GT 2.13.4: caption, thead, th scope, tfoot dòng tổng --}}
                    <table class="quote-table compare-table">
                        <caption>Chào giá cho {{ $quote->code }} – bấm tiêu đề cột để sắp xếp</caption>
                        <thead>
                            <tr>
                                <th scope="col"><button type="button" class="compare-table__sort" data-sort="workshop">Hộ</button></th>
                                <th scope="col" aria-sort="ascending"><button type="button" class="compare-table__sort" data-sort="unit_price">Đơn giá</button></th>
                                <th scope="col"><button type="button" class="compare-table__sort" data-sort="quantity_offered">Nhận làm</button></th>
                                <th scope="col"><button type="button" class="compare-table__sort" data-sort="total_price">Thành tiền</button></th>
                                <th scope="col"><button type="button" class="compare-table__sort" data-sort="delivery_date">Ngày giao</button></th>
                                <th scope="col">Lời chào</th>
                                <th scope="col">Giao số lượng</th>
                            </tr>
                        </thead>
                        <tbody data-compare-body>
                            @forelse ($quote->bids as $i => $bid)
                                <tr data-bid-id="{{ $bid->id }}">
                                    <td data-label="Hộ"><a href="{{ route('workshops.show', $bid->workshop) }}">{{ $bid->workshop->name }}</a></td>
                                    <td data-label="Đơn giá">{{ $vnd($bid->unit_price) }} ₫</td>
                                    <td data-label="Nhận làm">{{ $vnd($bid->quantity_offered) }} {{ $quote->unit }}</td>
                                    <td data-label="Thành tiền">{{ $vnd($bid->total_price) }} ₫</td>
                                    <td data-label="Ngày giao">
                                        {{ $bid->delivery_date->format('d/m/Y') }}
                                        @if ($bid->delivery_date->lte($quote->needed_by))<span class="quote-badge quote-badge--ok">Kịp hạn</span>@else<span class="quote-badge quote-badge--late">Trễ hạn</span>@endif
                                    </td>
                                    <td data-label="Lời chào" class="quote-text">{{ $bid->note }}</td>
                                    <td data-label="Giao số lượng">
                                        <input type="hidden" name="allocations[{{ $i }}][bid_id]" value="{{ $bid->id }}">
                                        <input class="compare-table__qty" type="number" name="allocations[{{ $i }}][allocated_quantity]"
                                               min="0" max="{{ $bid->quantity_offered }}" step="1" inputmode="numeric"
                                               aria-label="Số lượng giao cho {{ $bid->workshop->name }}" data-allocation>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="compare-table__empty">Chưa có chào giá nào. Bảng tự cập nhật mỗi 15 giây.</td></tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr>
                                <th scope="row" colspan="6">Đã phân bổ</th>
                                <td><output data-compare-total>0 / {{ $vnd($quote->quantity) }} {{ $quote->unit }}</output></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <p class="quote-alert quote-alert--error" data-compare-error role="alert" hidden></p>
                <div class="quote-form__actions">
                    <button class="btn" type="submit" data-compare-submit>Chốt chào giá</button>
                </div>
            </form>
        </section>
        @push('scripts') @vite('resources/js/pages/quote-compare.js') @endpush
    @elseif ($isDecided)
        {{-- T04: đã chốt → chỉ xem, không còn ô nhập --}}
        <section class="card card__body quote-compare" aria-labelledby="result-title">
            <h2 id="result-title" class="card__title">Hộ được chọn</h2>
            <div class="quote-compare__scroll">
                <table class="quote-table compare-table">
                    <caption>Phân bổ đã chốt cho {{ $quote->code }}</caption>
                    <thead>
                        <tr>
                            <th scope="col">Hộ</th>
                            <th scope="col">Đơn giá</th>
                            <th scope="col">Số lượng giao</th>
                            <th scope="col">Thành tiền</th>
                            <th scope="col">Ngày giao</th>
                            <th scope="col">Sản xuất</th>
                            @if ($isDelivered)<th scope="col">Truy xuất lô</th>@endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($acceptedBids as $bid)
                            @php $lot = $bid->productionLot; @endphp
                            <tr>
                                <td data-label="Hộ"><a href="{{ route('workshops.show', $bid->workshop) }}">{{ $bid->workshop->name }}</a></td>
                                <td data-label="Đơn giá">{{ $vnd($bid->unit_price) }} ₫</td>
                                <td data-label="Số lượng giao">{{ $vnd($bid->allocated_quantity) }} {{ $quote->unit }}</td>
                                <td data-label="Thành tiền">{{ $vnd($bid->unit_price * $bid->allocated_quantity) }} ₫</td>
                                <td data-label="Ngày giao">{{ $bid->delivery_date->format('d/m/Y') }}</td>
                                <td data-label="Sản xuất">
                                    @if ($bid->confirmed_at)
                                        Đã nhận đơn {{ $bid->confirmed_at->format('d/m/Y') }}@if ($lot) · lô {{ $lot->code }}@endif
                                    @else
                                        <span class="quote-badge quote-badge--late">Chờ hộ xác nhận</span>
                                    @endif
                                </td>
                                @if ($isDelivered)
                                    <td data-label="Truy xuất lô">
                                        {{-- Chỉ lô công khai mới có trang truy xuất (lô khác /truy-xuat trả 404) --}}
                                        @if ($lot && $lot->is_public && ! $lot->hidden_by_admin)
                                            <img class="compare-table__qr" src="{{ $qr->dataUriForLot($lot, 120) }}" width="120" height="120"
                                                 alt="Mã QR truy xuất lô {{ $lot->code }}" loading="lazy">
                                            @if (Route::has('trace.lot'))
                                                <a href="{{ route('trace.lot', $lot) }}">Xem hành trình lô hàng</a>
                                            @endif
                                        @else
                                            Hành trình lô đang được cập nhật
                                        @endif
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th scope="row" colspan="2">Tổng</th>
                            <td>{{ $vnd($acceptedBids->sum('allocated_quantity')) }} {{ $quote->unit }}</td>
                            <td>{{ $vnd($acceptedBids->sum(fn ($b) => $b->unit_price * $b->allocated_quantity)) }} ₫</td>
                            <td colspan="{{ $isDelivered ? 3 : 2 }}"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            @if ($rejectedCount)<p class="quote-field__hint">{{ $rejectedCount }} chào giá khác không được chọn.</p>@endif
        </section>
    @endif
</div>
@endsection
