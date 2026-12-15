@extends('layouts.public')

@section('title', 'Khám phá làng gốm Bát Tràng | vCraft')

@push('styles')
    @vite('resources/css/pages/home.css')
@endpush

@section('content')
    <section class="village-hero" aria-labelledby="village-title">
        <img class="village-hero__photo" src="{{ asset('images/gom-minh-hoa.jpg') }}"
             alt="Bình gốm men lam trong xưởng" width="1200" height="675" loading="lazy">
        <div class="container village-hero__content">
            <p class="village-hero__label">Triển lãm số · Hà Nội</p>
            <h1 id="village-title">Làng gốm<br><em>Bát Tràng</em></h1>
            <p class="village-hero__lead">Từ đất bên sông Hồng đến lớp men trên từng chiếc bình, cùng gặp những người làm gốm Bát Tràng.</p>
            <div class="village-hero__actions">
                <a href="#ban-do">Khám phá bản đồ <span aria-hidden="true">↓</span></a>
                <a href="#cau-chuyen">Câu chuyện làng</a>
            </div>
        </div>
    </section>
    <section id="ban-do" class="home-map" aria-labelledby="map-title">
        <div class="home-map__intro">
            <p class="home-map__eyebrow">BẢN ĐỒ LÀNG NGHỀ</p>
            <h2 id="map-title">Ghé thăm<br>các xưởng gốm</h2>
            <p class="home-map__lead">Chọn một ghim trên bản đồ để ghé thăm xưởng, gặp người làm gốm và xem sản phẩm của từng nhà.</p>
            <a class="home-map__discover" href="{{ route('workshops.index') }}">Xem tất cả xưởng <span aria-hidden="true">↗</span></a>
        </div>
        <div class="home-map__stage">
            <div class="home-map__canvas" id="village-map" data-api-url="{{ route('api.v1.workshops.map') }}" aria-label="Bản đồ làng gốm Bát Tràng"></div>
        <details class="home-map__panel">
            <summary class="home-map__panel-heading"><span>Khám phá các xưởng</span><span class="home-map__panel-chevron" aria-hidden="true">⌄</span></summary>
            <div class="home-map__panel-content">
            <label class="home-map__filter"><input type="checkbox" id="open-only"> Chỉ xưởng đang mở cửa</label>
            <p id="map-message" class="home-map__message" role="status">Đang tải thông tin các xưởng…</p>
            <ul id="workshop-list" class="home-map__list"></ul>
            </div>
        </details>
        </div>
    </section>
    <section class="home-story container" id="cau-chuyen" aria-labelledby="story-title">
        <div class="home-story__copy">
            <p class="home-map__eyebrow">CÂU CHUYỆN LÀNG</p>
            <h2 id="story-title">Đất kể chuyện.<br>Người giữ hồn.</h2>
        </div>
        <div class="home-story__copy">
            <p>Trên bàn xoay, chỉ một cái nghiêng tay cũng làm thay đổi dáng bình. Khi cốt gốm đã se, người thợ sửa chân, vẽ hoa văn rồi phủ men trước khi đưa vào lò.</p>
            <p>Đến lúc mở lò, màu men mới hiện rõ. Từ nét bút đến sắc men, mỗi xưởng để lại một dấu ấn riêng.</p>
            <a href="#centre-title">Ghé Trung tâm Tinh hoa Làng nghề Việt →</a>
        </div>
    </section>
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
    @if (isset($headlines) && $headlines->isNotEmpty())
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
