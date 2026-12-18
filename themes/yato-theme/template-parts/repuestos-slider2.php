<?php
// Subcategorías de repuestos ("Repuestos para X") de todas las categorías padre
$args = array(
    'taxonomy'   => 'categoria_producto',
    'orderby'    => 'name',
    'order'      => 'ASC',
    'hide_empty' => false,
    'parent'     => 0,
);
$parent_categories = get_terms($args);

$all_subcategories = array();
foreach ($parent_categories as $parent) {
    $args['parent'] = $parent->term_id;
    $subcategories  = get_terms($args);
    if (!empty($subcategories)) {
        foreach ($subcategories as $subcat) {
            $all_subcategories[] = $subcat;
        }
    }
}
$total = count($all_subcategories);
?>

<div class="relative">
    <div class="swiper repuestos-slider-circles py-6">
        <div class="swiper-wrapper">
            <?php if ($total) : ?>
                <?php foreach ($all_subcategories as $i => $subcategory) :
                    $category_image = get_field('imagen', 'categoria_producto_' . $subcategory->term_id);
                    $image_url      = $category_image ? $category_image['url'] : '';
                    // "Repuestos para rastras" -> prefijo "Repuestos para" + nombre "Rastras"
                    $nombre  = trim(preg_replace('/^repuestos\s+(para\s+)?/i', '', $subcategory->name));
                    $prefijo = $nombre !== $subcategory->name ? 'Repuestos para' : 'Repuestos';
                    $num     = str_pad($i + 1, 2, '0', STR_PAD_LEFT);
                ?>
                    <div class="swiper-slide">
                        <a href="<?php echo esc_url(get_term_link($subcategory)); ?>" class="rep-circle group/rc flex flex-col items-center no-underline">

                            <!-- Círculo -->
                            <div class="relative w-44 h-44 hd:w-48 hd:h-48 flex items-center justify-center">
                                <!-- Órbita punteada que gira en hover -->
                                <svg class="rep-orbit absolute inset-0 w-full h-full" viewBox="0 0 200 200" aria-hidden="true">
                                    <circle cx="100" cy="100" r="97" fill="none" stroke="rgba(22,163,74,0.35)" stroke-width="1" stroke-dasharray="2 6" />
                                    <circle class="rep-orbit-dot" cx="100" cy="3" r="3.5" fill="#16A34A" />
                                </svg>

                                <!-- Aro blanco -->
                                <div class="absolute inset-3 rounded-full bg-white shadow-[0_18px_40px_-18px_rgba(0,0,0,0.35)] ring-1 ring-black/5 transition-transform duration-500 ease-out group-hover/rc:-translate-y-1"></div>

                                <!-- Círculo verde con imagen -->
                                <div class="relative w-[8.25rem] h-[8.25rem] hd:w-36 hd:h-36 rounded-full overflow-hidden flex items-center justify-center bg-gradient-to-br from-[#22c55e] to-[#138F40] shadow-[inset_0_2px_10px_rgba(255,255,255,0.25),inset_0_-8px_20px_rgba(0,0,0,0.15)] transition-all duration-500 ease-out group-hover/rc:-translate-y-1 group-hover/rc:shadow-[inset_0_2px_10px_rgba(255,255,255,0.25),0_0_30px_rgba(22,163,74,0.45)]">
                                    <!-- Brillo superior -->
                                    <div class="absolute -top-1/2 left-0 right-0 h-full rounded-full bg-gradient-to-b from-white/25 to-transparent pointer-events-none"></div>

                                    <?php if ($image_url) : ?>
                                        <img src="<?php echo esc_url($image_url); ?>"
                                            alt="<?php echo esc_attr($subcategory->name); ?>"
                                            class="relative w-[55%] h-[55%] object-contain transition-transform duration-500 ease-out group-hover/rc:scale-110"
                                            loading="lazy" draggable="false">
                                    <?php else : ?>
                                        <svg class="relative w-12 h-12 text-white/80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    <?php endif; ?>
                                </div>

                                <!-- Índice -->
                                <span class="absolute top-2 right-1 font-mono text-[10px] tracking-[0.15em] text-gray-400 bg-white/90 rounded-full px-1.5 py-0.5 ring-1 ring-gray-200">
                                    <?php echo esc_html($num); ?>
                                </span>
                            </div>

                            <!-- Texto -->
                            <div class="mt-5 text-center">
                                <span class="block text-[10px] font-semibold uppercase tracking-[0.22em] text-gray-400 mb-1">
                                    <?php echo esc_html($prefijo); ?>
                                </span>
                                <h3 class="text-gray-900 font-bold text-base hd:text-lg uppercase tracking-wide">
                                    <?php echo esc_html(ucfirst($nombre)); ?>
                                </h3>
                                <span class="mt-2 inline-flex items-center gap-1.5 text-xs font-semibold text-bg-primary opacity-0 -translate-y-1 transition-all duration-300 group-hover/rc:opacity-100 group-hover/rc:translate-y-0">
                                    Ver repuestos
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 12h14M13 6l6 6-6 6" /></svg>
                                </span>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php else : ?>
                <div class="swiper-slide">
                    <div class="flex flex-col items-center">
                        <div class="w-36 h-36 rounded-full bg-gray-100 ring-1 ring-gray-200 flex items-center justify-center">
                            <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3 class="mt-5 text-gray-800 font-semibold">Próximamente</h3>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($total > 1) : ?>
        <!-- Controles -->
        <div class="flex items-center justify-center gap-5 mt-8">
            <button type="button" class="repuestos-circles-prev w-10 h-10 rounded-full ring-1 ring-gray-300 bg-white/70 text-gray-700 flex items-center justify-center hover:bg-gray-900 hover:text-white hover:ring-gray-900 transition-all duration-300" aria-label="Anterior">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
            </button>
            <div class="repuestos-circles-pagination !static !w-auto flex items-center gap-1.5"></div>
            <button type="button" class="repuestos-circles-next w-10 h-10 rounded-full ring-1 ring-gray-300 bg-white/70 text-gray-700 flex items-center justify-center hover:bg-gray-900 hover:text-white hover:ring-gray-900 transition-all duration-300" aria-label="Siguiente">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
            </button>
        </div>
    <?php endif; ?>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof Swiper === 'undefined' || !document.querySelector('.repuestos-slider-circles')) return;
        new Swiper('.repuestos-slider-circles', {
            slidesPerView: 1,
            spaceBetween: 24,
            loop: <?php echo $total > 5 ? 'true' : 'false'; ?>,
            grabCursor: true,
            speed: 700,
            navigation: {
                nextEl: '.repuestos-circles-next',
                prevEl: '.repuestos-circles-prev',
            },
            pagination: {
                el: '.repuestos-circles-pagination',
                clickable: true,
            },
            breakpoints: {
                420: { slidesPerView: 2 },
                700: { slidesPerView: 3 },
                1024: { slidesPerView: 4 },
                1280: { slidesPerView: 5 },
            },
            autoplay: {
                delay: 3000,
                disableOnInteraction: false,
                pauseOnMouseEnter: true,
            },
        });
    });
</script>

<style>
    /* Órbita: gira lento en hover y el punto recorre el círculo */
    .rep-orbit {
        transition: transform 1.2s cubic-bezier(0.65, 0, 0.35, 1), opacity .4s ease;
        opacity: .55;
    }

    .rep-orbit-dot {
        opacity: 0;
        transition: opacity .4s ease;
    }

    .rep-circle:hover .rep-orbit {
        opacity: 1;
        transform: rotate(180deg);
    }

    .rep-circle:hover .rep-orbit-dot {
        opacity: 1;
    }

    @media (prefers-reduced-motion: reduce) {
        .rep-circle:hover .rep-orbit {
            transform: none;
        }
    }

    .repuestos-circles-pagination .swiper-pagination-bullet {
        width: 6px;
        height: 6px;
        margin: 0 !important;
        background: #d1d5db;
        opacity: 1;
        transition: width .3s ease, background-color .3s ease;
    }

    .repuestos-circles-pagination .swiper-pagination-bullet-active {
        width: 22px;
        border-radius: 9999px;
        background: #16A34A;
    }
</style>
