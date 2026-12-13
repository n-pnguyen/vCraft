<?php

namespace App\Http\Requests\Buyer;

// Sửa yêu cầu: chỉ chủ yêu cầu (403); chỉ khi draft thì Service kiểm tra sau khi khóa dòng (T04)
// Không cho đổi loại/hộ đích (ho)
class UpdateQuoteRequestRequest extends StoreQuoteRequestRequest
{
    public function authorize(): bool
    {
        return $this->route('quote')?->buyer_id === $this->user()?->id;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return $this->quoteRules();
    }
}
