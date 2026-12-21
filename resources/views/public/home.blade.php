@extends('layouts.public')

@section('title', 'Khám phá làng gốm Bát Tràng | vCraft')

@push('styles')
    @vite(['resources/css/pages/home.css', 'resources/css/pages/workshops.css', 'resources/css/pages/catalog.css'])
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
        @include('partials.workshop-map')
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
    <section class="container home-section" aria-labelledby="craft-origin-title">
        <p class="home-map__eyebrow">DẤU XƯA LÀNG GỐM</p>
        <h2 id="craft-origin-title">Ông tổ nghề và những câu chuyện truyền đời</h2>
        <p>Qua nhiều thế hệ, người Bát Tràng lưu truyền những câu chuyện khác nhau về những người khai mở nghề gốm. Có câu chuyện kể về các dòng họ từ Bồ Bát đến vùng đất ven sông Hồng, cùng người dân dựng lò và gây dựng làng nghề.</p>
        <p>Một dị bản khác kể về Nguyễn Minh Tràng, người dẫn những người thợ gốm ra Bắc lập nghiệp và được dân làng tôn làm tổ nghề. Những câu chuyện ấy là ký ức dân gian, được gìn giữ và kể lại qua nhiều thế hệ.</p>
        <a href="https://tracuu.ttvanhoavathuvien.hanoi.gov.vn/tai-lieu-chi-tiet/cu-to-nghe-gom-nguyen-minh-trang--vu-thanh-son-58554.html" target="_blank" rel="noopener noreferrer">Đọc thêm về câu chuyện tổ nghề ↗</a>
    </section>
    <section class="container home-section home-featured" aria-labelledby="featured-workshops-title">
        <div class="home-featured__heading"><div><p class="home-map__eyebrow">NHỮNG NGƯỜI GIỮ NGHỀ</p><h2 id="featured-workshops-title">Hộ sản xuất tiêu biểu</h2><p>Gặp gỡ những xưởng gốm và câu chuyện riêng của mỗi gia đình.</p></div><a href="{{ route('workshops.index') }}">Khám phá các xưởng →</a></div>
        @forelse ($featuredWorkshops as $workshop)
            @if ($loop->first)<div class="home-featured__workshops">@endif
            <article @class(['home-workshop', 'home-workshop--modern' => $workshop->style === 'modern'])>
                <div class="home-workshop__visual">
                    @if ($workshop->images->first()?->path_medium)
                        <x-image :image="$workshop->images->first()" size="medium" class="home-workshop__image" :alt="'Ảnh xưởng '.$workshop->name" />
                    @else
                        <div class="home-workshop__placeholder" role="img" aria-label="Ảnh xưởng {{ $workshop->name }} đang được cập nhật"><span aria-hidden="true"></span><small>Ảnh xưởng đang được cập nhật</small></div>
                    @endif
                    <span class="home-workshop__number" aria-hidden="true">{{ sprintf('%02d', $loop->iteration) }}</span>
                </div>
                <div class="home-workshop__content">
                    <p class="home-workshop__style">{{ match ($workshop->style) { 'traditional' => 'Nét gốm truyền thống', 'modern' => 'Tinh thần gốm hiện đại', default => 'Câu chuyện từ làng gốm' } }}</p>
                    <h3>{{ $workshop->name }}</h3>
                    <p class="home-workshop__intro">{{ $workshop->short_intro }}</p>
                    <a href="{{ route('workshops.show', ['workshop' => $workshop->slug]) }}">Ghé thăm xưởng <span aria-hidden="true">↗</span></a>
                </div>
            </article>
            @if ($loop->last)</div>@endif
        @empty
            <p>Thông tin hộ tiêu biểu đang được cập nhật.</p>
        @endforelse
    </section>
    <section class="container home-section home-featured" aria-labelledby="featured-products-title">
        <div class="home-featured__heading"><div><p class="home-map__eyebrow">TỪ ĐÔI TAY NGƯỜI THỢ</p><h2 id="featured-products-title">Sản phẩm nổi bật</h2><p>Khám phá những sản phẩm gốm từ các hộ sản xuất trong làng.</p></div><a href="{{ route('products.index') }}">Xem tất cả sản phẩm →</a></div>
        @forelse ($featuredProducts as $product)
            @if ($loop->first)<div class="home-featured__products">@endif
            <x-product-card :product="$product" />
            @if ($loop->last)</div>@endif
        @empty
            <p>Sản phẩm đang được cập nhật.</p>
        @endforelse
    </section>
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
