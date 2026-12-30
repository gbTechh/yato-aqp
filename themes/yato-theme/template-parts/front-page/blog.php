
<?php
/* =====================================================
   YATO - NOTICIAS Y EVENTOS
   114-05E-03-F04.2 + B03
   VERSION OPTIMIZADA - CONTENEDOR CENTRADO
===================================================== */

$blog = function_exists('get_field')
    ? get_field('blog')
    : array();

$blog = is_array($blog) ? $blog : array();
?>

<?php
get_template_part('template-parts/front-page/precision-motion');
?>

<?php
/* =====================================================
   01. DATOS DE WORDPRESS Y ACF
===================================================== */

$yato114_posts = !empty($blog['articulos']) && is_array($blog['articulos'])
    ? array_values($blog['articulos'])
    : array();

$yato114_posts = array_values(
    array_filter(
        $yato114_posts,
        static function ($article) {

            $id = $article instanceof WP_Post
                ? $article->ID
                : (is_numeric($article) ? (int) $article : 0);

            return $id > 0 && get_post_status($id) === 'publish';
        }
    )
);

$yato114_posts = array_slice($yato114_posts, 0, 3);

$yato114_months = array(
    1  => 'enero',
    2  => 'febrero',
    3  => 'marzo',
    4  => 'abril',
    5  => 'mayo',
    6  => 'junio',
    7  => 'julio',
    8  => 'agosto',
    9  => 'septiembre',
    10 => 'octubre',
    11 => 'noviembre',
    12 => 'diciembre'
);

$yato114_blog_link = $blog['blog_link'] ?? '';

if (is_array($yato114_blog_link)) {
    $yato114_blog_link = $yato114_blog_link['url'] ?? '';
}

$yato114_blog_link = is_string($yato114_blog_link)
    ? esc_url($yato114_blog_link)
    : '';
?>

<!-- =====================================================
     SECCION PRINCIPAL DE NOTICIAS
===================================================== -->

