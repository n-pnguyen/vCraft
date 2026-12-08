@props([
    'value' => null,
    'times' => [],
    'days' => [],
    // workspace: hồ sơ xưởng | auth: đơn đăng ký hộ | admin: Admin tạo hộ (Bootstrap)
    'variant' => 'workspace',
])

@php
    $parts = [];
    preg_match('/^(\d{2}:\d{2})–(\d{2}:\d{2}), (.+)$/u', (string) $value, $parts);
    $selectedOpeningTime = old('opening_time', $parts[1] ?? '');
    $selectedClosingTime = old('closing_time', $parts[2] ?? '');
    $selectedOpeningDays = old('opening_days', $parts[3] ?? '');

    // Bản auth/admin: 2 ô giờ chung một hàng, ô ngày một hàng riêng
    $timeSelects = [
        ['name' => 'opening_time', 'label' => 'Giờ mở cửa', 'selected' => $selectedOpeningTime],
        ['name' => 'closing_time', 'label' => 'Giờ đóng cửa', 'selected' => $selectedClosingTime],
    ];
@endphp

@if ($variant === 'auth')
<div class="auth-form__row">
    @foreach ($timeSelects as $select)
        <div class="auth-form__field">
            <label class="auth-form__label" for="{{ $select['name'] }}">{{ $select['label'] }}</label>
            <select class="auth-form__input @error($select['name']) auth-form__input--invalid @enderror" id="{{ $select['name'] }}" name="{{ $select['name'] }}">
                <option value="">Chưa chọn</option>
                @foreach ($times as $time)
                    <option value="{{ $time }}" @selected($select['selected'] === $time)>{{ $time }}</option>
                @endforeach
            </select>
            @error($select['name'])<p class="auth-form__error">{{ $message }}</p>@enderror
        </div>
    @endforeach
</div>
<div class="auth-form__field">
    <label class="auth-form__label" for="opening_days">Ngày mở cửa</label>
    <select class="auth-form__input @error('opening_days') auth-form__input--invalid @enderror" id="opening_days" name="opening_days">
        <option value="">Chưa chọn</option>
        @foreach ($days as $day)
            <option value="{{ $day }}" @selected($selectedOpeningDays === $day)>{{ $day }}</option>
        @endforeach
    </select>
    @error('opening_days')<p class="auth-form__error">{{ $message }}</p>@enderror
</div>
@elseif ($variant === 'admin')
<div class="row g-2">
    @foreach ($timeSelects as $select)
        <div class="col-6 mb-3">
            <label class="form-label" for="{{ $select['name'] }}">{{ $select['label'] }}</label>
            <select class="form-select @error($select['name']) is-invalid @enderror" id="{{ $select['name'] }}" name="{{ $select['name'] }}">
                <option value="">Chưa chọn</option>
                @foreach ($times as $time)
                    <option value="{{ $time }}" @selected($select['selected'] === $time)>{{ $time }}</option>
                @endforeach
            </select>
            @error($select['name'])<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    @endforeach
</div>
<div class="mb-0">
    <label class="form-label" for="opening_days">Ngày mở cửa</label>
    <select class="form-select @error('opening_days') is-invalid @enderror" id="opening_days" name="opening_days">
        <option value="">Chưa chọn</option>
        @foreach ($days as $day)
            <option value="{{ $day }}" @selected($selectedOpeningDays === $day)>{{ $day }}</option>
        @endforeach
    </select>
    @error('opening_days')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
@else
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
@endif
