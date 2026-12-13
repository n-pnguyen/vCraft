// GT 4.4.4 · Hiệu ứng chỉ hoạt động khi thiết bị và người dùng cho phép.
export function setupEffects(site) {
    const root = document.documentElement;
    const motion = matchMedia('(prefers-reduced-motion: no-preference)');
    const desktop = matchMedia('(min-width: 800px) and (hover: hover) and (pointer: fine)');
    const layer = site.querySelector('.glaze');
    if (!layer) return;

    let controller, reveal;
    function refresh() {
        controller?.abort();
        reveal?.disconnect();
        controller = new AbortController();
        const {signal} = controller;
        const enabled = motion.matches && root.dataset.motion !== 'off';
        const glaze = setupGlaze(layer, signal, enabled && desktop.matches);
        if (!enabled) return;

        if ('IntersectionObserver' in window) {
            reveal = new IntersectionObserver(entries => {
                let order = 0;
                for (const {target, isIntersecting} of entries) {
                    if (!isIntersecting) continue;
                    target.style.setProperty('--enter-delay', Math.min(order++, 4) * 65 + 'ms');
                    target.classList.add('page-reveal');
                    reveal.unobserve(target);
                }
            });
            site.querySelectorAll('.home-story, .home-section, .home-map__intro, .showroom-gallery, .news-grid .card, .product-card, .workshop-card').forEach(node => {
                if (!node.classList.contains('page-reveal') && node.getBoundingClientRect().top >= innerHeight) reveal.observe(node);
            });
        }
        if (!desktop.matches) return;
        if (root.dataset.glow === 'off') return;
        followPointer(site, signal, glaze);

        site.addEventListener('click', event => {
            if (!event.detail || event.target.closest('input, textarea, select, img, .village-hero, .leaflet-container, [contenteditable]')) return;
            const ring = document.createElement('span');
            ring.className = 'clay-ring';
            ring.setAttribute('aria-hidden', 'true');
            ring.style.left = event.clientX + 'px';
            ring.style.top = event.clientY + 'px';
            layer.append(ring);
            setTimeout(() => ring.remove(), 1100);
        }, {signal});
    }
    motion.addEventListener('change', refresh);
    desktop.addEventListener('change', refresh);
    new MutationObserver(refresh).observe(root, {attributeFilter: ['data-motion', 'data-glow', 'data-theme']});
    refresh();
}

function followPointer(site, signal, glaze) {
    let frame, card;
    function clearCard() {
        card?.style.removeProperty('--tilt-x');
        card?.style.removeProperty('--tilt-y');
        card?.style.removeProperty('--shine-x');
        card?.style.removeProperty('--shine-y');
        card = null;
    }
    function reset() {
        cancelAnimationFrame(frame);
        frame = null;

        clearCard();
    }
    site.addEventListener('pointermove', event => {
        if (event.pointerType === 'touch' || frame) return;
        frame = requestAnimationFrame(() => {
            frame = null;
            const {clientX, clientY, target} = event;
            if (target.closest('img, .village-hero, .leaflet-container, input, textarea, select')) return reset();
            glaze(clientX, clientY);
            const next = target.closest('.product-card, .workshop-card');
            if (card !== next) clearCard();
            card = next;
            if (card) {
                const rect = card.getBoundingClientRect();
                card.style.setProperty('--shine-x', clientX - rect.left + 'px');
                card.style.setProperty('--shine-y', clientY - rect.top + 'px');
                card.style.setProperty('--tilt-x', (0.5 - (clientY - rect.top) / rect.height) * 5 + 'deg');
                card.style.setProperty('--tilt-y', ((clientX - rect.left) / rect.width - 0.5) * 6 + 'deg');
            }


        });
    }, {signal, passive: true});
    site.addEventListener('pointerleave', reset, {signal});
    window.addEventListener('blur', reset, {signal});
    window.addEventListener('scroll', reset, {signal, passive: true});
    signal.addEventListener('abort', reset);
}


