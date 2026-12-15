// GT 4.5: bỏ kết quả cũ khi đổi từ khóa.
const box = document.querySelector('[data-suggest]');
const output = box.querySelector('.search-box__results');
let timer, pending;
function clear() {
    clearTimeout(timer);
    pending?.abort();
    output.replaceChildren();
}
box.addEventListener('input', () => {
    clear();
    const query = box.elements.q.value.trim();
    if (!query) return;
    timer = setTimeout(async () => {
        pending = new AbortController();
        const params = new URLSearchParams({q: query, loai: box.elements.loai.value});
        try {
            const response = await fetch(box.dataset.suggest + '?' + params, {
                signal: pending.signal,
                headers: {'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content}
            });
            if (!response.ok) throw new Error();
            const {data} = await response.json();
            for (const item of data) {
                const link = document.createElement('a');
                link.href = item.url;
                link.textContent = item.name;
                output.append(link);
            }
            if (!data.length) output.textContent = 'Chưa có kết quả phù hợp.';
        } catch (error) {
            if (error.name !== 'AbortError') output.textContent = 'Nhấn Tìm để xem kết quả.';
        }
    }, 300);
});
box.addEventListener('keydown', event => { if (event.key === 'Escape') clear(); });
document.addEventListener('click', event => { if (!box.contains(event.target)) clear(); });
