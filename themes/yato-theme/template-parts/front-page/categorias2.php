<section class="py-16 hd:py-0 container bg-gray-100/0">

    <div class="max-w-7xl mx-auto px-4 hd:px-8">

        <!-- ENCABEZADO ORIGINAL -->
        <div class="yato-products-heading">
            <h2 class="yato-products-title">
                Explora Nuestra Línea de
                <span class="yato-products-highlight">Productos</span>
            </h2>

            <div class="yato-products-bottom">
                CALIDAD · PRECISIÓN · RENDIMIENTO
            </div>
        </div>

        <?php
        $args = array(
            'taxonomy' => 'categoria_producto',
            'hide_empty' => false,
            'parent' => 0
        );

        $categories = get_terms($args);
        ?>

        <?php if (!is_wp_error($categories) && !empty($categories)): ?>

            <!-- CARRUSEL YATO 04 -->
            <div class="yato04-carousel">

                <div class="yato04-viewport">

                    <div class="yato04-stage">

                        <?php foreach ($categories as $category): ?>

                            <?php
                            $imagen = get_field(
                                'imagen',
                                'term_' . $category->term_id
                            );

                            $link = get_term_link($category);

                            if (is_wp_error($link)) {
                                continue;
                            }
                            ?>

                            <article class="yato04-card">

                                <!-- Marco verde curvo YATO 04 -->
                                <svg class="yato04-frame" viewBox="0 0 260 455"
                                     preserveAspectRatio="none" aria-hidden="true"
                                     focusable="false">
                                    <rect x="2" y="2" width="256" height="451"
                                          rx="15" pathLength="1000" />
                                </svg>

                                <h3 class="yato04-name">
                                    <?php echo esc_html($category->name); ?>
                                </h3>

                                <div class="yato04-rule"></div>

                                <div class="yato04-photo">

                                    <?php if (!empty($imagen['url'])): ?>

                                        <img
                                            src="<?php echo esc_url($imagen['url']); ?>"
                                            alt="<?php echo esc_attr($category->name); ?>"
                                            draggable="false"
                                        >

                                    <?php endif; ?>

                                </div>

                                <a
                                    href="<?php echo esc_url($link); ?>"
                                    class="yato04-cta"
                                >
                                    <span>EXPLORAR CATEGORÍA</span>
                                </a>

                            </article>

                        <?php endforeach; ?>

                    </div>

                </div>

                <!-- NAVEGACIÓN INFERIOR -->
                <div class="yato04-toolbar">

                    <button type="button"
                            class="yato04-nav yato04-prev"
                            aria-label="Categoría anterior">
                        &#8249;
                    </button>

                    <div class="yato04-dots"></div>

                    <button type="button"
                            class="yato04-nav yato04-next"
                            aria-label="Categoría siguiente">
                        &#8250;
                    </button>

                </div>

            </div>

        <?php endif; ?>

    </div>

</section>

