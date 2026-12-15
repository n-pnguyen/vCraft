{{-- Form dùng chung tạo/sửa tin (C02, C03). Biến: $news, $categoryLabels --}}
@php
    $cover = $news->images->first();
    $isPublished = (bool) old('is_published', $news->published_at !== null);
    $isFeatured = (bool) old('is_featured', $news->is_featured);
@endphp

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label" for="title">Tiêu đề <span class="text-danger">*</span></label>
                    <input class="form-control @error('title') is-invalid @enderror" id="title" name="title"
                           value="{{ old('title', $news->title) }}" maxlength="200" required>
                    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="summary">Tóm tắt</label>
                    <textarea class="form-control @error('summary') is-invalid @enderror" id="summary" name="summary"
                              rows="2" maxlength="300">{{ old('summary', $news->summary) }}</textarea>
                    <div class="form-text">Tối đa 300 ký tự, hiện ở danh sách tin.</div>
                    @error('summary')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-0">
                    <label class="form-label" for="body">Nội dung <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('body') is-invalid @enderror" id="body" name="body"
                              rows="12" maxlength="20000" required>{{ old('body', $news->body) }}</textarea>
                    @error('body')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label" for="category">Chuyên mục <span class="text-danger">*</span></label>
                    <select class="form-select @error('category') is-invalid @enderror" id="category" name="category" required>
                        @foreach ($categoryLabels as $value => $label)
                            <option value="{{ $value }}" @selected(old('category', $news->category) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-check form-switch mb-2">
                    <input type="hidden" name="is_published" value="0">
                    <input class="form-check-input" type="checkbox" role="switch" id="is_published" name="is_published"
                           value="1" @checked($isPublished)>
                    <label class="form-check-label" for="is_published">Công bố</label>
                </div>
                <div class="form-text mb-3">Tắt = bản nháp, không hiện ở trang tin tức công khai.</div>

                {{-- C03 (D26): chỉ chuyên mục Xúc tiến được nổi bật; JS khóa ô này, server vẫn đặt false --}}
                <div class="form-check form-switch mb-2">
                    <input type="hidden" name="is_featured" value="0">
                    <input class="form-check-input" type="checkbox" role="switch" id="is_featured" name="is_featured"
                           value="1" @checked($isFeatured) data-featured-category="{{ \App\Models\News::CATEGORY_XUC_TIEN }}">
                    <label class="form-check-label" for="is_featured">Nổi bật trên trang chủ</label>
                </div>
                <div class="form-text">Chỉ áp dụng cho chuyên mục "Xúc tiến – quảng bá".</div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <label class="form-label" for="cover">Ảnh bìa</label>
                <input class="form-control @error('cover') is-invalid @enderror" type="file" id="cover" name="cover"
                       accept="image/jpeg,image/png,image/webp">
                <div class="form-text">JPEG, PNG hoặc WebP, tối đa 10 MB. Hệ thống tự thu nhỏ ảnh.
                    @if ($cover) Chọn ảnh mới sẽ thay ảnh hiện tại. @endif
                </div>
                @error('cover')<div class="invalid-feedback">{{ $message }}</div>@enderror

                <img class="img-fluid rounded mt-3 news-cover-preview @unless ($cover) d-none @endunless" id="cover-preview"
                     src="{{ $cover ? Storage::disk('public')->url($cover->path_medium) : '' }}"
                     alt="{{ $cover?->alt ?: 'Xem trước ảnh bìa' }}" loading="lazy">
            </div>
        </div>
    </div>
</div>