<section class="yato114-section">

    <div class="yato114-container">

        <!-- ENCABEZADO -->

        <div class="yato114-header">

            <div class="yato114-heading">

                <h2 class="yato114-title">
                    Lo más <span class="yato114-recent">reciente.</span>
                </h2>

            </div>

            <?php if ($yato114_blog_link): ?>

                <div class="yato114-premium-pulse">

                    <?php for ($wave = 1; $wave <= 2; $wave++): ?>

                        <svg
                            class="yato114-wave yato114-wave-<?php echo (int) $wave; ?>"
                            viewBox="0 0 150 44"
                            preserveAspectRatio="none"
                            aria-hidden="true"
                            focusable="false">

                            <path d="M1 1 H149 V31 L136 43 H1 Z"/>

                        </svg>

                    <?php endfor; ?>

                    <a
                        href="<?php echo esc_url($yato114_blog_link); ?>"
                        class="yato114-view-all">

                        <span>Ver todas</span>

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true">

                            <path d="M6 18L18 6M8 6h10v10"/>

                        </svg>

                    </a>

                </div>

            <?php endif; ?>

        </div>

        <!-- TARJETAS DE NOTICIAS -->

        <?php if (!empty($yato114_posts)): ?>

            <div class="yato114-grid yato114-count-<?php echo count($yato114_posts); ?>">

                <?php foreach ($yato114_posts as $article):

                    $article_id = $article instanceof WP_Post
                        ? $article->ID
                        : (int) $article;

                    $article_title = get_the_title($article_id);
                    $article_link = get_permalink($article_id);

                    $article_datetime = get_the_date(
                        'Y-m-d',
                        $article_id
                    );

                    $article_day = substr($article_datetime, 8, 2);
                    $article_year = substr($article_datetime, 0, 4);

                    $article_month_number = (int) substr(
                        $article_datetime,
                        5,
                        2
                    );

                    $article_month = $yato114_months[
                        $article_month_number
                    ] ?? '';

                    $thumbnail_id = get_post_thumbnail_id($article_id);
                ?>

                    <article class="yato114-card">

                        <!-- MARCOS ANIMADOS -->

                        <span
                            class="yato114-corner yato114-corner-top"
                            aria-hidden="true">
                        </span>

                        <span
                            class="yato114-corner yato114-corner-bottom"
                            aria-hidden="true">
                        </span>

                        <!-- FOTOGRAFIA -->

                        <a
                            href="<?php echo esc_url($article_link); ?>"
                            class="yato114-photo"
                            aria-label="<?php echo esc_attr($article_title); ?>">

                            <?php if ($thumbnail_id): ?>

                                <?php
                                echo wp_get_attachment_image(
                                    $thumbnail_id,
                                    'large',
                                    false,
                                    array(
                                        'alt' => $article_title,
                                        'loading' => 'lazy',
                                        'decoding' => 'async',
                                        'sizes' => '(max-width: 767px) 100vw, (max-width: 1023px) 50vw, 400px'
                                    )
                                );
                                ?>

                            <?php else: ?>

                                <div class="yato114-placeholder">

                                    <svg
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.5"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        aria-hidden="true">

                                        <rect
                                            x="3"
                                            y="3"
                                            width="18"
                                            height="18"
                                            rx="2"
                                        />

                                        <circle
                                            cx="8.5"
                                            cy="8.5"
                                            r="1.5"
                                        />

                                        <path d="M21 15l-5-5L5 21"/>

                                    </svg>

                                </div>

                            <?php endif; ?>

                        </a>

                        <!-- CONTENIDO SUPERPUESTO -->

                        <div class="yato114-content">

                            <!-- FECHA EDITORIAL -->

                            <time
                                class="yato114-date"
                                datetime="<?php echo esc_attr($article_datetime); ?>">

                                <span class="yato114-day">
                                    <?php echo esc_html($article_day); ?>
                                </span>

                                <span class="yato114-date-text">

                                    de <?php echo esc_html($article_month); ?>,
                                    <?php echo esc_html($article_year); ?>

                                </span>

                                <span
                                    class="yato114-date-line"
                                    aria-hidden="true">
                                </span>

                            </time>

                            <!-- TITULO DEL ARTICULO -->

                            <h3 class="yato114-article-title">

                                <a
                                    href="<?php echo esc_url($article_link); ?>"
                                    title="<?php echo esc_attr($article_title); ?>">

                                    <?php echo esc_html($article_title); ?>

                                </a>

                            </h3>

                            <!-- BOTON LEER ARTICULO -->

                            <a
                                href="<?php echo esc_url($article_link); ?>"
                                class="yato114-read"
                                aria-label="<?php echo esc_attr('Leer noticia: ' . $article_title); ?>">

                                <span>Leer noticia</span>

                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.7"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    aria-hidden="true">

                                    <path d="M6 18L18 6M8 6h10v10"/>

                                </svg>

                            </a>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </div>

</section>

<style>

/* =====================================================
   01. CONFIGURACION PERSONALIZABLE
===================================================== */

