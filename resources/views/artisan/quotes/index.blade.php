@extends('layouts.workspace')

@section('title', 'Hộp thư báo giá | vCraft')
@push('styles') @vite('resources/css/pages/quote.css') @endpush

@section('content')
<div class="quote-page">
    <header class="quote-page__header">
        <div><p class="quote-page__eyebrow">A03</p><h1>Hộp thư báo giá</h1></div>
    </header>
    @if (session('success'))<p class="quote-alert" role="status">{{ session('success') }}</p>@endif

    @if ($quotes->isEmpty())
        <div class="card card__body quote-empty">
            <h2>Chưa có yêu cầu nào</h2>
            <p>Khi người mua gửi yêu cầu thuộc danh mục xưởng sản xuất, yêu cầu sẽ hiện ở đây.</p>
        </div>
    @else
        <div class="quote-table-wrap">
            <table class="quote-table">
                <thead>
                    <tr><th scope="col">Mã</th><th scope="col">Tiêu đề</th><th scope="col">Số lượng</th><th scope="col">Hạn chào giá</th><th scope="col">Trạng thái</th><th scope="col">Chào giá của xưởng</th></tr>
                </thead>
                <tbody>
                    @foreach ($quotes as $quote)
                        @php $bid = $quote->bids->first(); @endphp
                        <tr @class(['quote-table__row--new' => $quote->pivot->seen_at === null])>
                            <td data-label="Mã">
                                <a href="{{ route('artisan.quotes.show', $quote) }}">{{ $quote->code }}</a>
                                @if ($quote->pivot->seen_at === null)<span class="quote-badge">Mới</span>@endif
                            </td>
                            <td data-label="Tiêu đề">
                                {{ $quote->title }}<br>
                                <small>{{ $quote->category->name }} · {{ $quote->type === 'direct' ? 'Đặt thẳng xưởng' : 'Yêu cầu chung' }}</small>
                            </td>
                            <td data-label="Số lượng">{{ number_format($quote->quantity, 0, ',', '.') }} {{ $quote->unit }}</td>
                            <td data-label="Hạn chào giá">{{ $quote->bidding_deadline->format('H:i d/m/Y') }}</td>
                            <td data-label="Trạng thái"><x-quote-status :status="$quote->status" /></td>
                            <td data-label="Chào giá">
                                @if ($bid)
                                    <span class="bid-status bid-status--{{ $bid->status }}">{{ \App\Models\Bid::label($bid->status) }}</span>
                                @elseif (\App\Services\BidService::isOpen($quote))
                                    <a href="{{ route('artisan.quotes.show', $quote) }}#chao-gia">Gửi chào giá</a>
                                @else
                                    <small>Không chào giá</small>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $quotes->links() }}
    @endif
</div>
@endsection
