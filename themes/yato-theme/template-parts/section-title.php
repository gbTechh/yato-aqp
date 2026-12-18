<?php
/**
 * Título de sección con trazos tipo circuito a los lados.
 *
 * Args:
 *  - title      (string) Texto principal.
 *  - highlight  (string) Opcional, texto en verde después del título.
 *  - subtitle   (string) Opcional, texto en mayúsculas debajo.
 *  - tag        (string) Etiqueta HTML del título (h2 por defecto).
 *  - class      (string) Clases extra del contenedor.
 */
$title     = $args['title'] ?? '';
$highlight = $args['highlight'] ?? '';
$subtitle  = $args['subtitle'] ?? '';
$tag       = in_array($args['tag'] ?? 'h2', array('h1', 'h2', 'h3'), true) ? ($args['tag'] ?? 'h2') : 'h2';
$class     = $args['class'] ?? '';

$trace = '<svg class="section-title-trace" viewBox="0 0 150 28" fill="none" aria-hidden="true">'
    . '<path class="section-title-trace-path" d="M5 22 H92 L110 5 H150" pathLength="100" />'
    . '<circle class="section-title-trace-dot" cx="5" cy="22" r="4" />'
    . '</svg>';
?>
<div class="section-title text-center <?php echo esc_attr($class); ?>">
    <div class="flex items-center justify-center gap-3 sm:gap-5">
        <span class="section-title-side"><?php echo $trace; ?></span>
        <<?php echo $tag; ?> class="section-title-text text-[1.6rem] leading-tight sm:text-4xl hd:text-[2.6rem] font-extrabold text-[#14261a] tracking-tight">
            <?php echo esc_html($title); ?><?php if ($highlight) : ?> <span class="text-bg-primary" style="font-size: inherit; line-height: inherit;"><?php echo esc_html($highlight); ?></span><?php endif; ?>
        </<?php echo $tag; ?>>
        <span class="section-title-side section-title-side--right"><?php echo $trace; ?></span>
    </div>
    <?php if ($subtitle) : ?>
        <p class="section-title-sub mt-3 text-[11px] sm:text-xs font-semibold uppercase tracking-[0.3em] text-gray-500">
            <?php echo esc_html($subtitle); ?>
        </p>
    <?php endif; ?>
</div>

<?php
// Estilos y script una sola vez por página
if (empty($GLOBALS['yato_section_title_assets'])) :
    $GLOBALS['yato_section_title_assets'] = true;
?>
    <style>
        .section-title-side {
            display: block;
            width: 44px;
            flex-shrink: 0;
            align-self: flex-start;
            margin-top: .15em;
        }

        .section-title-side--right {
            transform: scaleX(-1);
        }

        @media (min-width: 640px) {
            .section-title-side {
                width: 120px;
            }
        }

        @media (min-width: 985px) {
            .section-title-side {
                width: 150px;
            }
        }

        .section-title-trace {
            display: block;
            width: 100%;
            height: auto;
            overflow: visible;
        }

        .section-title-trace-path {
            stroke: #16A34A;
            stroke-width: 2;
            stroke-linejoin: round;
            stroke-dasharray: 100 100;
            stroke-dashoffset: 100;
            transition: stroke-dashoffset 1.1s cubic-bezier(0.65, 0, 0.35, 1) .15s;
        }

        .section-title-trace-dot {
            fill: #16A34A;
            transform-box: fill-box;
            transform-origin: center;
            transform: scale(0);
            transition: transform .4s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .section-title-sub {
            opacity: 0;
            transform: translateY(6px);
            transition: opacity .6s ease .5s, transform .6s ease .5s;
        }

        /* Al entrar en pantalla: el punto aparece y el trazo se dibuja hacia el título */
        .section-title.is-visible .section-title-trace-dot {
            transform: scale(1);
        }

        .section-title.is-visible .section-title-trace-path {
            stroke-dashoffset: 0;
        }

        .section-title.is-visible .section-title-sub {
            opacity: 1;
            transform: none;
        }

        @media (prefers-reduced-motion: reduce) {

            .section-title-trace-path,
            .section-title-trace-dot,
            .section-title-sub {
                transition: none;
            }
        }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var titles = document.querySelectorAll('.section-title');
            if (!('IntersectionObserver' in window)) {
                titles.forEach(function(t) { t.classList.add('is-visible'); });
                return;
            }
            var io = new IntersectionObserver(function(entries) {
                entries.forEach(function(e) {
                    if (e.isIntersecting) {
                        e.target.classList.add('is-visible');
                        io.unobserve(e.target);
                    }
                });
            }, { threshold: 0.4 });
            titles.forEach(function(t) { io.observe(t); });
        });
    </script>
<?php endif; ?>