.yato114-section {

    /* COLORES CORPORATIVOS */

    --y114-green: #16803d;
    --y114-green-dark: #105d2c;
    --y114-title-color: #20372a;
    --y114-card-background: transparent;
    --y114-gradient: #e7f3e9;

    /* TIPOGRAFIA */

    --y114-font: Arial, sans-serif;

    /* DIMENSIONES GENERALES */

    --y114-max-width: 1280px;
    --y114-gap: 40px;

    --y114-padding-top: 30px;
    --y114-padding-bottom: 30px;
    --y114-padding-side: 20px;

    /* ENCABEZADO */

    --y114-heading-size: 36px;
    --y114-heading-weight: 400;
    --y114-header-gap: 32px;

    /* FOTOGRAFIAS */

    --y114-photo-height: 250px;
    --y114-photo-cut: 35px;
    --y114-photo-zoom: 1.07;

    /* CONTENIDO SUPERPUESTO */

    --y114-overlap: 35px;
    --y114-content-margin: 8px;
    --y114-content-padding: 16px;
    --y114-content-bottom: 20px;
    --y114-content-border: 3px;

    /* FECHA EDITORIAL */

    --y114-date-height: 34px;
    --y114-day-size: 32px;
    --y114-day-weight: 800;
    --y114-date-size: 14px;
    --y114-date-weight: 600;
    --y114-date-gap: 12px;
    --y114-date-line: 1.5px;

    /* TITULOS DE ARTICULOS */

    --y114-article-size: 18px;
	--y114-article-weight: 550;
    --y114-article-line-height: 1.4;
    --y114-article-lines: 2;
    --y114-title-gap: 18px;

    /* MARCOS ANIMADOS */

    --y114-corner-size: 32px;
    --y114-corner-border: 2px;
    --y114-corner-offset: 5px;
    --y114-corner-width-active: 70%;
    --y114-corner-height-active: 50%;
    --y114-animation: 0.8s;

    /* BOTON LEER ARTICULO */

    --y114-read-height: 44px;
    --y114-read-radius: 40px;
    --y114-read-border: 1px;
    --y114-read-size: 15px;
    --y114-read-weight: 500;

    --y114-button-duration: 1s;
    --y114-button-green-1: #105d2c;
    --y114-button-green-2: #16803d;
    --y114-button-green-3: #279d50;

    --y114-arrow-duration: 0.5s;

    /* BOTON VER TODAS */

    --y114-all-width: 150px;
    --y114-all-height: 44px;
    --y114-all-cut: 13px;
    --y114-all-size: 16px;
    --y114-all-animation: 0.45s;

    /* ANIMACION DEL TITULO */

    --y114-shine-duration: 3.5s;

    /* PULSO PREMIUM */

    --pulse-duration: 1s;
    --pulse-intensity: .90;
    --pulse-scale-x: 1.195;
    --pulse-scale-y: 1.65;
    --pulse-border: 2px;
    --pulse-glow: 4.2px;

    /* DISTRIBUCION GENERAL OPTIMIZADA */

    position: relative;

    width: 100%;
    max-width: 100%;

    margin: 0 auto;

    padding:
        var(--y114-padding-top)
        var(--y114-padding-side)
        var(--y114-padding-bottom);

    background: transparent;

    font-family: "Segoe UI", sans-serif !important;
    box-sizing: border-box;
}

.yato114-section *,
.yato114-section *::before,
.yato114-section *::after {
    box-sizing: border-box;
}

.yato114-section a {
    text-decoration: none !important;
}

/* =====================================================
   02. CONTENEDOR PRINCIPAL CENTRADO
===================================================== */

.yato114-container {

    width: 100%;
    max-width: var(--y114-max-width);

    margin-inline: auto;

    overflow: visible;
}

/* =====================================================
   03. ENCABEZADO EDITORIAL
===================================================== */

.yato114-header {

    display: flex;
    align-items: center;
    justify-content: space-between;

    gap: 20px;

    margin-bottom: var(--y114-header-gap);

    padding-bottom: 20px;
    padding-right: 8px;

    border-bottom: 1px solid var(--y114-green);
}

.yato114-heading {
    min-width: 0;
}

.yato114-title {

    font-family: var(--y114-font) !important;
    font-size: var(--y114-heading-size) !important;
    font-weight: var(--y114-heading-weight) !important;

    line-height: 1.2 !important;
    letter-spacing: -1.2px;

    color: #171717 !important;

    margin: 0 !important;
    padding: 0 !important;
}

.yato114-title::before,
.yato114-title::after {
    content: none !important;
}

/* ANIMACION DE LA PALABRA RECIENTE */

.yato114-recent {

    color: var(--y114-green) !important;
    font: inherit !important;
}

@supports ((background-clip: text) or (-webkit-background-clip: text)) {

    .yato114-recent {

        background: linear-gradient(
            80deg,
            #35b762 20%,
            #16803d 40%,
            #56ca7e 50%,
            #16803d 60%,
            #35b762 80%
        );

        background-size: 300% 100%;

        -webkit-background-clip: text;
        background-clip: text;

        -webkit-text-fill-color: transparent;

        animation:
            yato114RecentShine
            var(--y114-shine-duration)
            linear infinite;
    }
}

