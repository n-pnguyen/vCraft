import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

const mapElement = document.getElementById('location-map');

if (mapElement) {
    const latitude = document.getElementById('latitude');
    const longitude = document.getElementById('longitude');
    const status = document.getElementById('location-text');
    const bounds = L.latLngBounds(JSON.parse(mapElement.dataset.bounds));
    const map = L.map(mapElement, { maxBounds: bounds.pad(0.5) }).fitBounds(bounds);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap',
    }).addTo(map);
    L.rectangle(bounds, { color: '#1F4E8C', weight: 1, fillOpacity: 0.05 }).addTo(map);

    let marker;
    const setPoint = (point) => {
        if (!bounds.contains(point)) {
            status.textContent = 'Vị trí phải nằm trong khu vực làng Bát Tràng.';
            return;
        }

        const lat = point.lat.toFixed(7);
        const lng = point.lng.toFixed(7);
        latitude.value = lat;
        longitude.value = lng;
        status.textContent = `Đã chọn: ${lat}, ${lng}`;

        if (marker) marker.setLatLng(point);
        else marker = L.circleMarker(point, { radius: 9, color: '#B5562F', fillOpacity: 0.8 }).addTo(map);
    };

    map.on('click', ({ latlng }) => setPoint(latlng));
    if (mapElement.dataset.lat && mapElement.dataset.lng) {
        setPoint(L.latLng(Number(mapElement.dataset.lat), Number(mapElement.dataset.lng)));
    }
}

document.querySelector('[data-image-upload]')?.addEventListener('images:stored', () => window.location.reload());
