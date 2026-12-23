<?php
/**
 * Card de repuesto: slider de fotos (arrastrable, infinito, autoplay, flechas) + título.
 * Se usa dentro de un loop de WP_Query.
 */
$galeria      = get_field('galeria_de_fotos');

// Fotos del slider: la galería ACF; si está vacía, la imagen destacada.
$fotos = array();
if (!empty($galeria)) {
    foreach ($galeria as $img) {
        $fotos[] = array(
            'url'  => !empty($img['sizes']['medium_large']) ? $img['sizes']['medium_large'] : $img['url'],
            'full' => $img['url'],
            'alt'  => $img['alt'] ?: get_the_title(),
        );
    }
} elseif (has_post_thumbnail()) {
    $fotos[] = array(
        'url'  => get_the_post_thumbnail_url(get_the_ID(), 'medium_large'),
        'full' => get_the_post_thumbnail_url(get_the_ID(), 'full'),
        'alt'  => get_the_title(),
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
<article class="repuesto-card group relative h-full" data-title="<?php echo esc_attr(get_the_title()); ?>">
    <div class="relative h-full bg-white rounded-2xl overflow-hidden ring-1 ring-gray-200/80 shadow-[0_1px_3px_rgba(0,0,0,0.04)] flex flex-col">

        <!-- Slider de fotos -->
        <?php if (!empty($fotos)) : ?>
            <div class="relative bg-white">
                <div class="<?php echo $es_slider ? 'swiper repuesto-card-slider' : ''; ?> aspect-[16/10]">
                    <div class="<?php echo $es_slider ? 'swiper-wrapper' : 'h-full'; ?>">
                        <?php foreach ($fotos as $i => $foto) : ?>
                            <div class="<?php echo $es_slider ? 'swiper-slide pt-5 px-5 pb-9' : 'p-5'; ?> h-full bg-white overflow-hidden">
                                <img src="<?php echo esc_url($foto['url']); ?>"
                                    data-full="<?php echo esc_url($foto['full']); ?>"
                                    data-index="<?php echo (int) $i; ?>"
                                    alt="<?php echo esc_attr($foto['alt']); ?>"
                                    class="repuesto-zoomable w-full h-full object-contain select-none"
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
        <div class="px-5 pt-4 pb-5 flex-grow flex items-end border-t border-gray-100">
            <div class="min-w-0">
                <?php if ($etiqueta) : ?>
                    <span class="block text-[11px] font-semibold uppercase tracking-[0.08em] text-gray-400 mb-1 truncate">
                        <?php echo esc_html($etiqueta); ?>
                    </span>
                <?php endif; ?>
                <h3 class="text-[16px] leading-snug font-bold text-gray-900 break-words">
                    <?php if (!empty($fotos)) : ?>
                        <button type="button" class="repuesto-open text-left font-bold text-gray-900 hover:text-green-700 focus-visible:text-green-700 focus-visible:outline-none focus-visible:underline transition-colors cursor-pointer" aria-label="Ver fotos de <?php echo esc_attr(get_the_title()); ?>">
                            <?php the_title(); ?>
                        </button>
                    <?php else : ?>
                        <?php the_title(); ?>
                    <?php endif; ?>
                </h3>
            </div>

        </div>
    </div>
</article>
