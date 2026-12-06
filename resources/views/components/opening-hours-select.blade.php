@props([
    'value' => null,
    'times' => [],
    'days' => [],
])

@php
    $parts = [];
    preg_match('/^(\d{2}:\d{2})–(\d{2}:\d{2}), (.+)$/u', (string) $value, $parts);
    $selectedOpeningTime = old('opening_time', $parts[1] ?? '');
    $selectedClosingTime = old('closing_time', $parts[2] ?? '');
    $selectedOpeningDays = old('opening_days', $parts[3] ?? '');
@endphp

<div class="profile-field">
    <span>Giờ mở cửa</span>
    <div class="profile-form__grid">
        <label class="profile-field">Mở cửa
            <select name="opening_time">
                <option value="">Chưa chọn</option>
                @foreach ($times as $time)
                    <option value="{{ $time }}" @selected($selectedOpeningTime === $time)>{{ $time }}</option>
                @endforeach
            </select>
            @error('opening_time')<span class="profile-field__error">{{ $message }}</span>@enderror
        </label>

        <label class="profile-field">Đóng cửa
            <select name="closing_time">
                <option value="">Chưa chọn</option>
                @foreach ($times as $time)
                    <option value="{{ $time }}" @selected($selectedClosingTime === $time)>{{ $time }}</option>
                @endforeach
            </select>
            @error('closing_time')<span class="profile-field__error">{{ $message }}</span>@enderror
        </label>
    </div>

    <label class="profile-field">Ngày mở cửa
        <select name="opening_days">
            <option value="">Chưa chọn</option>
            @foreach ($days as $day)
                <option value="{{ $day }}" @selected($selectedOpeningDays === $day)>{{ $day }}</option>
            @endforeach
        </select>
        @error('opening_days')<span class="profile-field__error">{{ $message }}</span>@enderror
    </label>
</div>
