<?php
/* =========================================
   YATO REPUESTOS — DISEÑO 53-I6
   ========================================= */

$args = array(
    'taxonomy'   => 'categoria_producto',
    'orderby'    => 'name',
    'order'      => 'ASC',
    'hide_empty' => false,
    'parent'     => 0
);

$parent_categories = get_terms($args);
$all_subcategories = array();

if (!is_wp_error($parent_categories)) {

    foreach ($parent_categories as $parent) {

        $args['parent'] = $parent->term_id;
        $subcategories = get_terms($args);

        if (!is_wp_error($subcategories) && !empty($subcategories)) {

            foreach ($subcategories as $subcat) {
                $all_subcategories[] = $subcat;
            }

        }
    }
}

$default_image = get_template_directory_uri()
    . '/assets/img/default-category.jpg';
?>

<!-- CARRUSEL YATO 53-I6 -->

<div class="yato53-carousel">

    <div class="yato53-stage">

        <?php foreach ($all_subcategories as $subcategory): ?>

            <?php
            $category_image = get_field(
                'imagen',
                'categoria_producto_' . $subcategory->term_id
            );

            $image_url = $default_image;

            if (is_array($category_image) && !empty($category_image['url'])) {

                $image_url = $category_image['url'];

            } elseif (is_numeric($category_image)) {

                $image_url = wp_get_attachment_image_url(
                    (int) $category_image,
                    'large'
                ) ?: $default_image;

            } elseif (is_string($category_image) && !empty($category_image)) {

                $image_url = $category_image;

            }

            $category_link = get_term_link($subcategory);

            if (is_wp_error($category_link)) {
                continue;
            }

            $category_name = preg_replace(
                '/^repuestos\s+(?:para|de)\s+/iu',
                '',
                $subcategory->name
            );
            ?>

            <article class="yato53-tile">

                <a class="yato53-link"
                   href="<?php echo esc_url($category_link); ?>"
                   aria-label="<?php echo esc_attr($subcategory->name); ?>">

                    <!-- RECUADRO DIAGONAL -->
                    <div class="yato53-art">

                        <img
                            src="<?php echo esc_url($image_url); ?>"
                            alt="<?php echo esc_attr($subcategory->name); ?>"
                            draggable="false"
                            loading="eager"
                            data-fallback="<?php echo esc_url($default_image); ?>"
                            onerror="this.onerror=null;this.src=this.dataset.fallback;"
                        >

                    </div>

                    <!-- TÍTULO DINÁMICO -->
                    <div class="yato53-name">

                        <div class="yato53-words">

                            <span class="yato53-prefix">
                                REPUESTOS PARA
                            </span>

                            <h3>
                                <?php echo esc_html($category_name); ?>
                            </h3>

                        </div>

                    </div>

                </a>

            </article>

        <?php endforeach; ?>

        <?php if (empty($all_subcategories)): ?>

            <p class="yato53-empty">
                Próximamente
            </p>

        <?php endif; ?>

    </div>

    <!-- NAVEGACIÓN -->

    <div class="yato53-toolbar">

        <button type="button"
                class="yato53-prev"
                aria-label="Repuesto anterior">
            &#8249;
        </button>

        <div class="yato53-dots"></div>

        <button type="button"
                class="yato53-next"
                aria-label="Repuesto siguiente">
            &#8250;
        </button>

    </div>

</div>

<style>

/* =========================================
   01. CONFIGURACIÓN GENERAL
   ========================================= */

.yato53-carousel {

    --yato53-green: #16803d;
    --yato53-light: #35b762;
    --yato53-dark: #10452a;
    --yato53-inactive: #e5eee6;

    --yato53-duration: 1.15s;
    --yato53-ease: cubic-bezier(.22,.7,.25,1);

    --yato53-image-height: 200px;
    --yato53-title-size: 21px;

    width: 100%;
    padding: 10px 0;
    font-family: Arial, sans-serif;
    background: #ffffff;

}

.yato53-carousel *,
.yato53-carousel *::before,
.yato53-carousel *::after {
    box-sizing: border-box;
}

/* =========================================
   02. ESCENARIO DEL CARRUSEL
   ========================================= */

.yato53-stage {

    position: relative;
    width: 100%;
    display: flex;
    flex-wrap: wrap;
    gap: 11px;
    justify-content: center;

    background: #ffffff;
    overflow: hidden;
    isolation: isolate;

    touch-action: pan-y;
    user-select: none;
    cursor: grab;

}

.yato53-carousel.is-ready .yato53-stage {
    display: block;
    height: 365px;
}