@keyframes yato114RecentShine {

    from {
        background-position: 100% 50%;
    }

    to {
        background-position: 0% 50%;
    }
}

/* =====================================================
   04. BOTON VER TODAS
===================================================== */

.yato114-view-all {

    display: inline-flex;
    align-items: center;
    justify-content: center;

    flex-shrink: 0;

    gap: 22px;

    width: var(--y114-all-width);
    height: var(--y114-all-height);

    padding: 0 14px;

    background: var(--y114-green);
    color: #ffffff !important;

    font-family: var(--y114-font) !important;
    font-size: var(--y114-all-size);
    font-weight: 700;

    white-space: nowrap;

    border: none;
    border-radius: 0;

    clip-path: polygon(
        0 0,
        100% 0,
        100% calc(100% - var(--y114-all-cut)),
        calc(100% - var(--y114-all-cut)) 100%,
        0 100%
    );

    transition:
        background var(--y114-all-animation) ease;
}

.yato114-view-all span {
    color: #ffffff !important;
}

.yato114-view-all svg {

    display: block;

    width: 19px;
    height: 19px;

    flex-shrink: 0;

    transition:
        transform var(--y114-all-animation) ease;
}

.yato114-view-all:hover,
.yato114-view-all:focus-visible {

    background: var(--y114-green-dark);
    color: #ffffff !important;
}

.yato114-view-all:hover svg,
.yato114-view-all:focus-visible svg {
    transform: translate(3px, -3px);
}

/* =====================================================
   05. DOBLE PULSO PREMIUM
===================================================== */

.yato114-premium-pulse {

    position: relative;
    isolation: isolate;

    display: flex;
    flex-shrink: 0;

    width: var(--y114-all-width);
    height: var(--y114-all-height);

    overflow: visible;

    filter: drop-shadow(
        0 0 var(--pulse-glow)
        rgba(22,128,61,.35)
    );
}

.yato114-wave {

    position: absolute;
    inset: 0;

    width: 100%;
    height: 100%;

    overflow: visible;

    pointer-events: none;

    z-index: -1;

    animation:
        yato114PremiumPulse
        var(--pulse-duration)
        ease-out infinite;
}

.yato114-wave path {

    fill: none;

    stroke: var(--y114-green);
    stroke-width: var(--pulse-border);

    vector-effect: non-scaling-stroke;
}

.yato114-wave-2 {
    animation-delay: calc(var(--pulse-duration) / -2);
}

@keyframes yato114PremiumPulse {

    from {

        transform: scale(1);
        opacity: var(--pulse-intensity);
    }

    to {

        transform: scale(
            var(--pulse-scale-x),
            var(--pulse-scale-y)
        );

        opacity: 0;
    }
}

/* =====================================================
   06. DISTRIBUCION DE TARJETAS
===================================================== */

.yato114-grid {

    display: grid;

    grid-template-columns:
        repeat(3, minmax(0, 1fr));

    align-items: stretch;

    gap: var(--y114-gap);

    width: 100%;

    overflow: visible;
}

.yato114-count-1 {

    grid-template-columns:
        minmax(0, 1fr);

    max-width: 650px;

    margin-inline: auto;
}

.yato114-count-2 {

    grid-template-columns:
        repeat(2, minmax(0, 1fr));
}

/* =====================================================
   07. TARJETA INDUSTRIAL PREMIUM
===================================================== */

.yato114-card {

    position: relative;

    display: flex;
    flex-direction: column;

    min-width: 0;
    width: 100%;

    margin: 0;
    padding: 0;

    background: var(--y114-card-background);

    border: none;
    border-radius: 0;

    overflow: visible;
    isolation: isolate;
}

/* =====================================================
   08. MARCOS ANIMADOS
===================================================== */

