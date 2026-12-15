// GT 4.4.4 · Giữ đúng mục khi quay lại bằng trình duyệt.
const settings = document.querySelector('.settings');
const links = [...settings.querySelectorAll('nav a')];
const search = settings.querySelector('.settings__search');
const normalize = value => value.toLowerCase().normalize('NFD').replace(/\p{M}/gu, '').replaceAll('đ', 'd').trim();

function showPanel() {
    const selected = links.find(link => link.hash === location.hash) ??
        links.find(link => link.hash === '#' + settings.dataset.default);
    for (const link of links) {
        const active = link === selected;
        document.getElementById(link.hash.slice(1)).hidden = !active;
        if (active) link.setAttribute('aria-current', 'page');
        else link.removeAttribute('aria-current');
    }
    settings.querySelector('.settings__feedback').textContent = '';
}
function filterLinks() {
    for (const link of links) {
        link.hidden = !normalize(link.textContent + ' ' + link.dataset.keywords).includes(normalize(search.value));
    }
    settings.querySelector('nav p').hidden = links.some(link => !link.hidden);
}
for (const link of links) {
    link.addEventListener('click', event => {
        if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
        event.preventDefault();
        if (location.hash !== link.hash) history.pushState(null, '', link.hash);
        search.value = '';
        filterLinks();
        showPanel();
    });
}
search.addEventListener('input', filterLinks);
search.addEventListener('keydown', event => {
    if (event.key === 'Enter') links.find(link => !link.hidden)?.click();
});
window.addEventListener('popstate', showPanel);
showPanel();
