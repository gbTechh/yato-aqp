<?php
/**
 * Card de repuesto: slider de fotos (arrastrable, infinito, autoplay, flechas) + título.
 * Toda la card es clickeable y lleva a la página del producto.
 * Se usa dentro de un loop de WP_Query.
 */
$product_link = get_permalink();
$galeria      = get_field('galeria_de_fotos');

// Fotos del slider: la galería ACF; si está vacía, la imagen destacada.
$fotos = array();
if (!empty($galeria)) {
    foreach ($galeria as $img) {
        $fotos[] = array(
            'url' => !empty($img['sizes']['medium_large']) ? $img['sizes']['medium_large'] : $img['url'],
            'alt' => $img['alt'] ?: get_the_title(),
        );
    }
} elseif (has_post_thumbnail()) {
    $fotos[] = array(
        'url' => get_the_post_thumbnail_url(get_the_ID(), 'medium_large'),
        'alt' => get_the_title(),
    );
}
$es_slider = count($fotos) > 1;

// Etiqueta (solo en la página general de Repuestos): "Para niveladoras", "Para rastras"...
$etiqueta = '';
$terms = !empty($args['mostrar_etiqueta']) ? get_the_terms(get_the_ID(), 'categoria_producto') : false;
if ($terms && !is_wp_error($terms)) {
    foreach ($terms as $t) {
        if ($t->parent !== 0) {
            $etiqueta = ucfirst(trim(preg_replace('/^repuestos\s+/i', '', $t->name)));
            break;
        }
    }
}

$btn_nav = 'repuesto-nav absolute top-1/2 -translate-y-1/2 z-10 w-7 h-7 flex items-center justify-center rounded-full bg-white/95 shadow-sm ring-1 ring-black/5 text-green-700 hover:bg-green-600 hover:text-white transition-all duration-300';
?>
<article class="repuesto-card group relative h-full cursor-pointer outline-none"
    data-href="<?php echo esc_url($product_link); ?>"
    role="link"
    tabindex="0"
    aria-label="Ver <?php echo esc_attr(get_the_title()); ?>">
    <div class="relative h-full bg-white rounded-2xl overflow-hidden ring-1 ring-gray-200/80 shadow-[0_1px_3px_rgba(0,0,0,0.04)] hover:ring-green-200 hover:shadow-[0_12px_30px_-10px_rgba(22,163,74,0.30)] group-focus-visible:ring-2 group-focus-visible:ring-green-500 transition-all duration-500 ease-out hover:-translate-y-1 flex flex-col">

        <!-- Slider de fotos -->
        <?php if (!empty($fotos)) : ?>
            <div class="relative bg-white">
                <div class="<?php echo $es_slider ? 'swiper repuesto-card-slider' : ''; ?> aspect-[16/10]">
                    <div class="<?php echo $es_slider ? 'swiper-wrapper' : 'h-full'; ?>">
                        <?php foreach ($fotos as $foto) : ?>
                            <div class="<?php echo $es_slider ? 'swiper-slide pt-5 px-5 pb-9' : 'p-5'; ?> h-full bg-white overflow-hidden">
                                <img src="<?php echo esc_url($foto['url']); ?>"
                                    alt="<?php echo esc_attr($foto['alt']); ?>"
                                    class="w-full h-full object-contain select-none transition-transform duration-700 ease-out group-hover:scale-105"
                                    loading="lazy"
                                    draggable="false">
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <?php if ($es_slider) : ?>
                        <button type="button" class="<?php echo $btn_nav; ?> repuesto-nav-prev left-3" aria-label="Imagen anterior">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" /></svg>
                        </button>
                        <button type="button" class="<?php echo $btn_nav; ?> repuesto-nav-next right-3" aria-label="Imagen siguiente">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" /></svg>
                        </button>
                        <div class="swiper-pagination repuesto-card-pagination"></div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Título -->
        <div class="relative px-5 pt-4 pb-5 flex-grow flex items-end justify-between gap-4 border-t border-gray-100">
            <div class="min-w-0">
                <?php if ($etiqueta) : ?>
                    <span class="block text-[11px] font-semibold uppercase tracking-[0.08em] text-gray-400 mb-1 truncate">
                        <?php echo esc_html($etiqueta); ?>
                    </span>
                <?php endif; ?>
                <h3 class="text-base font-bold leading-snug text-green-700 group-hover:text-green-800 transition-colors line-clamp-2">
                    <?php the_title(); ?>
                </h3>
            </div>

            <!-- Flecha indicadora -->
            <span class="shrink-0 w-8 h-8 flex items-center justify-center rounded-full bg-green-50 text-green-700 transition-all duration-300 group-hover:bg-green-600 group-hover:text-white" aria-hidden="true">
                <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 12h14M13 6l6 6-6 6" />
                </svg>
            </span>

            <!-- Línea de acento -->
            <span class="absolute left-0 bottom-0 h-[3px] w-0 bg-gradient-to-r from-green-600 to-emerald-400 transition-all duration-500 ease-out group-hover:w-full" aria-hidden="true"></span>
        </div>
    </div>
</article>