.yato114-corner {

    position: absolute;

    display: block;

    width: var(--y114-corner-size);
    height: var(--y114-corner-size);

    pointer-events: none;

    z-index: 5;

    transition:
        width var(--y114-animation) ease,
        height var(--y114-animation) ease;
}

/* ESQUINA SUPERIOR IZQUIERDA */

.yato114-corner-top {

    top: calc(-1 * var(--y114-corner-offset));
    left: calc(-1 * var(--y114-corner-offset));

    border-top:
        var(--y114-corner-border)
        solid
        var(--y114-green);

    border-left:
        var(--y114-corner-border)
        solid
        var(--y114-green);
}

/* ESQUINA INFERIOR DERECHA */

.yato114-corner-bottom {

    bottom: calc(-1 * var(--y114-corner-offset));
    right: calc(-1 * var(--y114-corner-offset));

    border-bottom:
        var(--y114-corner-border)
        solid
        var(--y114-green);

    border-right:
        var(--y114-corner-border)
        solid
        var(--y114-green);
}

.yato114-card:hover .yato114-corner,
.yato114-card:focus-within .yato114-corner {

    width: var(--y114-corner-width-active);
    height: var(--y114-corner-height-active);
}

/* =====================================================
   09. FOTOGRAFIAS
===================================================== */

.yato114-photo {

    position: relative;

    display: block;

    flex-shrink: 0;

    width: 100%;
    height: var(--y114-photo-height);

    overflow: hidden;

    background: transparent;

    clip-path: polygon(
        0 0,
        calc(100% - var(--y114-photo-cut)) 0,
        100% var(--y114-photo-cut),
        100% 100%,
        0 100%
    );
}

.yato114-photo img {

    position: absolute;
    inset: 0;

    display: block;

    width: 100% !important;
    height: 100% !important;
    max-width: none !important;

    object-fit: cover;
    object-position: center;

    border-radius: 0 !important;

    transform: scale(1);

    transition:
        transform var(--y114-animation) ease;
}

.yato114-card:hover .yato114-photo img,
.yato114-card:focus-within .yato114-photo img {

    transform: scale(var(--y114-photo-zoom));
}

/* IMAGEN ALTERNATIVA */

.yato114-placeholder {

    display: flex;
    align-items: center;
    justify-content: center;

    width: 100%;
    height: 100%;

    color: var(--y114-green);
    background: #e3ebe3;
}

.yato114-placeholder svg {

    width: 55px;
    height: 55px;

    opacity: .45;
}

/* =====================================================
   10. CONTENIDO SUPERPUESTO
===================================================== */

.yato114-content {

    position: relative;

    z-index: 2;

    display: flex;
    flex-direction: column;

    flex: 1;
    min-width: 0;

    margin:
        calc(-1 * var(--y114-overlap))
        var(--y114-content-margin)
        0;

    padding:
        var(--y114-content-padding)
        var(--y114-content-padding)
        var(--y114-content-bottom);

    background: linear-gradient(
        145deg,
        #ffffff 65%,
        var(--y114-gradient) 100%
    );

    border-top:
        var(--y114-content-border)
        solid
        var(--y114-green);

    box-shadow:
        0 5px 15px rgba(24,58,33,.07);
}

/* =====================================================
   11. FECHA EDITORIAL F04
===================================================== */

.yato114-date {

    display: flex;
    align-items: center;

    flex-shrink: 0;

    gap: var(--y114-date-gap);

    width: 100%;
    min-height: var(--y114-date-height);

    color: var(--y114-green);

    margin: 0;
    padding: 0;
}

/* NUMERO DEL DIA */

.yato114-day {

    display: block;

    flex-shrink: 0;

    font-family: var(--y114-font) !important;
    font-size: var(--y114-day-size);
    font-weight: var(--y114-day-weight);

    line-height: 1;

    color: var(--y114-green);

    padding-right: var(--y114-date-gap);

    border-right: 1px solid #9bc5a5;
}

/* MES Y ANO */

