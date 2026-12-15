import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

// GT 4.3: khi không lấy được vị trí, cho bản đồ tự chọn điểm đi.
const mapBox = document.querySelector('#workshop-map');
if (mapBox) {
    const point = mapBox.dataset.position.split(',').map(Number);
    const map = L.map(mapBox, {scrollWheelZoom: false}).setView(point, 16);
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(map);
    L.circleMarker(point, {radius: 9, fillOpacity: 1}).addTo(map);
    document.querySelector('#directions').addEventListener('click', event => {
        if (!navigator.geolocation || event.ctrlKey || event.metaKey) return;
        event.preventDefault();
        const target = new URL(event.currentTarget.href);
        navigator.geolocation.getCurrentPosition(({coords}) => {
            target.searchParams.set('origin', [coords.latitude, coords.longitude].join(','));
            location.assign(target);
        }, () => location.assign(target), {timeout: 6000});
    });
}

const dialog = document.querySelector('.gallery-dialog');
document.querySelectorAll('.showroom-gallery a').forEach(link => {
    link.addEventListener('click', event => {
        if (!dialog?.showModal) return;
        event.preventDefault();
        const photo = dialog.querySelector('img');
        photo.src = link.href;
        photo.alt = link.querySelector('img').alt;
        dialog.showModal();
    });
});
dialog?.addEventListener('click', event => {
    if (event.target === dialog) dialog.close();
});
