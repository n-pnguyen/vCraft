// Chọn tọa độ xưởng trên bản đồ ở trang đăng ký hộ (A08, A07) – Leaflet + OpenStreetMap
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

const mapEl = document.getElementById('location-map');

if (mapEl) {
    const latInput = document.getElementById('latitude');
    const lngInput = document.getElementById('longitude');
    const text = document.getElementById('location-text');
    const bounds = L.latLngBounds(JSON.parse(mapEl.dataset.bounds));

    const map = L.map(mapEl, { maxBounds: bounds.pad(0.5) }).fitBounds(bounds);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap',
    }).addTo(map);

    // Khung vùng làng được phép chọn
    L.rectangle(bounds, { color: '#1F4E8C', weight: 1, fillOpacity: 0.05 }).addTo(map);

    // Dùng circleMarker để khỏi phải cấu hình ảnh icon mặc định của Leaflet
    let marker = null;

    const setPoint = (latlng) => {
        if (!bounds.contains(latlng)) {
            text.textContent = 'Vị trí phải nằm trong khu làng Bát Tràng (khung xanh).';
            return;
        }
        const lat = latlng.lat.toFixed(7);
        const lng = latlng.lng.toFixed(7);
        latInput.value = lat;
        lngInput.value = lng;
        text.textContent = `Đã chọn: ${lat}, ${lng}`;

        if (marker) {
            marker.setLatLng(latlng);
        } else {
            marker = L.circleMarker(latlng, { radius: 9, color: '#B5562F', fillOpacity: 0.8 }).addTo(map);
        }
    };

    map.on('click', (e) => setPoint(e.latlng));

    // Giữ lại điểm đã chọn khi form bị trả về do lỗi
    if (mapEl.dataset.lat && mapEl.dataset.lng) {
        setPoint(L.latLng(Number(mapEl.dataset.lat), Number(mapEl.dataset.lng)));
    }
}