.yato114-date-text {

    display: block;

    min-width: 0;
    flex-shrink: 1;

    font-family: var(--y114-font) !important;
    font-size: var(--y114-date-size);
    font-weight: var(--y114-date-weight);

    line-height: 1.3;

    color: var(--y114-green);

    white-space: normal;
}

/* LINEA DEGRADADA */

.yato114-date-line {

    display: block;

    flex: 1;
    min-width: 0;

    height: var(--y114-date-line);

    background: linear-gradient(
        90deg,
        var(--y114-green),
        transparent
    );
}

/* =====================================================
   12. TITULOS DE NOTICIAS
===================================================== */

.yato114-article-title {

    display: block;

    flex-shrink: 0;

    font-family: var(--y114-font) !important;
    font-size: var(--y114-article-size) !important;
    font-weight: var(--y114-article-weight) !important;

    line-height: var(--y114-article-line-height) !important;

    height: calc(
        var(--y114-article-size) *
        var(--y114-article-line-height) *
        var(--y114-article-lines)
    );

    margin:
        var(--y114-title-gap)
        0
        var(--y114-title-gap) !important;

    padding: 0 !important;

    overflow: hidden;

    color: var(--y114-title-color) !important;
}

.yato114-article-title a {

    display: -webkit-box;

    -webkit-box-orient: vertical;
    -webkit-line-clamp: var(--y114-article-lines);

    overflow: hidden;
    text-overflow: ellipsis;
    overflow-wrap: anywhere;

    font-family: inherit !important;
    font-size: inherit !important;
    font-weight: inherit !important;
    line-height: inherit !important;

    color: var(--y114-title-color) !important;

    transition: color .4s ease;
}

.yato114-article-title a:hover {

    color: var(--y114-green) !important;
}

/* =====================================================
   13. BOTON LEER ARTICULO - B03
===================================================== */

.yato114-read {

    position: relative;

    isolation: isolate;

    display: flex;
    align-items: center;
    justify-content: center;

    flex-shrink: 0;

    gap: 12px;

    width: 100%;
    height: var(--y114-read-height);

    margin-top: auto;

    padding: 0 15px;

    overflow: hidden;

    background: transparent !important;
    color: var(--y114-green) !important;

    font-family: var(--y114-font) !important;
    font-size: var(--y114-read-size);
    font-weight: var(--y114-read-weight);

    border:
        var(--y114-read-border)
        solid
        var(--y114-green);

    border-radius: var(--y114-read-radius);

    transition:
        color var(--y114-button-duration) ease;
}

/* DEGRADADO UNIFORME POR OPACIDAD */

.yato114-read::before {

    content: "";

    position: absolute;
    inset: 0;

    border-radius: inherit;

    background: linear-gradient(
        115deg,
        var(--y114-button-green-1) 0%,
        var(--y114-button-green-2) 50%,
        var(--y114-button-green-3) 100%
    );

    opacity: 0;

    z-index: -1;

    transition:
        opacity var(--y114-button-duration) ease;
}

.yato114-read span {

    position: relative;

    z-index: 1;

    color: var(--y114-green) !important;

    transition:
        color var(--y114-button-duration) ease;
}

.yato114-read svg {

    position: relative;

    z-index: 1;

    display: block;

    width: 17px;
    height: 17px;

    flex-shrink: 0;

    color: inherit !important;

    transition:
        transform var(--y114-arrow-duration) ease;
}

.yato114-card:hover .yato114-read::before,
.yato114-card:focus-within .yato114-read::before {

    opacity: 1;
}

.yato114-card:hover .yato114-read,
.yato114-card:focus-within .yato114-read,
.yato114-card:hover .yato114-read span,
.yato114-card:focus-within .yato114-read span {

    color: #ffffff !important;
}

.yato114-card:hover .yato114-read svg,
.yato114-card:focus-within .yato114-read svg {

    transform: translate(3px, -2px);
}

/* =====================================================
   14. ACCESIBILIDAD
===================================================== */

.yato114-section a:focus-visible {

    outline: 2px solid var(--y114-green-dark);
    outline-offset: 4px;
}

