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
