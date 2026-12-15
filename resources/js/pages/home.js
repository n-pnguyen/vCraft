import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

const element = document.getElementById('village-map');
if (element) {
    // GT 4.5: tải ghim từ API, lọc và tạo popup bằng DOM an toàn.
    const map = L.map(element, { zoomControl: false }).setView([20.9765, 105.9139], 15);
    L.control.zoom({ position: 'topright' }).addTo(map);
    const resetControl = L.control({ position: 'topright' });
    resetControl.onAdd = () => {
        const button = L.DomUtil.create('button', 'home-map__reset');
        button.type = 'button'; button.title = 'Về vị trí làng Bát Tràng';
        button.setAttribute('aria-label', 'Về vị trí làng Bát Tràng');
        button.textContent = '⌖';
        L.DomEvent.disableClickPropagation(button);
        L.DomEvent.on(button, 'click', () => map.setView([20.9765, 105.9139], 15));
        return button;
    };
    resetControl.addTo(map);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
    }).addTo(map);
    const boundary = L.polygon([[20.9822,105.9092],[20.9826,105.9148],[20.9796,105.9182],[20.9743,105.9180],[20.9709,105.9154],[20.9707,105.9105],[20.9740,105.9078],[20.9790,105.9079]], { color: getComputedStyle(document.documentElement).getPropertyValue('--color-primary').trim(), weight: 2, fillOpacity: .08, interactive: false }).addTo(map);
    const layer = L.layerGroup().addTo(map);
    const list = document.getElementById('workshop-list');
    const filter = document.getElementById('open-only');
    const message = document.getElementById('map-message');
    let workshops = [];

    function popup(workshop) {
        const root = document.createElement('div'); root.className = 'home-popup';
        const label = document.createElement('span'); label.className = 'home-popup__label'; label.textContent = 'KHÔNG GIAN LÀM GỐM'; root.append(label);
        if (workshop.thumb) {
            const img = document.createElement('img');
            img.className = 'home-popup__image'; img.src = workshop.thumb; img.alt = `Ảnh ${workshop.name}`; img.loading = 'lazy'; root.append(img);
        }
        const name = document.createElement('h3'); name.className = 'home-popup__name'; name.textContent = workshop.name; root.append(name);
        const status = document.createElement('span'); status.className = `home-popup__status home-popup__status--${workshop.is_open ? 'open' : 'closed'}`; status.textContent = workshop.is_open ? '● Đang mở cửa' : '● Đang đóng cửa'; root.append(status);
        if (workshop.short_intro) { const intro = document.createElement('p'); intro.className = 'home-popup__intro'; intro.textContent = workshop.short_intro; root.append(intro); }
        const hours = document.createElement('p'); hours.className = 'home-popup__hours'; hours.textContent = `Giờ mở cửa: ${workshop.opening_hours || 'Chưa cập nhật'}`; root.append(hours);
        if (workshop.url) { const link = document.createElement('a'); link.className = 'home-popup__link'; link.href = workshop.url; link.textContent = 'Vào showroom →'; root.append(link); }
        return root;
    }
    function render() {
        layer.clearLayers(); list.replaceChildren();
        const visible = workshops.filter((item) => !filter.checked || item.is_open);
        visible.forEach((item) => {
            const icon = L.divIcon({ className: '', html: `<div class="home-map__pin${item.is_open ? ' home-map__pin--open' : ''}"></div>`, iconSize: [42,42], iconAnchor: [15, 36], popupAnchor: [0, -36] });
            const marker = L.marker([item.lat, item.lng], { icon, title: item.name }).bindPopup(popup(item), { autoPanPaddingTopLeft: window.matchMedia('(min-width: 900px)').matches ? L.point(320, 20) : L.point(20, 20) }).addTo(layer);
            const row = document.createElement('li'); const button = document.createElement('button');
            button.type = 'button';
            const title = document.createElement('span'); title.className = 'home-map__item-name'; title.textContent = item.name;
            const status = document.createElement('span'); status.className = `home-map__item-status${item.is_open ? ' home-map__item-status--open' : ''}`; status.textContent = item.is_open ? 'Đang mở cửa' : 'Đang đóng cửa';
            button.append(title, status);
            button.addEventListener('click', () => { map.setView([item.lat,item.lng], 17, { animate: false }); marker.openPopup(); }); row.append(button); list.append(row);
        });
        message.textContent = visible.length ? `${visible.length} xưởng trên bản đồ` : 'Chưa có xưởng phù hợp.';
    }
    filter.addEventListener('change', render);
    fetch(element.dataset.apiUrl, { headers: { Accept: 'application/json' } })
        .then((response) => { if (!response.ok) throw new Error('API'); return response.json(); })
        .then((payload) => { workshops = payload.data; render(); })
        .catch(() => { message.textContent = 'Không thể tải danh sách xưởng. Vui lòng thử lại sau.'; });
}

const intro = document.querySelector('.home-map--full .home-map__intro');
const introToggle = intro?.querySelector('.home-map__intro-toggle');
introToggle?.addEventListener('click', () => {
    const collapsed = intro.classList.toggle('home-map__intro--collapsed');
    introToggle.setAttribute('aria-expanded', String(!collapsed));
    introToggle.innerHTML = collapsed ? 'Bản đồ xưởng <span aria-hidden="true">↘</span>' : 'Thu gọn <span aria-hidden="true">↗</span>';
});
