<div class="lot-form__grid">
    <label class="lot-field">Công đoạn
        <select name="stage" required>
            @foreach (\App\Models\LotMilestone::STAGE_LABELS as $value => $label)
                <option value="{{ $value }}" @selected(old('stage', $milestone?->stage ?? '') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </label>
    <label class="lot-field">Ngày diễn ra
        <input type="date" name="happened_on" value="{{ old('happened_on', $milestone?->happened_on?->format('Y-m-d') ?? '') }}" max="{{ now()->toDateString() }}" required>
    </label>
</div>
<label class="lot-field">Tiêu đề
    <input name="title" value="{{ old('title', $milestone?->title ?? '') }}" maxlength="150" required>
</label>
<label class="lot-field">Mô tả
    <textarea name="description" rows="4" maxlength="10000" required>{{ old('description', $milestone?->description ?? '') }}</textarea>
</label>