.yato53-stage.is-dragging {
    cursor: grabbing;
}

.yato53-tile {

    position: relative;
    width: 200px;
    height: 305px;

    backface-visibility: hidden;
    -webkit-backface-visibility: hidden;

    will-change: transform;

    transition:
        transform var(--yato53-duration)
        var(--yato53-ease);

}

.yato53-carousel.is-ready .yato53-tile {

    position: absolute;
    left: 50%;
    top: 50%;

}

.yato53-link {

    display: block;
    width: 100%;
    height: 100%;

    color: #173e28;
    text-decoration: none !important;

}

.yato53-link:hover {
    color: #173e28;
    text-decoration: none !important;
}

/* =========================================
   03. RECUADROS DIAGONALES
   ========================================= */

.yato53-art {

    position: relative;
    isolation: isolate;

    width: 100%;
    height: var(--yato53-image-height);

    display: flex;
    align-items: center;
    justify-content: center;

}

.yato53-art::before,
.yato53-art::after {

    content: "";
    position: absolute;
    inset: 0;

    transition:
        clip-path var(--yato53-duration)
        var(--yato53-ease);

}

/* Fondo de los recuadros laterales */

.yato53-art::before {

    background: var(--yato53-inactive);

    clip-path: polygon(
        0 15%,
        100% 0,
        100% 85%,
        0 100%
    );

    z-index: -2;

}

/* INVERTIR POSICIONES 1 Y 5 */

.yato53-tile[data-position="-2"] .yato53-art::before,
.yato53-tile[data-position="2"] .yato53-art::before {

    clip-path: polygon(
        0 0,
        100% 15%,
        100% 100%,
        0 85%
    );

}

/* Inclinación del recuadro central */

.yato53-tile.is-active .yato53-art::before {

    clip-path: polygon(
        0 0,
        100% 12%,
        100% 100%,
        0 88%
    );

}

/* Barrido verde progresivo */

.yato53-art::after {

    background: linear-gradient(
        135deg,
        var(--yato53-light),
        var(--yato53-dark)
    );

    clip-path: polygon(
        0 15%,
        0 15%,
        0 100%,
        0 100%
    );

    z-index: -1;

}

.yato53-tile.is-active .yato53-art::after {

    clip-path: polygon(
        0 0,
        100% 12%,
        100% 100%,
        0 88%
    );

}

/* =========================================
   04. IMÁGENES ORIGINALES DE WORDPRESS
   ========================================= */

.yato53-art img {

    display: block;

    width: 84%;
    height: 85%;

    max-width: calc(100% - 8px);
    max-height: 100%;

    object-fit: contain;
    object-position: center;

    filter: drop-shadow(4px 8px 4px rgba(0,0,0,.18));

	backface-visibility: hidden;
	-webkit-backface-visibility: hidden;
	will-change: transform;

	pointer-events: none;
	user-select: none;

    transition:
        transform var(--yato53-duration)
        var(--yato53-ease);

}

.yato53-tile.is-active .yato53-art img {
    transform: scale(1.08);
}

/* =========================================
   05. TÍTULOS DINÁMICOS
   ========================================= */

.yato53-name {

    position: relative;

    width: 100%;
    height: 100px;

    margin-top: 9px;
    padding: 7px 0;

}

.yato53-words {

    position: absolute;

    left: 50%;
    width: max-content;
    max-width: 100%;

    transform: translateX(-50%);

    text-align: center;

    transition:
        left var(--yato53-duration) var(--yato53-ease),
        transform var(--yato53-duration) var(--yato53-ease);

}

/* El título se desplaza hacia la izquierda */

.yato53-tile.is-active .yato53-words {

    left: 8px;

    max-width: calc(100% - 8px);

    transform: translateX(0);

    text-align: left;

}

.yato53-prefix {

    display: block;

    font-size: 13px;
    font-weight: 400;
    letter-spacing: .5px;

    margin-bottom: 5px;

    color: #173e28;

}

.yato53-words h3 {

    margin: 0 !important;
    padding: 0 !important;

    font-family: Arial, sans-serif;
    font-size: var(--yato53-title-size);
    font-weight: 800;
    line-height: 1.15;

    text-transform: uppercase;
    overflow-wrap: anywhere;

    color: #173e28;

}

/* =========================================
   06. LÍNEA VERTICAL ADAPTATIVA
   ========================================= */

.yato53-words {
    padding-top: 5px;
    padding-bottom: 5px;
}

