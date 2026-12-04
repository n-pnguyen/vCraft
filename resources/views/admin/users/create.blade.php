{{-- BQL cấp tài khoản hộ (C01, docs/04 mục 8.3 bước 5): form Bootstrap + chọn tọa độ bằng Leaflet --}}
@extends('layouts.admin')

@section('title', 'Cấp tài khoản hộ | Quản trị vCraft')

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <h1 class="h3 mb-0">Cấp tài khoản hộ</h1>
        <a class="btn btn-outline-secondary" href="{{ route('admin.users.index') }}">← Danh sách người dùng</a>
    </div>

    <p class="text-muted">
        Tài khoản tạo ở đây được duyệt ngay. Hệ thống sinh mật khẩu tạm và chỉ hiện một lần sau khi lưu.
    </p>

    <form method="POST" action="{{ route('admin.users.store') }}" novalidate>
        @csrf

        <div class="row g-3">
            <div class="col-lg-6">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h2 class="h5 card-title">Tài khoản chủ hộ</h2>

                        <div class="mb-3">
                            <label class="form-label" for="name">Họ tên chủ hộ <span class="text-danger">*</span></label>
                            <input class="form-control @error('name') is-invalid @enderror" id="name" name="name"
                                   value="{{ old('name') }}" maxlength="100" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="email">Email đăng nhập <span class="text-danger">*</span></label>
                            <input class="form-control @error('email') is-invalid @enderror" type="email" id="email" name="email"
                                   value="{{ old('email') }}" maxlength="150" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="phone">Số điện thoại <span class="text-danger">*</span></label>
                            <input class="form-control @error('phone') is-invalid @enderror" type="tel" id="phone" name="phone"
                                   value="{{ old('phone') }}" maxlength="20" required>
                            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <h2 class="h5 card-title mt-4">Hồ sơ xưởng</h2>

                        <div class="mb-3">
                            <label class="form-label" for="workshop_name">Tên hộ / xưởng <span class="text-danger">*</span></label>
                            <input class="form-control @error('workshop_name') is-invalid @enderror" id="workshop_name" name="workshop_name"
                                   value="{{ old('workshop_name') }}" maxlength="150" required>
                            @error('workshop_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="style">Hướng đi <span class="text-danger">*</span></label>
                            <select class="form-select @error('style') is-invalid @enderror" id="style" name="style" required>
                                <option value="">— Chọn —</option>
                                @foreach (['traditional' => 'Truyền thống', 'modern' => 'Hiện đại', 'mixed' => 'Kết hợp'] as $value => $label)
                                    <option value="{{ $value }}" @selected(old('style') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('style')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="short_intro">Giới thiệu ngắn <span class="text-danger">*</span></label>
                            <input class="form-control @error('short_intro') is-invalid @enderror" id="short_intro" name="short_intro"
                                   value="{{ old('short_intro') }}" maxlength="300" required>
                            @error('short_intro')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="family_history">Lịch sử gia đình <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('family_history') is-invalid @enderror" id="family_history" name="family_history"
                                      rows="4" required>{{ old('family_history') }}</textarea>
                            @error('family_history')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="row g-2">
                            <div class="col-6 mb-3">
                                <label class="form-label" for="founded_year">Năm thành lập</label>
                                <input class="form-control @error('founded_year') is-invalid @enderror" type="number" id="founded_year"
                                       name="founded_year" value="{{ old('founded_year') }}" min="1000" max="{{ now()->year }}">
                                @error('founded_year')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-6 mb-3">
                                <label class="form-label" for="generations">Số đời làm nghề</label>
                                <input class="form-control @error('generations') is-invalid @enderror" type="number" id="generations"
                                       name="generations" value="{{ old('generations') }}" min="1" max="50">
                                @error('generations')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="mb-0">
                            <label class="form-label" for="opening_hours">Giờ mở cửa</label>
                            <input class="form-control @error('opening_hours') is-invalid @enderror" id="opening_hours" name="opening_hours"
                                   value="{{ old('opening_hours') }}" maxlength="100" placeholder="8:00–17:00, T2–CN">
                            @error('opening_hours')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h2 class="h5 card-title">Vị trí và danh mục</h2>

                        <div class="mb-3">
                            <label class="form-label" for="address">Địa chỉ <span class="text-danger">*</span></label>
                            <input class="form-control @error('address') is-invalid @enderror" id="address" name="address"
                                   value="{{ old('address') }}" maxlength="255" required>
                            @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <p class="form-label mb-1">Vị trí xưởng <span class="text-danger">*</span> <span class="small text-muted">(bấm lên bản đồ)</span></p>
                        <div class="user-map rounded border" id="location-map"
                             data-bounds="{{ json_encode($villageBounds) }}"
                             data-lat="{{ old('latitude') }}" data-lng="{{ old('longitude') }}"
                             role="application" aria-label="Bản đồ chọn vị trí xưởng"></div>
                        <p class="small text-muted mt-2 mb-0" id="location-text">Chưa chọn vị trí.</p>
                        <input type="hidden" id="latitude" name="latitude" value="{{ old('latitude') }}">
                        <input type="hidden" id="longitude" name="longitude" value="{{ old('longitude') }}">
                        @error('latitude')<div class="text-danger small">{{ $message }}</div>@enderror
                        @if (! $errors->has('latitude'))
                            @error('longitude')<div class="text-danger small">{{ $message }}</div>@enderror
                        @endif

                        <fieldset class="mt-3">
                            <legend class="form-label fs-6">Danh mục sản xuất <span class="text-danger">*</span></legend>
                            @foreach ($categories as $category)
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="categories[]"
                                           id="category-{{ $category->id }}" value="{{ $category->id }}"
                                           @checked(in_array($category->id, array_map('intval', (array) old('categories', [])), true))>
                                    <label class="form-check-label" for="category-{{ $category->id }}">{{ $category->name }}</label>
                                </div>
                            @endforeach
                            @error('categories')<div class="text-danger small">{{ $message }}</div>@enderror
                            @error('categories.*')<div class="text-danger small">{{ $message }}</div>@enderror
                        </fieldset>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-3">
            <a class="btn btn-secondary" href="{{ route('admin.users.index') }}">Hủy</a>
            <button class="btn btn-primary" type="submit">Tạo tài khoản</button>
        </div>
    </form>
@endsection

@push('scripts')
    @vite('resources/js/admin/users.js')
@endpush
