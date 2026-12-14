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
