@extends('layouts.public')

@section('title', 'Khám phá làng gốm Bát Tràng | vCraft')

@push('styles')
    @vite('resources/css/pages/home.css')
@endpush

@section('content')
    <section class="home-map" aria-labelledby="map-title">
        <div class="home-map__intro">
            <p class="home-map__eyebrow">TRIỂN LÃM SỐ · BÁT TRÀNG</p>
            <h1 id="map-title">Một ngôi làng.<br><span>Vạn câu chuyện gốm.</span></h1>
            <p class="home-map__lead">Khám phá những không gian làm gốm, những bàn tay giữ nghề và câu chuyện của từng hộ.</p>
            @include('partials.search-box')
            <a class="home-map__discover" href="#village-map">Khám phá bản đồ <span aria-hidden="true">↗</span></a>
            <p class="home-map__hint">Chọn một ghim để ghé thăm xưởng.</p>
        </div>
        <div class="home-map__stage">
            <div class="home-map__canvas" id="village-map" data-api-url="{{ route('api.v1.workshops.map') }}" aria-label="Bản đồ làng gốm Bát Tràng"></div>
        <details class="home-map__panel" open>
            <summary class="home-map__panel-heading"><span>Khám phá các xưởng</span><span class="home-map__panel-chevron" aria-hidden="true">⌄</span></summary>
            <div class="home-map__panel-content">
            @if (Route::has('search'))
                <form class="home-map__search" action="{{ route('search') }}" method="GET" role="search">
                    <label for="map-search">Tìm kiếm trong làng</label>
                    <select name="loai" aria-label="Chọn loại tìm kiếm"><option value="san-pham">Sản phẩm</option><option value="ho">Hộ sản xuất</option></select>
                    <input id="map-search" type="search" name="q" placeholder="Nhập tên sản phẩm hoặc hộ" required>
                    <button class="btn" type="submit">Tìm kiếm</button>
                </form>
            @endif
            <label class="home-map__filter"><input type="checkbox" id="open-only"> Chỉ xưởng đang mở cửa</label>
            <p id="map-message" class="home-map__message" role="status">Đang tải thông tin các xưởng…</p>
            <ul id="workshop-list" class="home-map__list"></ul>
            </div>
        </details>
        </div>
    </section>
    <section class="home-story container" id="cau-chuyen" aria-labelledby="story-title">
        <div class="home-story__copy"><p class="home-map__eyebrow">CÂU CHUYỆN LÀNG</p><h2 id="story-title">Đất kể chuyện.<br>Người giữ hồn.</h2><p>Khám phá những câu chuyện, bàn tay và công đoạn tạo nên sản phẩm gốm của các hộ trong làng.</p><a href="#centre-title">Tìm hiểu thêm <span aria-hidden="true">↗</span></a></div>
        <figure class="home-story__visual"><img src="{{ asset('images/gom-minh-hoa.jpg') }}" alt="Hình minh họa bình gốm men lam trong không gian xưởng" loading="lazy" width="1200" height="675"><figcaption>Hình ảnh minh họa</figcaption></figure>
    </section>
    <section class="home-section home-section--surface"><div class="container home-section__narrow"><p class="home-map__eyebrow">NHỮNG NGƯỜI GIỮ NGHỀ</p><h2>Mỗi xưởng. Một thế giới riêng.</h2><p>Từ truyền thống đến hiện đại, mỗi xưởng có một câu chuyện riêng để kể.</p></div></section>
    <section class="home-section home-section--surface" aria-labelledby="centre-title">
        <div class="container home-centre">
            <div>
                <p class="home-map__eyebrow">MỘT ĐỊA ĐIỂM TẠI BÁT TRÀNG</p>
                <h2 id="centre-title">Trung tâm Tinh hoa Làng nghề Việt</h2>
                <p>Trung tâm giới thiệu các sản phẩm làng nghề, tổ chức hoạt động trải nghiệm và truyền nghề gốm. Không gian kiến trúc lấy cảm hứng từ bàn xoay vuốt gốm, lò bầu cổ và dòng sông Hồng.</p>
                <a href="https://www.tinhhoalangngheviet.vn/" target="_blank" rel="noopener noreferrer">Tìm hiểu thêm tại website trung tâm</a>
            </div>
            <div class="home-centre__details">
                <h3>Những người kiến tạo</h3>
                <p>Trang giới thiệu của trung tâm nhắc tới bà Hà Thị Vinh, kiến trúc sư Hoàng Thúc Hào và họa sĩ Thành Chương trong quá trình hình thành không gian và thương hiệu.</p>
                <p>Thông tin tham khảo từ Trung tâm Tinh hoa Làng nghề Việt.</p>
            </div>
        </div>
    </section>
    <section class="container home-section"><h2>Ông tổ nghề và những câu chuyện truyền đời</h2><p>Nội dung về lịch sử làng nghề sẽ được cập nhật từ nguồn được nhóm kiểm chứng.</p></section>
    @if ($headlines->isNotEmpty())
        <section class="container home-section">
            <h2>Tin từ làng gốm</h2>
            @include('public.news.grid', ['items' => $headlines])
            <a href="{{ route('news.index') }}">Tất cả tin tức →</a>
        </section>
    @endif
@endsection

@push('scripts')
    @vite('resources/js/pages/home.js')
@endpush