.yato114-photo:focus-visible,
.yato114-view-all:focus-visible {

    outline-offset: -4px;
}

/* =====================================================
   15. COMPUTADORAS MEDIANAS
===================================================== */

@media (max-width: 1200px) {

    .yato114-section {

        --y114-photo-height: 230px;
        --y114-article-size: 18px;

        --y114-content-padding: 12px;
        --y114-content-margin: 7px;

        --y114-day-size: 30px;
        --y114-date-size: 13px;
        --y114-date-gap: 9px;

        --y114-gap: 18px;
    }
}

/* =====================================================
   16. TABLETS
===================================================== */

@media (max-width: 1023px) {

    .yato114-section {

        --y114-heading-size: 30px;

        --y114-photo-height: 210px;
        --y114-article-size: 18px;

        --y114-header-gap: 25px;
        --y114-gap: 22px;
    }

    .yato114-grid {

        grid-template-columns:
            repeat(2, minmax(0, 1fr));
    }

    .yato114-count-1 {

        grid-template-columns:
            minmax(0, 1fr);
    }

    .yato114-count-3 .yato114-card:last-child {

        grid-column: 1 / -1;

        width: calc(
            (100% - var(--y114-gap)) / 2
        );

        justify-self: center;
    }
}

/* =====================================================
   17. CELULARES
===================================================== */

@media (max-width: 767px) {

    .yato114-section {

        /* ESPACIADO */

        --y114-padding-top: 25px;
        --y114-padding-bottom: 25px;
        --y114-padding-side: 20px;

        /* ENCABEZADO */

        --y114-heading-size: 28px;
        --y114-header-gap: 24px;

        /* TARJETAS */

        --y114-gap: 25px;

        --y114-photo-height: 220px;
        --y114-photo-cut: 28px;

        --y114-overlap: 30px;

        --y114-content-margin: 7px;
        --y114-content-padding: 14px;
        --y114-content-bottom: 16px;

        /* FECHA */

        --y114-day-size: 29px;
        --y114-date-size: 13px;
        --y114-date-gap: 10px;

        /* TITULOS */

        --y114-article-size: 18px;
        --y114-title-gap: 15px;

        /* BOTONES */

        --y114-read-height: 42px;
        --y114-read-size: 14px;

        --y114-all-width: 110px;
        --y114-all-height: 38px;
        --y114-all-size: 13px;
        --y114-all-cut: 11px;

        /* MARCOS */

        --y114-corner-size: 27px;

        /* PULSO */

        --pulse-scale-x: 1.10;
        --pulse-scale-y: 1.45;
        --pulse-border: 1.5px;
        --pulse-glow: 3px;
    }

    .yato114-header {

        gap: 12px;
        padding-right: 0;
    }

    .yato114-grid {

        grid-template-columns:
            minmax(0, 1fr);
    }

    .yato114-count-3 .yato114-card:last-child {

        grid-column: auto;
        width: 100%;
    }

    .yato114-view-all {

        gap: 9px;

        padding: 0 10px;
    }

    .yato114-view-all svg {

        width: 15px;
        height: 15px;
    }
}

/* =====================================================
   18. CELULARES PEQUENOS
===================================================== */

@media (max-width: 380px) {

    .yato114-section {

        --y114-padding-side: 15px;

        --y114-heading-size: 22px;

        --y114-photo-height: 195px;

        --y114-day-size: 27px;
        --y114-date-size: 12px;

        --y114-all-width: 100px;
        --y114-all-size: 12px;
    }
}

/* =====================================================
   19. MOVIMIENTO REDUCIDO
===================================================== */

@media (prefers-reduced-motion: reduce) {

    .yato114-section *,
    .yato114-section *::before,
    .yato114-section *::after {

        transition: none !important;
        animation: none !important;
    }

    .yato114-wave {
        display: none;
    }

    .yato114-recent {

        background: none;

        color: var(--y114-green) !important;

        -webkit-text-fill-color: var(--y114-green);
    }
}

</style>