<script>
(function () {

    function initYato04() {

        document.querySelectorAll('.yato04-carousel').forEach(root => {

            if (root.dataset.initialized) return;

            const view = root.querySelector('.yato04-viewport');
            const stage = root.querySelector('.yato04-stage');
            const dots = root.querySelector('.yato04-dots');
            const cards = [...root.querySelectorAll('.yato04-card')];

            const total = cards.length;

            if (!total) return;

            root.dataset.initialized = 'true';

            const reducedMotion = window.matchMedia(
                '(prefers-reduced-motion: reduce)'
            ).matches;

            let current = Math.min(2, total - 1);
            let ratio = 1;
            let hover = false;
            let start = null;
            let dx = 0;
            let dragged = false;
            let pointerId = null;
            let last = Date.now();
            let suppressUntil = 0;

            const indicators = cards.map((card, i) => {

                const dot = document.createElement('button');

                dot.type = 'button';
                dot.className = 'yato04-dot';

                dot.setAttribute(
                    'aria-label',
                    card.querySelector('.yato04-name').textContent.trim()
                );

                dot.addEventListener('click', () => {
                    current = i;
                    last = Date.now();
                    render();
                });

                dots.appendChild(dot);

                return dot;

            });

            function position(d) {

                const a = Math.abs(d);

                return Math.sign(d) * (
                    a <= 1
                        ? 287 * a
                        : 287 + 244 * (a - 1)
                );

            }

            function scale(d) {

                const a = Math.abs(d);

                return a <= 1
                    ? 1.13 - 0.19 * a
                    : Math.max(0.72, 0.94 - 0.15 * (a - 1));

            }

            function render(offset = 0, dragging = false) {

                cards.forEach((card, i) => {

                    const half = Math.floor(total / 2);

                    const d =
                        ((i - current + total + half) % total) - half;

                    const shift =
    ((d + offset + total / 2) % total + total)
    % total - total / 2;

                    const previous = Number(card.dataset.position);

                    const wrapped =
                        Number.isFinite(previous) &&
                        Math.abs(previous - shift) > total / 2;

                    card.style.transition =
                        dragging || wrapped ? 'none' : '';

                    card.style.transform =
                        'translate(-50%, -50%) ' +
                        'translateX(' + position(shift) + 'px) ' +
                        'scale(' + scale(shift) + ')';

                    card.dataset.position = shift;

                    card.style.zIndex =
                        100 - Math.round(Math.abs(shift) * 10);

                    const visible = Math.abs(shift) <= 2.4;

                    card.style.opacity = visible ? '1' : '0';

                    card.style.pointerEvents =
                        visible ? 'auto' : 'none';

                    card.querySelector('a').tabIndex =
                        visible ? 0 : -1;

                    card.setAttribute(
                        'aria-hidden',
                        visible ? 'false' : 'true'
                    );

                    card.classList.toggle('is-active', Math.abs(shift) < 0.5);

                    indicators[i].classList.toggle(
                        'is-active',
                        d === 0
                    );

                    indicators[i].setAttribute(
                        'aria-current',
                        d === 0 ? 'true' : 'false'
                    );

                    if (wrapped && !dragging) {
                        void card.offsetWidth;
                        card.style.transition = '';
                    }

                });

            }

            function resize() {

                const width = view.clientWidth;

                ratio = Math.min(1, width / 1320);

                // Mantiene un tamaño legible en celulares.
                if (width < 768) {
                    ratio = Math.max(0.82, ratio);
                }

                stage.style.transform =
                    'translateX(-50%) scale(' + ratio + ')';

                view.style.height = (565 * ratio) + 'px';

            }

            function move(step) {

                current = ((current + step) % total + total) % total;

                last = Date.now();

                render();

            }

            root.querySelector('.yato04-prev')
                .addEventListener('click', () => move(-1));

            root.querySelector('.yato04-next')
                .addEventListener('click', () => move(1));

            let clickTimer;

cards.forEach((card, i) => {

    card.addEventListener('click', event => {

        if (event.target.closest('a')) return;
        if (Date.now() < suppressUntil) return;

        clearTimeout(clickTimer);

        if (event.detail === 1) {

            clickTimer = setTimeout(() => {

                current = i;
                last = Date.now();

                render();

            }, 400);

        }

    });

    card.addEventListener('dblclick', event => {

        clearTimeout(clickTimer);

        if (Date.now() < suppressUntil) return;
        if (event.target.closest('a')) return;

        event.preventDefault();

        window.location.href =
            card.querySelector('.yato04-cta').href;

    });

});

            let startY = 0;

view.addEventListener('pointerenter', event => {
    if (event.pointerType === 'mouse') hover = true;
});

view.addEventListener('pointerleave', event => {
    if (event.pointerType === 'mouse') hover = false;
});

view.addEventListener('pointerdown', event => {

    if (!event.isPrimary || start !== null) return;
    if (event.pointerType === 'mouse' && event.button !== 0) return;

    clearTimeout(clickTimer);
    start = event.clientX;
    startY = event.clientY;
    pointerId = event.pointerId;
    dx = 0;
    dragged = false;
    last = Date.now();

    if (event.pointerType !== 'mouse') hover = false;

});

window.addEventListener('pointermove', event => {

    if (start === null || event.pointerId !== pointerId) return;

    dx = event.clientX - start;
    const dy = event.clientY - startY;

    if (!dragged && Math.abs(dy) > 10 &&
        Math.abs(dy) > Math.abs(dx)) {

        start = null;
        pointerId = null;
        last = Date.now();
        return;

    }

    if (!dragged && Math.abs(dx) > 6 &&
        Math.abs(dx) > Math.abs(dy)) {

        dragged = true;
        clearTimeout(clickTimer);
        view.classList.add('is-dragging');

    }

    if (dragged) {

        if (event.cancelable) event.preventDefault();

        const distance = dx / (287 * ratio);

const offset = event.pointerType === 'mouse'
    ? distance
    : Math.max(-1.3, Math.min(1.3, distance));

        render(offset, true);

    }

}, { passive: false });

function finish(event) {

    if (start === null || event.pointerId !== pointerId) return;

    const wasDragged = dragged;

    const threshold = event.pointerType === 'touch'
        ? 25 : 287 * ratio * 0.22;

    const distance = Math.abs(dx) / (287 * ratio);

const quantity = event.pointerType === 'mouse'
    ? Math.max(1, Math.round(distance))
    : 1;

const step = event.type === 'pointerup' &&
    wasDragged && Math.abs(dx) >= threshold
    ? (dx < 0 ? quantity : -quantity) : 0;

    if (wasDragged) suppressUntil = Date.now() + 350;

    start = null;
    pointerId = null;
    dragged = false;

    view.classList.remove('is-dragging');

    if (event.pointerType !== 'mouse') hover = false;

    last = Date.now();

    if (wasDragged) move(step);

}

window.addEventListener('pointerup', finish);
window.addEventListener('pointercancel', finish);

window.addEventListener('blur', () => {

    if (start !== null) {
        finish({ type: 'pointercancel', pointerId });
    }

    hover = false;

});

            // Evita abrir una categoría accidentalmente al arrastrar.
            view.addEventListener('click', event => {

                if (Date.now() < suppressUntil) {
                    event.preventDefault();
                    event.stopPropagation();
                }

            }, true);

            view.addEventListener('dragstart', event => {
                event.preventDefault();
            });

            root.classList.add('is-ready');

            resize();
            render();

            if ('ResizeObserver' in window) {
                new ResizeObserver(resize).observe(view);
            } else {
                window.addEventListener('resize', resize);
            }

            // MOVIMIENTO AUTOMÁTICO
            if (!reducedMotion && total > 1) {

                setInterval(() => {

                    if (
                        !hover &&
                        start === null &&
                        !document.hidden &&
                        !view.querySelector(':focus-visible') &&
                        Date.now() - last >= 3200
                    ) {
                        move(1);
                    }

                }, 200);

            }

        });

    }

    if (document.readyState === 'loading') {

        document.addEventListener(
            'DOMContentLoaded',
            initYato04
        );

    } else {

        initYato04();

    }

})();
</script>
