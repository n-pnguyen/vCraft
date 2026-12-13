{{-- Nhãn trạng thái báo giá + (tùy chọn) dòng thời gian quote_status_logs (T03, docs/04 bảng nhãn) --}}
@props(['status', 'logs' => null])

@php
    // GT 6.2.4: match đổi mã trạng thái ra nhãn tiếng Việt
    $label = fn (?string $code): string => match ($code) {
        'draft' => 'Nháp',
        'sent' => 'Đã gửi',
        'bidding' => 'Đang chào giá',
        'accepted' => 'Đã chốt',
        'in_production' => 'Đang sản xuất',
        'delivered' => 'Đã giao',
        'cancelled' => 'Đã hủy',
        null => 'Tạo mới',
        default => $code,
    };
@endphp

@if ($logs === null)
    <span {{ $attributes->class(['quote-status', 'quote-status--'.$status]) }}>{{ $label($status) }}</span>
@else
    <ol {{ $attributes->class('quote-timeline') }}>
        @foreach ($logs as $log)
            <li class="quote-timeline__item quote-timeline__item--{{ $log->to_status }}">
                <p class="quote-timeline__title">
                    @if ($log->from_status){{ $label($log->from_status) }} → @endif
                    <span class="quote-status quote-status--{{ $log->to_status }}">{{ $label($log->to_status) }}</span>
                </p>
                <p class="quote-timeline__meta">
                    <time datetime="{{ $log->created_at?->toIso8601String() }}">{{ $log->created_at?->format('H:i d/m/Y') }}</time>
                    · {{ $log->actor?->name ?? 'Hệ thống' }}
                </p>
                @if ($log->note)<p class="quote-timeline__note">{{ $log->note }}</p>@endif
            </li>
        @endforeach
    </ol>
@endif
