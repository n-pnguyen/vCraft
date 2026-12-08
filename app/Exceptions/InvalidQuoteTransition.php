<?php

namespace App\Exceptions;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use RuntimeException;

// Chuyển trạng thái báo giá không có trong bảng 8.1 (T03, T04, D13) – GT 6.2.10 ngoại lệ
// Laravel tự gọi render(): JSON → 409 QUOTE_LOCKED, form web → 302 quay lại kèm lỗi
class InvalidQuoteTransition extends RuntimeException
{
    public const CODE = 'QUOTE_LOCKED';

    public function render(Request $request): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json([
                'message' => $this->getMessage(),
                'code' => self::CODE,
            ], 409);
        }

        return back()->withInput()->withErrors(['quote' => $this->getMessage()]);
    }
}