.yato53-words::before {

    content: "";
    position: absolute;

    left: -8px;
    top: 0;
    bottom: 0;

    width: 2px;
    border-radius: 2px;

    background: var(--yato53-green);

    transform: scaleY(0);
    transform-origin: top;

    transition:
        transform var(--yato53-duration)
        var(--yato53-ease);

}

.yato53-tile.is-active .yato53-words::before {
    transform: scaleY(1);
}

@media (max-width: 767px) {

    .yato53-words::before {
        left: -5px;
    }

}

@media (prefers-reduced-motion: reduce) {

    .yato53-words::before {
        transition: none !important;
    }

}

/* =========================================
   07. LÍNEA HORIZONTAL PEGADA AL TÍTULO
   ========================================= */

.yato53-words::after {

    content: "";
    display: block;

    margin-top: 4px;

    width: 0;
    height: 2px;

    border-radius: 3px;

    background: var(--yato53-green);

    transition:
        width var(--yato53-duration)
        var(--yato53-ease);

}

.yato53-tile.is-active .yato53-words::after {
    width: 70%;
}

/* =========================================
   08. NAVEGACIÓN INFERIOR
   ========================================= */

.yato53-toolbar {

    display: none;

    align-items: center;
    justify-content: center;

    gap: 12px;
    padding: 12px 0;

}

.yato53-carousel.is-ready .yato53-toolbar {
    display: flex;
}

.yato53-toolbar > button {

    width: 32px;
    height: 32px;

    padding: 0;

    display: flex;
    align-items: center;
    justify-content: center;

    border: 1px solid #c5d6c9;
    border-radius: 50%;

    background: #ffffff;
    color: var(--yato53-green);

    font-size: 24px;
    line-height: 1;

    cursor: pointer;

    transition:
        background .3s ease,
        color .3s ease;

}

.yato53-toolbar > button:hover {

    background: var(--yato53-green);
    color: #ffffff;

}

.yato53-dots {

    display: flex;
    align-items: center;
    justify-content: center;

    flex-wrap: wrap;
    gap: 5px;

}

