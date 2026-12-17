@push('scripts')
    @vite('resources/js/pages/auth.js')
@endpush
@php($login = request()->routeIs('login'))
<section @class(['auth container', 'auth--wide' => request()->routeIs('register.artisan')])>
    <div class="auth__art">
        <img src="{{ asset('images/gom-minh-hoa.jpg') }}" alt="Bình gốm men lam Bát Tràng" loading="lazy" width="1200" height="675">
        <div class="auth__story"><span>vCraft &nbsp; / &nbsp; Bát Tràng</span><p>Mỗi bàn tay,<br>một câu chuyện gốm.</p><small>Từ làng nghề đến những cuộc gặp gỡ mới.</small></div>
    </div>
    <div class="auth__card">
        <nav class="auth__switch" aria-label="Truy cập tài khoản">
            <a href="{{ route('login') }}" @if($login) aria-current="page" @endif>Đăng nhập</a>
            <a href="{{ route('register.buyer') }}" @unless($login) aria-current="page" @endunless>Đăng ký</a>
        </nav>
        @unless($login)
            <nav class="auth__roles" aria-label="Loại tài khoản">
                <a href="{{ route('register.buyer') }}" @if(request()->routeIs('register.buyer')) aria-current="page" @endif><strong>Người mua</strong><small>Khám phá và gửi yêu cầu</small></a>
                <a href="{{ route('register.artisan') }}" @if(request()->routeIs('register.artisan')) aria-current="page" @endif><strong>Hộ sản xuất</strong><small>Giới thiệu xưởng gốm</small></a>
            </nav>
        @endunless
        {{ $slot }}
    </div>
</section>