// Ô hoa văn lặp liền mép. Vẽ một lần cho mỗi chế độ màu.
function potteryTile(dark) {
    const tile = document.createElement('canvas');
    tile.width = 480;
    tile.height = 384;
    const pen = tile.getContext('2d');
    pen.scale(2, 2);
    pen.strokeStyle = dark ? '#ffcc84' : '#825030';
    pen.lineWidth = 1.15;
    pen.lineJoin = 'round';
    const flower = new Path2D(
        'M0 0 C-16 -13 -12 -29 0 -43 C12 -29 16 -13 0 0 Z ' +
        'M0 0 C-24 -2 -25 -19 -31 -30 Q-17 -30 -10 -20 ' +
        'M0 0 C-20 5 -35 -1 -46 -16 Q-33 -19 -23 -14 ' +
        'M-4 6 Q-27 14 -42 4 Q-54 -4 -63 3 ' +
        'M0 -6 Q-4 -19 0 -30'
    );
    for (let row = 0; row < 3; row++) {
        for (let col = -1; col <= 1; col++) {
            pen.save();
            pen.translate(60 + 120 * (row % 2) + col * 240, 58 + row * 96);
            pen.stroke(flower);
            pen.scale(-1, 1);
            pen.stroke(flower);
            pen.restore();
        }
    }
    pen.globalAlpha = .66;
    for (let y = 0; y < 192; y += 96) {
        for (let x = 0; x < 240; x += 60) {
            for (const offset of [74, 79, 84]) {
                pen.beginPath();
                pen.moveTo(x, y + offset);
                pen.bezierCurveTo(x + 20, y + offset - 13, x + 40, y + offset + 13, x + 60, y + offset);
                pen.stroke();
            }
        }
    }
    return tile;
}

function setupGlaze(layer, signal, enabled) {
    const dark = document.documentElement.dataset.theme === 'dark';
    const tile = potteryTile(dark);
    const base = layer.querySelector('.glaze__base');
    const wash = layer.querySelector('.glaze__wash');
    const ctx = wash.getContext('2d');
    const ink = base.getContext('2d');
    const pattern = ctx.createPattern(tile, 'repeat');
    pattern.setTransform(new DOMMatrix().scale(.5));
    const drops = [];
    let frame;

    function resize() {
        const scale = Math.min(devicePixelRatio, 1.5);
        const {clientWidth: w, clientHeight: h} = layer;
        for (const canvas of [base, wash]) {
            canvas.width = Math.round(w * scale);
            canvas.height = Math.round(h * scale);
            canvas.getContext('2d').setTransform(scale, 0, 0, scale, 0, 0);
        }
        ink.fillStyle = pattern;
        ink.fillRect(0, 0, w, h);
        // Hạt mịn cố định, không nhấp nháy theo khung hình.
        ink.fillStyle = dark ? '#ffdfb2' : '#57351c';
        for (let i = 0; i < w * h / 44; i++) {
            ink.fillRect(Math.random() * w, Math.random() * h, 1, 1);
        }
    }

    function paint(now) {
        frame = null;
        ctx.clearRect(0, 0, wash.width, wash.height);
        while (drops.length && now - drops[0].time >= 1450) drops.shift();
        if (!drops.length) return;
        for (const drop of drops) {
            const age = Math.max(0, now - drop.time) / 1450;
            const radius = 76 + Math.sqrt(age) * 106;
            ctx.save();
            ctx.translate(drop.x, drop.y);
            ctx.rotate(drop.angle);
            ctx.scale(1.22, .86);
            const color = ctx.createRadialGradient(-12, 0, 0, 0, 0, radius);
            color.addColorStop(0, drop.tint);
            color.addColorStop(.62, drop.tint + '88');
            color.addColorStop(1, drop.tint + '00');
            ctx.globalAlpha = .115 * (1 - age) ** 2;
            ctx.fillStyle = color;
            ctx.fillRect(-radius, -radius, radius * 2, radius * 2);
            ctx.restore();
        }
        // Chỉ làm rõ hoa văn ở phần nền đã có men.
        ctx.globalCompositeOperation = 'source-atop';
        ctx.fillStyle = pattern;
        ctx.fillRect(0, 0, wash.width, wash.height);
        ctx.globalCompositeOperation = 'source-over';
        frame = requestAnimationFrame(paint);
    }

    resize();
    const observer = new ResizeObserver(resize);
    observer.observe(layer);
    signal.addEventListener('abort', () => {
        observer.disconnect();
        cancelAnimationFrame(frame);
        ctx.clearRect(0, 0, wash.width, wash.height);
    });
    if (!enabled) return;
    return (x, y) => {
        const last = drops.at(-1);
        const time = performance.now();
        if (last && time - last.time < 55 && Math.hypot(x - last.x, y - last.y) < 26) return;
        const jade = Math.sin(time / 460) > 0;
        const tint = dark ? (jade ? '#65b4a1' : '#ce8341') : (jade ? '#589f90' : '#d47e48');
        drops.push({x, y, time, tint, angle: time / 700});
        if (drops.length > 18) drops.shift();
        if (!frame) frame = requestAnimationFrame(paint);
    };
}
