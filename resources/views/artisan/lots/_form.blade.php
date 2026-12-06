@csrf
@isset($lot) @method('PUT') @endisset

<div class="lot-form__grid">
    <label class="lot-field">Tên lô
        <input name="name" value="{{ old('name', $lot->name ?? '') }}" maxlength="150" required>
        @error('name')<span class="lot-field__error">{{ $message }}</span>@enderror
    </label>
    <label class="lot-field">Số lượng sản phẩm
        <input type="number" name="quantity" value="{{ old('quantity', $lot->quantity ?? 1) }}" min="1" required>
        @error('quantity')<span class="lot-field__error">{{ $message }}</span>@enderror
    </label>
    <label class="lot-field">Ngày bắt đầu
        <input type="date" name="started_on" value="{{ old('started_on', isset($lot) ? $lot->started_on->format('Y-m-d') : '') }}" max="{{ now()->toDateString() }}" required>
        @error('started_on')<span class="lot-field__error">{{ $message }}</span>@enderror
    </label>
    <label class="lot-field">Ngày hoàn thành
        <input type="date" name="finished_on" value="{{ old('finished_on', isset($lot) ? $lot->finished_on?->format('Y-m-d') : '') }}" max="{{ now()->toDateString() }}">
        @error('finished_on')<span class="lot-field__error">{{ $message }}</span>@enderror
    </label>
    <label class="lot-field">Trạng thái
        <select name="status" required>
            <option value="in_progress" @selected(old('status', $lot->status ?? 'in_progress') === 'in_progress')>Đang sản xuất</option>
            <option value="completed" @selected(old('status', $lot->status ?? '') === 'completed')>Đã hoàn thành</option>
        </select>
        @error('status')<span class="lot-field__error">{{ $message }}</span>@enderror
    </label>
</div>

<label class="lot-field">Câu chuyện sản xuất
    <textarea name="story" rows="7" maxlength="20000" required>{{ old('story', $lot->story ?? '') }}</textarea>
    @error('story')<span class="lot-field__error">{{ $message }}</span>@enderror
</label>

<fieldset class="lot-materials">
    <legend>Lô nguyên liệu liên kết</legend>
    @php($selectedMaterials = array_map('intval', old('material_batch_ids', isset($lot) ? $lot->materialBatches->pluck('id')->all() : [])))
    @forelse ($materials as $material)
        <label class="lot-check"><input type="checkbox" name="material_batch_ids[]" value="{{ $material->id }}" @checked(in_array($material->id, $selectedMaterials, true))> {{ $material->code }} – {{ \App\Models\MaterialBatch::TYPE_LABELS[$material->material_type] }}</label>
    @empty
        <p class="lot-help">Chưa có lô nguyên liệu. Bạn vẫn có thể lưu rồi bổ sung sau.</p>
    @endforelse
    @error('material_batch_ids.*')<span class="lot-field__error">{{ $message }}</span>@enderror
</fieldset>

<div class="lot-actions">
    <button class="btn" type="submit">Lưu lô sản xuất</button>
    <a class="btn btn--outline" href="{{ route('artisan.lots.index') }}">Hủy</a>
</div>
