@csrf
@isset($material) @method('PUT') @endisset
<div class="lot-form__grid">
    <label class="lot-field">Loại nguyên liệu
        <select name="material_type" required>
            @foreach (\App\Models\MaterialBatch::TYPE_LABELS as $value => $label)
                <option value="{{ $value }}" @selected(old('material_type', $material->material_type ?? '') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('material_type')<span class="lot-field__error">{{ $message }}</span>@enderror
    </label>
    <label class="lot-field">Ngày nhận
        <input type="date" name="received_on" value="{{ old('received_on', isset($material) ? $material->received_on->format('Y-m-d') : '') }}" max="{{ now()->toDateString() }}" required>
        @error('received_on')<span class="lot-field__error">{{ $message }}</span>@enderror
    </label>
    <label class="lot-field">Nhà cung cấp
        <input name="supplier" value="{{ old('supplier', $material->supplier ?? '') }}" maxlength="150">
        @error('supplier')<span class="lot-field__error">{{ $message }}</span>@enderror
    </label>
    <label class="lot-field">Ghi chú số lượng
        <input name="quantity_note" value="{{ old('quantity_note', $material->quantity_note ?? '') }}" maxlength="100" placeholder="Ví dụ: 500 kg">
        @error('quantity_note')<span class="lot-field__error">{{ $message }}</span>@enderror
    </label>
</div>
<label class="lot-field">Nơi lấy nguyên liệu
    <input name="source_location" value="{{ old('source_location', $material->source_location ?? '') }}" maxlength="255" required>
    @error('source_location')<span class="lot-field__error">{{ $message }}</span>@enderror
</label>
<label class="lot-field">Mô tả
    <textarea name="description" rows="6" maxlength="10000">{{ old('description', $material->description ?? '') }}</textarea>
    @error('description')<span class="lot-field__error">{{ $message }}</span>@enderror
</label>
<div class="lot-actions"><button class="btn" type="submit">Lưu lô nguyên liệu</button><a class="btn btn--outline" href="{{ route('artisan.materials.index') }}">Hủy</a></div>
