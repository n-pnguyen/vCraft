const gallery = document.querySelector('.product-detail__gallery');
const mainImage = gallery?.querySelector('[data-product-main]');

if (gallery && mainImage) {
    gallery.querySelectorAll('[data-product-image]').forEach((button) => {
        button.addEventListener('click', () => {
            mainImage.src = button.dataset.src;
            mainImage.srcset = button.dataset.srcset || '';
            mainImage.alt = button.dataset.alt || mainImage.alt;
            gallery.querySelectorAll('[data-product-image]').forEach((item) => {
                item.setAttribute('aria-pressed', String(item === button));
            });
        });
    });
}
