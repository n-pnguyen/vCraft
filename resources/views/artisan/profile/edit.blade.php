@extends('layouts.workspace')

@section('title', 'Hồ sơ xưởng | vCraft')

@push('styles')
    @vite('resources/css/pages/workshop-profile.css')
@endpush

@push('scripts')
    @vite('resources/js/pages/workshop-profile.js')
@endpush

@section('content')
<div class="profile-page">
    <header class="profile-page__header">
        <div><p class="profile-page__eyebrow">A01 · A07</p><h1>Hồ sơ xưởng</h1></div>
        <a class="btn btn--outline" href="{{ route('artisan.certificates.index') }}">Quản lý chứng nhận</a>
    </header>

    @if (session('success'))<p class="profile-alert" role="status">{{ session('success') }}</p>@endif

    <form class="profile-form card" method="POST" action="{{ route('artisan.profile.update') }}">
        @csrf
        @method('PUT')
        <div class="card__body">
            <h2>Thông tin giới thiệu</h2>
            <div class="profile-form__grid">
                <label class="profile-field">Tên hộ / xưởng
                    <input name="name" value="{{ old('name', $workshop->name) }}" maxlength="150" required>
                    @error('name')<span class="profile-field__error">{{ $message }}</span>@enderror
                </label>
                <label class="profile-field">Tên chủ hộ / nghệ nhân
                    <input name="owner_name" value="{{ old('owner_name', $workshop->owner_name) }}" maxlength="100" required>
                    @error('owner_name')<span class="profile-field__error">{{ $message }}</span>@enderror
                </label>
                <label class="profile-field">Hướng đi
                    <select name="style" required>
                        <option value="traditional" @selected(old('style', $workshop->style) === 'traditional')>Truyền thống</option>
                        <option value="modern" @selected(old('style', $workshop->style) === 'modern')>Hiện đại</option>
                        <option value="mixed" @selected(old('style', $workshop->style) === 'mixed')>Kết hợp</option>
                    </select>
                    @error('style')<span class="profile-field__error">{{ $message }}</span>@enderror
                </label>
                <label class="profile-field">Giới thiệu ngắn
                    <input name="short_intro" value="{{ old('short_intro', $workshop->short_intro) }}" maxlength="300" required>
                    @error('short_intro')<span class="profile-field__error">{{ $message }}</span>@enderror
                </label>
                <label class="profile-field">Năm bắt đầu làm nghề
                    <input type="number" name="founded_year" min="1000" max="{{ now()->year }}" value="{{ old('founded_year', $workshop->founded_year) }}">
                    @error('founded_year')<span class="profile-field__error">{{ $message }}</span>@enderror
                </label>
                <label class="profile-field">Số đời giữ nghề
                    <input type="number" name="generations" min="1" max="50" value="{{ old('generations', $workshop->generations) }}">
                    @error('generations')<span class="profile-field__error">{{ $message }}</span>@enderror
                </label>
            </div>
            {{-- GT 2.16.1: dữ liệu văn bản nhiều dòng. --}}
            <label class="profile-field">Lịch sử gia đình làm nghề
                <textarea name="family_history" rows="8" maxlength="5000" required>{{ old('family_history', $workshop->family_history) }}</textarea>
                @error('family_history')<span class="profile-field__error">{{ $message }}</span>@enderror
            </label>
            <label class="profile-field">Hoạt động trải nghiệm và giá vé
                <textarea name="experience_info" rows="5" maxlength="5000">{{ old('experience_info', $workshop->experience_info) }}</textarea>
                @error('experience_info')<span class="profile-field__error">{{ $message }}</span>@enderror
            </label>
            <label class="profile-field">Liên kết video YouTube
                <input type="url" name="video_url" value="{{ old('video_url', $workshop->video_url) }}" maxlength="255" placeholder="https://www.youtube.com/watch?v=...">
                @error('video_url')<span class="profile-field__error">{{ $message }}</span>@enderror
            </label>
        </div>

        <div class="card__body profile-form__section">
            <h2>Danh mục sản xuất</h2>
            @php($selectedCategories = array_map('intval', (array) old('categories', $workshop->categories->pluck('id')->all())))
            <div class="profile-checks">
                @foreach ($categories as $category)
                    <label><input type="checkbox" name="categories[]" value="{{ $category->id }}" @checked(in_array($category->id, $selectedCategories, true))> {{ $category->name }}</label>
                @endforeach
            </div>
            @error('categories')<span class="profile-field__error">{{ $message }}</span>@enderror
        </div>

        <div class="card__body profile-form__section">
            <h2>Đón khách và vị trí</h2>
            <label class="profile-switch"><input type="checkbox" name="is_open_for_visit" value="1" @checked(old('is_open_for_visit', $workshop->is_open_for_visit))> Đang mở cửa đón khách</label>
            <div class="profile-form__grid">
                <label class="profile-field">Giờ mở cửa
                    <input name="opening_hours" value="{{ old('opening_hours', $workshop->opening_hours) }}" maxlength="100" placeholder="08:00–17:30, T2–CN">
                    @error('opening_hours')<span class="profile-field__error">{{ $message }}</span>@enderror
                </label>
                <label class="profile-field">Địa chỉ
                    <input name="address" value="{{ old('address', $workshop->address) }}" maxlength="255" required>
                    @error('address')<span class="profile-field__error">{{ $message }}</span>@enderror
                </label>
            </div>
            <p class="profile-help">Bấm lên bản đồ để đặt lại vị trí xưởng trong khu vực Bát Tràng.</p>
            <div class="profile-map" id="location-map"
                 data-lat="{{ old('latitude', $workshop->latitude) }}"
                 data-lng="{{ old('longitude', $workshop->longitude) }}"
                 data-bounds="{{ json_encode($mapBounds) }}"
                 role="application" aria-label="Bản đồ chọn vị trí xưởng"></div>
            <p id="location-text" class="profile-help" aria-live="polite">Đã chọn: {{ old('latitude', $workshop->latitude) }}, {{ old('longitude', $workshop->longitude) }}</p>
            <input type="hidden" id="latitude" name="latitude" value="{{ old('latitude', $workshop->latitude) }}">
            <input type="hidden" id="longitude" name="longitude" value="{{ old('longitude', $workshop->longitude) }}">
            @error('latitude')<span class="profile-field__error">{{ $message }}</span>@enderror
            @error('longitude')<span class="profile-field__error">{{ $message }}</span>@enderror
        </div>

        <div class="card__body profile-form__actions"><button class="btn" type="submit">Lưu hồ sơ</button></div>
    </form>

    <section class="card profile-gallery">
        <div class="card__body"><h2>Ảnh xưởng</h2><p>Chọn tối đa 20 ảnh JPEG, PNG hoặc WebP mỗi lần.</p>
            <form method="POST" action="{{ route('artisan.gallery.store') }}" enctype="multipart/form-data" data-image-upload>
                @csrf
                <input type="hidden" name="owner_type" value="workshop"><input type="hidden" name="owner_id" value="{{ $workshop->id }}">
                <label class="profile-field">Chọn ảnh<input type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple data-image-input></label>
                <div class="upload-preview" data-image-preview></div>
                <progress class="profile-progress" max="100" value="0" data-image-progress></progress>
                <p class="profile-field__error" data-image-errors aria-live="polite"></p>
                <button class="btn" type="submit">Tải ảnh lên</button>
            </form>
        </div>
        <div class="profile-gallery__grid" data-image-gallery>
            @forelse ($workshop->images as $image)
                <figure class="profile-gallery__item">
                    <img src="{{ Storage::disk('public')->url($image->path_thumb) }}" alt="{{ $image->alt }}" loading="lazy">
                    <form method="POST" action="{{ route('artisan.gallery.destroy', $image) }}" onsubmit="return confirm('Xóa ảnh xưởng này?')">
                        @csrf @method('DELETE')<button class="btn btn--outline" type="submit">Xóa</button>
                    </form>
                </figure>
            @empty
                <p class="profile-help">Xưởng chưa có ảnh.</p>
            @endforelse
        </div>
    </section>
</div>
@endsection
