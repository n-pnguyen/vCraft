<?php

namespace App\Http\Requests\Concerns;

use Illuminate\Validation\Rule;

// Giờ mở cửa dạng "HH:MM–HH:MM, <ngày>" (D22, A07). Dùng chung cho hồ sơ xưởng,
// đơn đăng ký hộ và Admin tạo hộ. Tên hàm riêng để không trùng rules()/messages()
// của lớp dùng trait (hàm của lớp sẽ che hàm trait mà không báo lỗi).
trait ValidatesOpeningHours
{
    public const OPENING_DAYS = ['T2–CN', 'T2–T7', 'T2–T6', 'T7–CN'];

    /** Giờ từ 06:00 đến 22:00, cách nhau 30 phút. @return list<string> */
    public static function openingTimes(): array
    {
        $times = [];

        for ($minutes = 6 * 60; $minutes <= 22 * 60; $minutes += 30) {
            $times[] = sprintf('%02d:%02d', intdiv($minutes, 60), $minutes % 60);
        }

        return $times;
    }

    protected function openingHoursRules(): array
    {
        return [
            'opening_time' => ['nullable', 'required_with:closing_time,opening_days', Rule::in(self::openingTimes())],
            'closing_time' => ['nullable', 'required_with:opening_time,opening_days', Rule::in(self::openingTimes()), 'after:opening_time'],
            'opening_days' => ['nullable', 'required_with:opening_time,closing_time', Rule::in(self::OPENING_DAYS)],
            'opening_hours' => ['nullable', 'string', 'max:100'],
        ];
    }

    protected function openingHoursMessages(): array
    {
        return [
            'opening_time.required_with' => 'Vui lòng chọn giờ mở cửa.',
            'opening_time.in' => 'Giờ mở cửa phải nằm trong khoảng 06:00–22:00 và cách nhau 30 phút.',
            'closing_time.required_with' => 'Vui lòng chọn giờ đóng cửa.',
            'closing_time.in' => 'Giờ đóng cửa phải nằm trong khoảng 06:00–22:00 và cách nhau 30 phút.',
            'closing_time.after' => 'Giờ đóng cửa phải sau giờ mở cửa.',
            'opening_days.required_with' => 'Vui lòng chọn ngày mở cửa.',
            'opening_days.in' => 'Khoảng ngày mở cửa không hợp lệ.',
        ];
    }

    // Ghép 3 ô chọn thành opening_hours. Luôn ghi đè (kể cả null) để không gửi thẳng chuỗi tự do.
    protected function mergeOpeningHours(): void
    {
        $openingTime = $this->string('opening_time')->trim()->toString();
        $closingTime = $this->string('closing_time')->trim()->toString();
        $openingDays = $this->string('opening_days')->trim()->toString();

        $this->merge([
            'opening_time' => $openingTime ?: null,
            'closing_time' => $closingTime ?: null,
            'opening_days' => $openingDays ?: null,
            'opening_hours' => $openingTime && $closingTime && $openingDays
                ? "{$openingTime}–{$closingTime}, {$openingDays}"
                : null,
        ]);
    }
}
