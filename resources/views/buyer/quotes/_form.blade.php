{{-- Form dùng chung tạo/sửa yêu cầu (GT 2.16.5: label for, required, pattern, datalist, fieldset) --}}
@php
    $deadline = old('bidding_deadline', isset($quote) ? $quote->bidding_deadline?->format('Y-m-d\TH:i') : '');
    $neededBy = old('needed_by', isset($quote) ? $quote->needed_by?->format('Y-m-d') : '');
@endphp

<fieldset class="quote-form__group">
    <legend>Sản phẩm cần đặt</legend>
    <div class="quote-field">
        <label for="title">Tiêu đề yêu cầu</label>
        <input id="title" name="title" type="text" maxlength="200" required value="{{ old('title', $quote->title ?? '') }}" placeholder="Ví dụ: 5.000 cốc in logo Trường ĐH Công nghệ">
        @error('title')<p class="quote-field__error">{{ $message }}</p>@enderror
    </div>
    <div class="quote-field">
        <label for="category_id">Danh mục</label>
        <select id="category_id" name="category_id" required>
            <option value="">— Chọn danh mục —</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) old('category_id', $quote->category_id ?? '') === (string) $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        @if (empty($target))<p class="quote-field__hint">Yêu cầu chung được gửi đến mọi hộ đang hoạt động sản xuất danh mục này.</p>@endif
        @error('category_id')<p class="quote-field__error">{{ $message }}</p>@enderror
    </div>
    <div class="quote-field">
        <label for="description">Yêu cầu kỹ thuật</label>
        <textarea id="description" name="description" rows="6" maxlength="5000" required placeholder="Kích thước, men, màu, hoa văn, đóng gói… Có thể dán link ảnh mẫu.">{{ old('description', $quote->description ?? '') }}</textarea>
        @error('description')<p class="quote-field__error">{{ $message }}</p>@enderror
    </div>
    <div class="quote-form__row">
        <div class="quote-field">
            <label for="quantity">Số lượng</label>
            <input id="quantity" name="quantity" type="number" min="1" max="1000000" step="1" required value="{{ old('quantity', $quote->quantity ?? '') }}">
            @error('quantity')<p class="quote-field__error">{{ $message }}</p>@enderror
        </div>
        <div class="quote-field">
            <label for="unit">Đơn vị tính</label>
            <input id="unit" name="unit" type="text" maxlength="20" list="unit-options" required value="{{ old('unit', $quote->unit ?? 'chiếc') }}">
            <datalist id="unit-options">
                <option value="chiếc"><option value="bộ"><option value="đôi"><option value="cái"><option value="m²">
            </datalist>
            @error('unit')<p class="quote-field__error">{{ $message }}</p>@enderror
        </div>
        <div class="quote-field">
            <label for="budget_per_unit">Ngân sách / đơn vị (VNĐ, không bắt buộc)</label>
            <input id="budget_per_unit" name="budget_per_unit" type="number" min="0" step="1000" value="{{ old('budget_per_unit', $quote->budget_per_unit ?? '') }}">
            @error('budget_per_unit')<p class="quote-field__error">{{ $message }}</p>@enderror
        </div>
    </div>
</fieldset>

<fieldset class="quote-form__group">
    <legend>Thời hạn và giao hàng</legend>
    <div class="quote-form__row">
        <div class="quote-field">
            <label for="bidding_deadline">Hạn nhận chào giá</label>
            <input id="bidding_deadline" name="bidding_deadline" type="datetime-local" required value="{{ $deadline }}">
            @error('bidding_deadline')<p class="quote-field__error">{{ $message }}</p>@enderror
        </div>
        <div class="quote-field">
            <label for="needed_by">Hạn giao hàng</label>
            <input id="needed_by" name="needed_by" type="date" min="{{ now()->addDay()->toDateString() }}" required value="{{ $neededBy }}">
            @error('needed_by')<p class="quote-field__error">{{ $message }}</p>@enderror
        </div>
    </div>
    <div class="quote-field">
        <label for="delivery_address">Địa chỉ giao hàng</label>
        <textarea id="delivery_address" name="delivery_address" rows="2" maxlength="500" required>{{ old('delivery_address', $quote->delivery_address ?? '') }}</textarea>
        @error('delivery_address')<p class="quote-field__error">{{ $message }}</p>@enderror
    </div>
    <div class="quote-field">
        <label for="contact_phone">Số điện thoại liên hệ</label>
        <input id="contact_phone" name="contact_phone" type="tel" required pattern="(0|\+84)[0-9]{9,10}" placeholder="0912345678" value="{{ old('contact_phone', $quote->contact_phone ?? '') }}">
        @error('contact_phone')<p class="quote-field__error">{{ $message }}</p>@enderror
    </div>
    <p class="quote-field__hint">Địa chỉ và số điện thoại được mã hóa khi lưu.</p>
</fieldset>
