<section class="py-16 hd:py-0 container bg-gray-100/0 yato-products-section">
    <style>
/* =========================================
   YATO - CARRUSEL ESCALONADO DISEÑO 04
   ========================================= */

.yato04-carousel {
    --yato04-green: #16803d;
    width: 100%;
    padding: 16px 0;
    font-family: Outfit, sans-serif;
}

.yato04-carousel * {
    box-sizing: border-box;
}

/* CONTENEDOR DEL CARRUSEL */

.yato04-viewport {
    position: relative;
    width: 100%;
    overflow: hidden;
    touch-action: pan-y;
    cursor: grab;
    user-select: none;
}

.yato04-stage {
    display: flex;
    align-items: center;
    gap: 30px;
    overflow-x: auto;
}

.yato04-carousel.is-ready .yato04-stage {
    position: absolute;
    width: 1368px;
    height: 565px;
    left: 50%;
    top: 0;
    display: block;
    overflow: visible;
    transform-origin: top center;
}

.yato04-viewport.is-dragging,
.yato04-viewport.is-dragging * {
    cursor: grabbing !important;
}

/* YATO - tarjetas industriales diagonales */
.yato04-card {
    position: relative;
    width: 270px;
    height: 435px;
    flex-shrink: 0;
    padding: 0;
    background: linear-gradient(180deg, #fff 0%, #e0f0e5 100%);
    border: 0;
    border-radius: 0;
    clip-path: polygon(0 0, calc(100% - 30px) 0, 100% 30px, 100% 100%, 0 100%);
    display: flex;
    flex-direction: column;
    overflow: hidden;
    cursor: grab;
    box-shadow: none;
    transition: transform 1.1s cubic-bezier(.22,.7,.25,1), opacity .65s ease;
}
.yato04-carousel.is-ready .yato04-card { position: absolute; top: 50%; left: 50%; }
.yato04-card::after {
    content: "";
    position: absolute;
    inset: 0;
    z-index: 1;
    pointer-events: none;
    background: #16803d;
    clip-path: polygon(0 100%, 0 0, calc(100% - 30px) 0, 100% 30px, 100% 100%, calc(100% - 2px) 100%, calc(100% - 2px) 30.8px, calc(100% - 30.8px) 2px, 2px 2px, 2px 100%);
}
.yato04-photo { flex: 1; min-height: 0; display: flex; align-items: center; justify-content: center; padding: 18px 12px; overflow: hidden; }
.yato04-photo img { display: block; width: 100%; height: 100%; object-fit: contain; pointer-events: none; transition: transform .5s ease; }
.yato04-viewport:not(.is-dragging) .yato04-card:hover img { transform: scale(1.04); }
.yato04-card .yato04-cta { position: relative; z-index: 2; display: flex; align-items: center; justify-content: space-between; gap: 8px; min-height: 48px; padding: 8px 15px; background: #16803d; color: #fff !important; text-decoration: none !important; flex-shrink: 0; }
.yato04-card .yato04-name { font-family: Outfit, sans-serif !important; font-size: 18px !important; font-weight: 500 !important; line-height: 1.15; color: #fff !important; margin: 0; overflow-wrap: anywhere; }
.yato04-cta svg { width: 20px; height: 20px; flex-shrink: 0; transition: transform .25s ease; }
.yato04-cta:hover svg, .yato04-cta:focus-visible svg, .yato04-cta:active svg { transform: translate(3px, -3px); }
@media (prefers-reduced-motion: reduce) { .yato04-cta svg { transition: none; } .yato04-cta:hover svg, .yato04-cta:focus-visible svg, .yato04-cta:active svg { transform: none; } }
.yato04-cta:focus-visible { outline: 2px solid white; outline-offset: -4px; }

/* NAVEGACIÓN INFERIOR */

.yato04-toolbar {

    display: none;

    align-items: center;
    justify-content: center;

    gap: 12px;
    padding: 12px 0;

}

.yato04-carousel.is-ready .yato04-toolbar {
    display: flex;
}

.yato04-toolbar > button {

    width: 32px;
    height: 32px;

    padding: 0;

    display: flex;
    align-items: center;
    justify-content: center;

    border: 1px solid #c5d6c9;
    border-radius: 50%;

    background: #ffffff;
    color: var(--yato04-green);

    position: relative;
    flex: 0 0 32px;
    box-sizing: border-box;
    font-size: 0 !important;
    line-height: 0;

    cursor: pointer;

    transition:
        background .3s ease,
        color .3s ease;

}
.yato04-toolbar > button::before {
    content: "";
    position: absolute;
    inset: 0;
    margin: auto;
    width: 10px;
    height: 12px;
    background: currentColor;
    clip-path: polygon(42% 10%, 82% 50%, 42% 90%, 25% 77%, 53% 50%, 25% 23%);
}
.yato04-toolbar > .yato04-prev::before { transform: rotate(180deg); }

.yato04-toolbar > button:hover {

    background: var(--yato04-green);
    color: #ffffff;

}

.yato04-dots {

    display: flex;
    align-items: center;
    justify-content: center;

    flex-wrap: wrap;
    gap: 5px;

}

.yato04-dot {

    display: block;

    width: 6px;
    height: 6px;

    border: 0;
    padding: 0;

    border-radius: 10px;

    background: #c8d9cc;

    cursor: pointer;

    transition:
        width .5s ease,
        background .5s ease;

}

.yato04-dot.is-active {

    width: 21px;
    background: var(--yato04-green);

}

/* ACCESIBILIDAD */

@media (prefers-reduced-motion: reduce) {

    .yato04-carousel *,
    .yato04-carousel *::before,
    .yato04-carousel *::after {
        transition: none !important;
        animation: none !important;
    }

}

/* =====================================
   YATO - TITULO PRODUCTOS
   ===================================== */

.yato-products-heading {
    text-align: center;
    padding: 0px 8px;
    margin: 0 auto 0px;
    font-family: Arial, sans-serif;
    container-type: inline-size;
}

/* TEXTO SUPERIOR */

.yato-products-heading .yato-products-top {
    font-family: Arial, sans-serif !important;
    font-size: 14px !important;
    font-weight: 600 !important;
    letter-spacing: 4px;
    color: #16803d;
    margin-bottom: 10px;
    line-height: 2;
}

/* TITULO PRINCIPAL */

.yato-products-heading .yato-products-title {
    font-family: Arial, sans-serif !important;
    font-size: min(32px, 5.2cqw) !important;
    font-weight: 700 !important;
    letter-spacing: -0.8px !important;
    color: #17251b !important;
    line-height: 1.3 !important;
    white-space: nowrap;
    margin: 0;
    padding: 0;
}

/* RECUADRO VERDE DE PRODUCTOS */

.yato-products-title .yato-products-highlight {
    display: inline-block;
    font-family: inherit !important;
    font-size: inherit !important;
    font-weight: inherit !important;
    letter-spacing: inherit !important;
    line-height: inherit !important;
    vertical-align: baseline;

    color: #ffffff !important;
    padding: 4px 8px;
    border-radius: 5px;

    background: linear-gradient(
        110deg,
        #16803d 35%,
        #39b866 48%,
        #16803d 62%
    );

    background-size: 300% 100%;

    box-shadow: 0 0 18px 2px
        rgba(22, 128, 61, 0.38);

    animation: yato-products-shine
        6.5s linear infinite;
}

/* TEXTO INFERIOR */

.yato-products-heading .yato-products-bottom {
    font-family: Arial, sans-serif !important;
    font-size: 13px !important;
    font-weight: 400 !important;
    letter-spacing: 2.4px;
    color: #647168;
    margin-top: 10px;
    line-height: 2;
}

/* ANIMACION DEL RECUADRO */

@keyframes yato-products-shine {
    from {
        background-position: 180% 0;
    }

    to {
        background-position: -180% 0;
    }
}

/* ADAPTACION PARA CELULARES */

@media (max-width: 600px) {

    .yato-products-heading {
        padding: 13px 4px;
        margin-bottom: 18px;
    }

    .yato-products-heading .yato-products-title {
        letter-spacing: -0.4px !important;
    }

    .yato-products-title .yato-products-highlight {
        padding: 3px 5px;
    }

    .yato-products-heading .yato-products-top {
        font-size: 9px !important;
        letter-spacing: 2px;
    }

    .yato-products-heading .yato-products-bottom {
        font-size: 8px !important;
        letter-spacing: 1.5px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .yato-products-title .yato-products-highlight {
        animation: none;
    }
}
/* Reducir espacio superior del carrusel */
.categories-slider {
    padding-top: 5px !important;
    margin-top: 0 !important;
}
/* YATO - Espacio despues de distribuidores */

section:has(> .yato-distributor-heading) + * {
    padding-top: 20px !important;
    margin-top: 0 !important;
}
/* YATO - TAMAÑO DEL TÍTULO EN CELULARES */

@media (max-width: 768px) {

    .yato-products-heading .yato-products-title {
        font-size: clamp(10px, 5.2cqw, 24px) !important;
        white-space: nowrap !important;
    }

    .yato-products-heading .yato-products-highlight {
        font-size: inherit !important;
    }

    .yato-products-heading .yato-products-bottom {
        font-size: 12px !important;
        letter-spacing: 1.5px;
    }

}
.yato-products-heading { padding-top: 40px !important; }
@media (max-width: 768px) { .yato-products-heading { padding-top: 25px !important; } }
        .yato-products-section,
        .yato-products-section * {
            font-family: 'Outfit', sans-serif !important;
        }
        .yato-products-section .yato-products-heading .yato-products-title {
            font-family: 'Outfit', sans-serif !important;
            font-size: 36px !important;
            font-weight: 400 !important;
        }
        .yato-products-section .yato-products-highlight {
            font-size: inherit !important;
            font-weight: inherit !important;
            background: repeating-linear-gradient(110deg, #16803d 0%, #39b866 50%, #16803d 100%) !important;
            background-size: 200% 100% !important;
            background-repeat: repeat-x !important;
            animation: yato-implementos-continuous 6.5s linear infinite !important;
        }
        @keyframes yato-implementos-continuous {
            from { background-position: 0 0; }
            to { background-position: -200% 0; }
        }
        @media (prefers-reduced-motion: reduce) {
            .yato-products-section .yato-products-highlight {
                animation: none !important;
            }
        }
        @media (max-width: 767px) {
            .yato-products-section .yato-products-heading .yato-products-title {
                font-size: min(23px, 4.5cqw) !important;
                white-space: nowrap !important;
                text-align: center;
            }
        }
    </style>

    <div class="max-w-7xl mx-auto px-4 hd:px-8">

        <div class="yato-products-heading">
            <h2 class="yato-products-title">
                Explora Nuestra Línea de
                <span class="yato-products-highlight">Implementos</span>
            </h2>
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
                                    <span class="yato04-name"><?php echo esc_html($category->name); ?></span>
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 19L19 5M5 5h14v14"/></svg>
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
                        ? 299 * a
                        : 299 + 256 * (a - 1)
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

                ratio = Math.min(1, width / 1368);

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

        const distance = dx / (299 * ratio);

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
        ? 25 : 299 * ratio * 0.22;

    const distance = Math.abs(dx) / (299 * ratio);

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