.yato53-dot {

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

.yato53-dot.is-active {

    width: 21px;
    background: var(--yato53-green);

}

/* =========================================
   09. ADAPTACIÓN A TABLETS
   ========================================= */

@media (max-width: 1023px) {

    .yato53-carousel {

        --yato53-image-height: 180px;
        --yato53-title-size: 14px;

    }

    .yato53-tile {
        height: 260px;
    }

    .yato53-carousel.is-ready .yato53-stage {
        height: 310px;
    }

}

/* =========================================
   10. ADAPTACIÓN A CELULARES
   ========================================= */

@media (max-width: 767px) {

    .yato53-carousel {

        --yato53-image-height: 155px;
        --yato53-title-size: 12px;

    }

    .yato53-carousel.is-ready .yato53-stage {
        height: 270px;
    }

    .yato53-tile {
        height: 230px;
    }

    .yato53-prefix {
        font-size: 8px;
        letter-spacing: 0;
    }

    .yato53-name {
        height: 65px;
        margin-top: 6px;
    }

    .yato53-tile.is-active .yato53-words {
        left: 5px;
        max-width: calc(100% - 5px);
    }

}

@media (prefers-reduced-motion: reduce) {

    .yato53-tile,
    .yato53-art::before,
    .yato53-art::after,
    .yato53-art img,
    .yato53-words,
    .yato53-name::before,
    .yato53-words::after {

        transition: none !important;

    }

}

</style>

<script>

(function () {

    function initYato53() {

        document.querySelectorAll('.yato53-carousel')
            .forEach(root => {

                if (root.dataset.initialized) return;

                const stage = root.querySelector('.yato53-stage');
                const cards = [...root.querySelectorAll('.yato53-tile')];
                const dotsContainer = root.querySelector('.yato53-dots');

                const total = cards.length;

                if (!total) return;

                root.dataset.initialized = 'true';

                /* =================================
                   CONFIGURACIÓN CONFIRMADA 53-I6
                   ================================= */

                const GAP = 11;
                const CENTER_SCALE = 1.10;
                const SIDE_SCALE = 0.94;
                const AUTOPLAY = 5200;

                const reducedMotion = window.matchMedia(
                    '(prefers-reduced-motion: reduce)'
                ).matches;

                let current = Math.min(2, total - 1);
                let last = Date.now();
                let dragFrame = 0;
                let pendingOffset = 0;

                let startX = null;
                let startY = 0;
                let pointerId = null;

                let dx = 0;
                let dragged = false;
                let suppressUntil = 0;

                let hover = false;
                let stepWidth = 100;

                const mod = (n, m) => ((n % m) + m) % m;

                /* =================================
                   INDICADORES
                   ================================= */

                const dots = cards.map((card, index) => {

                    const dot = document.createElement('button');

                    dot.type = 'button';
                    dot.className = 'yato53-dot';

                    dot.setAttribute(
                        'aria-label',
                        card.querySelector('h3').textContent.trim()
                    );

                    dot.addEventListener('click', () => {

                        current = index;
                        last = Date.now();
                        render();

                    });

                    dotsContainer.appendChild(dot);

                    return dot;

                });

                /* =================================
                   POSICIONES Y SEPARACIÓN UNIFORME
                   ================================= */

                function render(offset = 0, dragging = false) {

                    const W = stage.clientWidth;

                    if (!W) return;

                    const mobile = window.innerWidth < 768;

                    const visibleCount = Math.min(
                        total,
                        mobile ? 3 : 5
                    );

                    const g = GAP;

                    const w = Math.max(
                        1,
                        (W - (visibleCount + 1) * g) /
                        (CENTER_SCALE + (visibleCount - 1) * SIDE_SCALE)
                    );

                    const near =
                        w * (CENTER_SCALE + SIDE_SCALE) / 2 + g;

                    const sideStep = w * SIDE_SCALE + g;

                    stepWidth = near;

                    function position(d) {

                        const a = Math.abs(d);

                        if (a <= 1) {
                            return Math.sign(d) * near * a;
                        }

                        return Math.sign(d) *
                            (near + (a - 1) * sideStep);

                    }

                    cards.forEach((card, index) => {

                        const half = Math.floor(total / 2);

                        const d =
                            mod(index - current + half, total) - half;

                        const shift =
                            mod(d + offset + total / 2, total) -
                            total / 2;

                        const a = Math.abs(shift);

                        const previous = Number(
                            card.dataset.shift
                        );

                        const wrapped =
                            Number.isFinite(previous) &&
                            Math.abs(previous - shift) > total / 2;

                        const scale = SIDE_SCALE +
                            (CENTER_SCALE - SIDE_SCALE) *
                            Math.max(0, 1 - a);

                        const active = a < .5;

                        const limit = mobile ? 1.45 : 2.45;

                        const visible = a <= limit;

                        card.style.transition =
   						    dragging || wrapped
                                ? 'none'
                                : 'transform 1.15s cubic-bezier(.22,.7,.25,1)';

                        card.style.width = w + 'px';

                        card.style.transform =
                            'translate(-50%, -50%) ' +
                            'translateX(' + position(shift) + 'px) ' +
                            'scale(' + scale + ')';

                        card.dataset.shift = shift;

                        card.dataset.position = Math.round(shift);

                        card.classList.toggle(
                            'is-active',
                            active
                        );

                        card.style.opacity = '1';

                        card.style.zIndex =
                            100 - Math.round(a * 10);

                        card.style.pointerEvents =
                            visible ? 'auto' : 'none';

                        card.setAttribute(
                            'aria-hidden',
                            visible ? 'false' : 'true'
                        );

                        card.querySelector('a').tabIndex =
                            visible ? 0 : -1;

                        dots[index].classList.toggle(
                            'is-active',
                            index === current
                        );

                        dots[index].setAttribute(
                            'aria-current',
                            index === current ? 'true' : 'false'
                        );

                    });

                }

                /* =================================
                   AVANCE DE UNA POSICIÓN
                   ================================= */

                function move(direction) {

                    current = mod(current + direction, total);

                    last = Date.now();

                    render();

                }

                root.querySelector('.yato53-prev')
                    .addEventListener('click', () => move(-1));

                root.querySelector('.yato53-next')
                    .addEventListener('click', () => move(1));

                /* =================================
                   CONTROL CON MOUSE Y PANTALLA TÁCTIL
                   ================================= */

                stage.addEventListener('pointerenter', event => {

                    if (event.pointerType === 'mouse') {
                        hover = true;
                    }

                });

                stage.addEventListener('pointerleave', event => {

                    if (event.pointerType === 'mouse') {
                        hover = false;
                    }

                });

                stage.addEventListener('pointerdown', event => {

                    if (!event.isPrimary || startX !== null) return;

                    if (
                        event.pointerType === 'mouse' &&
                        event.button !== 0
                    ) return;

                    startX = event.clientX;
                    startY = event.clientY;
                    pointerId = event.pointerId;

                    dx = 0;
                    dragged = false;
                    last = Date.now();

                });

                window.addEventListener('pointermove', event => {

                    if (
                        startX === null ||
                        event.pointerId !== pointerId
                    ) return;

                    dx = event.clientX - startX;

                    const dy = event.clientY - startY;

                    /* Permitir desplazamiento vertical en celular */

                    if (
                        !dragged &&
                        Math.abs(dy) > 10 &&
                        Math.abs(dy) > Math.abs(dx)
                    ) {

                        startX = null;
                        pointerId = null;

                        return;

                    }

                    if (
                        !dragged &&
                        Math.abs(dx) > 6 &&
                        Math.abs(dx) > Math.abs(dy)
                    ) {

                        dragged = true;

                        stage.classList.add('is-dragging');

                    }

                    if (dragged) {

                        if (event.cancelable) {
                            event.preventDefault();
                        }

                       const distance = dx / stepWidth;

                       const offset = event.pointerType === 'mouse'
                       ? distance
                       : Math.max(-1.2, Math.min(1.2, distance));

                        pendingOffset = offset;
                        if (!dragFrame) {
                            dragFrame = requestAnimationFrame(() => {
                                dragFrame = 0;
                                if (dragged && startX !== null) render(pendingOffset, true);
                            });
                        }

                    }

                }, { passive: false });

                function finish(event) {

                    if (
                        startX === null ||
                        event.pointerId !== pointerId
                    ) return;

                    if (dragFrame) {
                        cancelAnimationFrame(dragFrame);
                        dragFrame = 0;
                        if (dragged) render(pendingOffset, true);
                    }
                    const wasDragged = dragged;

                    const threshold = Math.min(
                        35,
                        stepWidth * .22
                    );

                    const distance = Math.abs(dx) / stepWidth;

const quantity = event.pointerType === 'mouse'
    ? Math.max(1, Math.round(distance))
    : 1;

const direction =
    event.type === 'pointerup' &&
    wasDragged &&
    Math.abs(dx) >= threshold
        ? (dx < 0 ? quantity : -quantity)
        : 0;
                    if (wasDragged) {
                        suppressUntil = Date.now() + 350;
                    }

                    startX = null;
                    pointerId = null;
                    dragged = false;

                    stage.classList.remove('is-dragging');

                    if (event.pointerType !== 'mouse') {
                        hover = false;
                    }

                    last = Date.now();

                    if (wasDragged) {
                        move(direction);
                    }

                }

                window.addEventListener('pointerup', finish);

                window.addEventListener('pointercancel', finish);

                window.addEventListener('blur', () => {

                    if (startX !== null) {

                        finish({
                            type: 'pointercancel',
                            pointerId: pointerId
                        });

                    }

                    hover = false;

                });

                /* Evitar abrir enlaces accidentalmente al arrastrar */

                stage.addEventListener('click', event => {

                    if (Date.now() < suppressUntil) {

                        event.preventDefault();
                        event.stopPropagation();

                    }

                }, true);

                stage.addEventListener('dragstart', event => {

                    event.preventDefault();

                });

                /* =================================
                   INICIALIZACIÓN
                   ================================= */

                root.classList.add('is-ready');

                render();

                if ('ResizeObserver' in window) {

                    new ResizeObserver(() => {
                        if (startX === null) {
                            render();
                        }
                    }).observe(stage);

                } else {

                    window.addEventListener('resize', () => render());

                }

                if (total <= 1) {

                    root.querySelector('.yato53-toolbar')
                        .style.display = 'none';

                }

                /* =================================
                   MOVIMIENTO AUTOMÁTICO — 5.2 SEGUNDOS
                   ================================= */

                if (!reducedMotion && total > 1) {

                    let inView = !('IntersectionObserver' in window);
                    let timer = null;
                    function syncAutoplay() {
                        if (timer !== null) clearInterval(timer);
                        timer = null;
                        if (!inView || document.hidden) return;
                        last = Date.now();
                        timer = setInterval(() => {
                            if (startX === null && !document.hidden && inView &&
                                !root.querySelector(':focus-visible') &&
                                Date.now() - last >= AUTOPLAY) move(1);
                        }, 200);
                    }
                    if ('IntersectionObserver' in window) {
                        new IntersectionObserver(entries => {
                            const visible = entries[0].isIntersecting;
                            if (visible !== inView) {
                                inView = visible;
                                syncAutoplay();
                            }
                        }, { threshold: 0 }).observe(stage);
                    }
                    document.addEventListener('visibilitychange', syncAutoplay);
                    syncAutoplay();

                }

            });

    }

    if (document.readyState === 'loading') {

        document.addEventListener(
            'DOMContentLoaded',
            initYato53
        );

    } else {

        initYato53();

    }

})();

</script>