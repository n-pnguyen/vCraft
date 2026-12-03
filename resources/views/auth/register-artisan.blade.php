@extends('layouts.public')

@section('title', 'Đăng ký hộ sản xuất | vCraft')
@section('description', 'Hộ gốm Bát Tràng gửi đơn tham gia triển lãm số vCraft, chờ Ban quản lý làng nghề duyệt.')

@push('styles')
    @vite('resources/css/pages/auth.css')
@endpush

@push('scripts')
    @vite('resources/js/pages/artisan-register.js')
@endpush

@section('content')
    <section class="auth auth--wide container">
        <div class="auth__card">
            <p class="auth__eyebrow">DÀNH CHO HỘ SẢN XUẤT</p>
            <h1 class="auth__title">Đăng ký hộ sản xuất</h1>
            <p class="auth__lead">Sau khi gửi đơn, Ban quản lý làng nghề sẽ xem giấy xác nhận hội viên và duyệt tài khoản. Bạn chỉ đăng nhập được sau khi được duyệt.</p>

            @error('form')<p class="auth__alert auth__alert--error" role="alert">{{ $message }}</p>@enderror

            {{-- GT 2.16: fieldset/legend, input file, hidden, tel, number --}}
            <form class="auth-form" method="POST" action="{{ route('register.artisan.store') }}" enctype="multipart/form-data">
                @csrf

                <fieldset class="auth-form__group">
                    <legend class="auth-form__legend">Tài khoản</legend>

                    <div class="auth-form__field">
                        <label class="auth-form__label" for="name">Họ tên chủ hộ / nghệ nhân</label>
                        <input class="auth-form__input" id="name" name="name" type="text" value="{{ old('name') }}" maxlength="100" autocomplete="name" required>
                        @error('name')<p class="auth-form__error">{{ $message }}</p>@enderror
                    </div>

                    <div class="auth-form__row">
                        <div class="auth-form__field">
                            <label class="auth-form__label" for="email">Email</label>
                            <input class="auth-form__input" id="email" name="email" type="email" value="{{ old('email') }}" maxlength="150" autocomplete="email" required>
                            @error('email')<p class="auth-form__error">{{ $message }}</p>@enderror
                        </div>
                        <div class="auth-form__field">
                            <label class="auth-form__label" for="phone">Số điện thoại</label>
                            <input class="auth-form__input" id="phone" name="phone" type="tel" value="{{ old('phone') }}" pattern="(0|\+84)[0-9]{9,10}" placeholder="0912345678" autocomplete="tel" required>
                            @error('phone')<p class="auth-form__error">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="auth-form__row">
                        <div class="auth-form__field">
                            <label class="auth-form__label" for="password">Mật khẩu <span class="auth-form__hint">(ít nhất 8 ký tự)</span></label>
                            <input class="auth-form__input" id="password" name="password" type="password" minlength="8" autocomplete="new-password" required>
                            @error('password')<p class="auth-form__error">{{ $message }}</p>@enderror
                        </div>
                        <div class="auth-form__field">
                            <label class="auth-form__label" for="password_confirmation">Nhập lại mật khẩu</label>
                            <input class="auth-form__input" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
                        </div>
                    </div>
                </fieldset>

                <fieldset class="auth-form__group">
                    <legend class="auth-form__legend">Thông tin hộ</legend>

                    <div class="auth-form__row">
                        <div class="auth-form__field">
                            <label class="auth-form__label" for="workshop_name">Tên hộ / xưởng</label>
                            <input class="auth-form__input" id="workshop_name" name="workshop_name" type="text" value="{{ old('workshop_name') }}" maxlength="150" placeholder="Lò gốm cổ Bà Xoan" required>
                            @error('workshop_name')<p class="auth-form__error">{{ $message }}</p>@enderror
                        </div>
                        <div class="auth-form__field">
                            <label class="auth-form__label" for="style">Hướng đi</label>
                            <select class="auth-form__input" id="style" name="style" required>
                                <option value="">-- Chọn --</option>
                                <option value="traditional" @selected(old('style') === 'traditional')>Truyền thống</option>
                                <option value="modern" @selected(old('style') === 'modern')>Hiện đại</option>
                                <option value="mixed" @selected(old('style') === 'mixed')>Kết hợp</option>
                            </select>
                            @error('style')<p class="auth-form__error">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="auth-form__field">
                        <label class="auth-form__label" for="short_intro">Giới thiệu ngắn <span class="auth-form__hint">(tối đa 300 ký tự, hiện trên bản đồ)</span></label>
                        <input class="auth-form__input" id="short_intro" name="short_intro" type="text" value="{{ old('short_intro') }}" maxlength="300" required>
                        @error('short_intro')<p class="auth-form__error">{{ $message }}</p>@enderror
                    </div>

                    <div class="auth-form__field">
                        <label class="auth-form__label" for="family_history">Lịch sử gia đình làm nghề</label>
                        <textarea class="auth-form__input auth-form__textarea" id="family_history" name="family_history" rows="5" maxlength="5000" required>{{ old('family_history') }}</textarea>
                        @error('family_history')<p class="auth-form__error">{{ $message }}</p>@enderror
                    </div>

                    <div class="auth-form__row">
                        <div class="auth-form__field">
                            <label class="auth-form__label" for="founded_year">Năm bắt đầu làm nghề</label>
                            <input class="auth-form__input" id="founded_year" name="founded_year" type="number" min="1000" max="{{ now()->year }}" value="{{ old('founded_year') }}">
                            @error('founded_year')<p class="auth-form__error">{{ $message }}</p>@enderror
                        </div>
                        <div class="auth-form__field">
                            <label class="auth-form__label" for="generations">Số đời giữ nghề</label>
                            <input class="auth-form__input" id="generations" name="generations" type="number" min="1" max="50" value="{{ old('generations') }}">
                            @error('generations')<p class="auth-form__error">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="auth-form__row">
                        <div class="auth-form__field">
                            <label class="auth-form__label" for="address">Địa chỉ</label>
                            <input class="auth-form__input" id="address" name="address" type="text" value="{{ old('address') }}" maxlength="255" autocomplete="street-address" required>
                            @error('address')<p class="auth-form__error">{{ $message }}</p>@enderror
                        </div>
                        <div class="auth-form__field">
                            <label class="auth-form__label" for="opening_hours">Giờ mở cửa</label>
                            <input class="auth-form__input" id="opening_hours" name="opening_hours" type="text" value="{{ old('opening_hours') }}" maxlength="100" placeholder="8:00–17:00, T2–CN">
                            @error('opening_hours')<p class="auth-form__error">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </fieldset>

                <fieldset class="auth-form__group">
                    <legend class="auth-form__legend">Vị trí xưởng</legend>
                    <p class="auth-form__hint">Bấm lên bản đồ để đặt vị trí xưởng (trong khu làng Bát Tràng).</p>
                    <div class="auth-map" id="location-map"
                         data-lat="{{ old('latitude') }}" data-lng="{{ old('longitude') }}"
                         data-bounds="{{ json_encode([[\App\Http\Requests\Auth\ArtisanApplicationRequest::LAT_MIN, \App\Http\Requests\Auth\ArtisanApplicationRequest::LNG_MIN], [\App\Http\Requests\Auth\ArtisanApplicationRequest::LAT_MAX, \App\Http\Requests\Auth\ArtisanApplicationRequest::LNG_MAX]]) }}"
                         role="application" aria-label="Bản đồ chọn vị trí xưởng"></div>
                    <p class="auth-form__hint" id="location-text" aria-live="polite">
                        @if (old('latitude')) Đã chọn: {{ old('latitude') }}, {{ old('longitude') }} @else Chưa chọn vị trí. @endif
                    </p>
                    <input type="hidden" id="latitude" name="latitude" value="{{ old('latitude') }}">
                    <input type="hidden" id="longitude" name="longitude" value="{{ old('longitude') }}">
                    @error('latitude')<p class="auth-form__error">{{ $message }}</p>@enderror
                    @error('longitude')<p class="auth-form__error">{{ $message }}</p>@enderror
                </fieldset>

                <fieldset class="auth-form__group">
                    <legend class="auth-form__legend">Danh mục sản xuất</legend>
                    <div class="auth-form__checks">
                        @foreach ($categories as $category)
                            <label class="auth-form__check">
                                <input type="checkbox" name="categories[]" value="{{ $category->id }}"
                                       @checked(in_array($category->id, array_map('intval', (array) old('categories', [])), true))>
                                {{ $category->name }}
                            </label>
                        @endforeach
                    </div>
                    @error('categories')<p class="auth-form__error">{{ $message }}</p>@enderror
                    @error('categories.*')<p class="auth-form__error">{{ $message }}</p>@enderror
                </fieldset>

                <fieldset class="auth-form__group">
                    <legend class="auth-form__legend">Giấy xác nhận hội viên làng nghề</legend>
                    <div class="auth-form__field">
                        <label class="auth-form__label" for="membership_proof">Ảnh giấy xác nhận <span class="auth-form__hint">(JPEG/PNG, tối đa 5 MB; chỉ Ban quản lý xem được)</span></label>
                        <input class="auth-form__input" id="membership_proof" name="membership_proof" type="file" accept="image/jpeg,image/png" required>
                        @error('membership_proof')<p class="auth-form__error">{{ $message }}</p>@enderror
                    </div>
                </fieldset>

                <button class="btn auth-form__submit" type="submit">Gửi đơn đăng ký</button>
            </form>

            <p class="auth__links">Đã có tài khoản? <a href="{{ route('login') }}">Đăng nhập</a></p>
        </div>
    </section>
@endsection
