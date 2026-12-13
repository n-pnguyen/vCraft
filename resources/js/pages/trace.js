// GT 4.5: chia sẻ liên kết và hiện mốc khi cuộn đến.
const trace = document.querySelector('[data-share-url]');
trace?.querySelector('[data-share]')?.addEventListener('click', async () => {
    const status = trace.querySelector('[data-share-status]');
    const data = { title: trace.dataset.shareTitle, url: trace.dataset.shareUrl };
    try {
        if (navigator.share) await navigator.share(data);
        else if (navigator.clipboard) { await navigator.clipboard.writeText(data.url); status.textContent = 'Đã sao chép liên kết.'; }
        else status.textContent = `Liên kết: ${data.url}`;
    } catch (error) {
        if (error.name !== 'AbortError') status.textContent = `Liên kết: ${data.url}`;
    }
});
if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver((entries) => entries.forEach((entry) => {
        if (entry.isIntersecting) { entry.target.classList.add('is-visible'); observer.unobserve(entry.target); }
    }), { threshold: 0.1 });
    document.querySelectorAll('[data-reveal]').forEach((item) => observer.observe(item));
}
