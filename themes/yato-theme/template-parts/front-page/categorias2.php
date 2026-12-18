<section id="explora-productos" class="py-16 hd:py-24 relative overflow-hidden">
    <!-- Fondo: rejilla técnica muy sutil + halo verde -->
    <div class="absolute inset-0 pointer-events-none" style="background-image: url(&quot;data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' width='160' height='160' fill='none' stroke='%2316A34A' stroke-opacity='0.16' stroke-width='1.2'><path d='M0 40 H50 L66 24 H120'/><path d='M120 24 H160'/><path d='M30 160 V112 L46 96 H96'/><path d='M140 0 V60 L124 76 V100'/><path d='M0 128 H14'/><g fill='%2316A34A' fill-opacity='0.22' stroke='none'><circle cx='120' cy='24' r='3'/><circle cx='96' cy='96' r='3'/><circle cx='124' cy='100' r='3'/><circle cx='14' cy='128' r='3'/></g></svg>&quot;); background-size: 160px 160px; -webkit-mask-image: radial-gradient(ellipse at center, #000 25%, transparent 72%); mask-image: radial-gradient(ellipse at center, #000 25%, transparent 72%);"></div>
    <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-[520px] h-[520px] rounded-full bg-bg-primary/10 blur-[110px] pointer-events-none"></div>

    <div class="relative max-w-7xl mx-auto px-4 hd:px-8">
        <!-- Encabezado de sección -->
        <?php get_template_part('template-parts/section-title', null, array('title' => 'Explora Nuestros Productos', 'subtitle' => 'Categorías de maquinaria', 'class' => 'mb-6 hd:mb-10')); ?>

        <?php
        $categories = get_terms(array(
            'taxonomy'   => 'categoria_producto',
            'hide_empty' => false,
            'parent'     => 0,
        ));
        $total = is_array($categories) ? count($categories) : 0;
        ?>

        <?php if ($total) : ?>
            <div class="swiper categories-stack py-10" data-total="<?php echo (int) $total; ?>">
                <div class="swiper-wrapper">
                    <?php foreach ($categories as $i => $category) :
                        $imagen      = get_field('imagen', 'term_' . $category->term_id);
                        $description = wp_strip_all_tags(term_description($category->term_id));
                        $num         = str_pad($i + 1, 2, '0', STR_PAD_LEFT);
                    ?>
                        <div class="swiper-slide !w-[250px] sm:!w-[290px] hd:!w-[310px]">
                            <a href="<?php echo esc_url(get_term_link($category)); ?>" class="cat-card block no-underline group/card">
                                <div class="cat-card-inner relative flex flex-col h-full bg-white rounded-[28px] overflow-hidden ring-1 ring-gray-200/80 shadow-[0_20px_50px_-20px_rgba(0,0,0,0.25)] transition-all duration-500">

                                    <!-- Borde animado (gusanito) que recorre la card activa -->
                                    <svg class="cat-card-border absolute inset-0 w-full h-full pointer-events-none z-20" aria-hidden="true">
                                        <rect class="cat-card-border-glow" x="1.5" y="1.5" rx="27" ry="27" pathLength="100" />
                                        <rect class="cat-card-border-worm" x="1.5" y="1.5" rx="27" ry="27" pathLength="100" />
                                    </svg>

                                    <!-- Header -->
                                    <div class="relative px-6 pt-6 pb-4">
                                        <div class="flex items-center justify-between mb-4">
                                            <!-- Icono -->
                                            <div class="w-9 h-9 rounded-full ring-1 ring-gray-200 flex items-center justify-center transition-all duration-500 group-hover/card:ring-bg-primary/40">
                                                <span class="cat-card-dot w-2 h-2 rounded-full bg-gray-300 transition-all duration-500"></span>
                                            </div>
                                            <!-- Índice -->
                                            <span class="font-mono text-[11px] tracking-[0.2em] text-gray-400">
                                                <?php echo esc_html($num); ?><span class="text-gray-300">/<?php echo esc_html(str_pad($total, 2, '0', STR_PAD_LEFT)); ?></span>
                                            </span>
                                        </div>

                                        <h3 class="text-gray-900 font-bold text-lg hd:text-xl uppercase tracking-wide mb-3 truncate">
                                            <?php echo esc_html($category->name); ?>
                                        </h3>

                                        <!-- Trazo de circuito -->
                                        <svg class="cat-card-trace block w-28 h-3.5 overflow-visible" viewBox="0 0 112 14" fill="none" aria-hidden="true">
                                            <path class="cat-card-trace-base" d="M4 10 H58 L66 3 H112" />
                                            <path class="cat-card-trace-fill" d="M4 10 H58 L66 3 H112" pathLength="100" />
                                            <circle class="cat-card-trace-dot" cx="4" cy="10" r="3" />
                                        </svg>
                                    </div>

                                    <!-- Imagen -->
                                    <div class="px-4">
                                        <div class="relative aspect-[4/3] rounded-[20px] bg-gradient-to-b from-gray-50 to-gray-100/70 overflow-hidden flex items-center justify-center">
                                            <div class="absolute inset-0 opacity-60" style="background-image: radial-gradient(rgba(0,0,0,0.06) 1px, transparent 1px); background-size: 14px 14px;"></div>
                                            <svg class="cat-card-corner absolute top-3 right-3 w-10 h-10" viewBox="0 0 40 40" fill="none" aria-hidden="true"><path d="M2 4 H24 L36 16 V38" /><circle cx="36" cy="38" r="2.2" /></svg>
                                            <svg class="cat-card-corner absolute bottom-3 left-3 w-10 h-10 rotate-180" viewBox="0 0 40 40" fill="none" aria-hidden="true"><path d="M2 4 H24 L36 16 V38" /><circle cx="36" cy="38" r="2.2" /></svg>
                                            <?php if ($imagen) : ?>
                                                <img src="<?php echo esc_url($imagen['url']); ?>"
                                                    alt="<?php echo esc_attr($category->name); ?>"
                                                    class="relative w-[85%] h-[85%] object-contain drop-shadow-[0_12px_14px_rgba(0,0,0,0.18)] transition-transform duration-700 ease-out group-hover/card:scale-105"
                                                    loading="lazy" draggable="false" />
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <!-- Descripción -->
                                    <div class="flex-1 px-6 pt-4">
                                        <?php if ($description) : ?>
                                            <p class="text-gray-500 text-sm leading-relaxed line-clamp-2">
                                                <?php echo esc_html(wp_trim_words($description, 12)); ?>
                                            </p>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Footer -->
                                    <div class="px-6 pt-4 pb-6 flex items-center justify-between">
                                        <span class="text-[11px] font-semibold uppercase tracking-[0.18em] text-gray-400 group-hover/card:text-gray-900 transition-colors duration-300">
                                            Explorar categoría
                                        </span>
                                        <span class="cat-card-btn w-11 h-11 rounded-full bg-bg-primary text-white shadow-[0_0_16px_rgba(22,163,74,0.45)] flex items-center justify-center transition-all duration-500">
                                            <svg class="w-4 h-4 transition-transform duration-500 group-hover/card:-rotate-45" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M13 6l6 6-6 6" />
                                            </svg>
                                        </span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Controles -->
            <div class="flex items-center justify-center gap-5 mt-10 hd:mt-12">
                <button type="button" class="categories-stack-prev w-10 h-10 rounded-full ring-1 ring-gray-300 text-gray-700 flex items-center justify-center hover:bg-gray-900 hover:text-white hover:ring-gray-900 transition-all duration-300" aria-label="Anterior">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
                </button>
                <div class="categories-stack-pagination !static !w-auto flex items-center gap-1.5"></div>
                <button type="button" class="categories-stack-next w-10 h-10 rounded-full ring-1 ring-gray-300 text-gray-700 flex items-center justify-center hover:bg-gray-900 hover:text-white hover:ring-gray-900 transition-all duration-300" aria-label="Siguiente">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                </button>
            </div>
        <?php endif; ?>
    </div>
</section>

<style>
    .categories-stack {
        overflow: visible;
    }

    .categories-stack .swiper-slide {
        height: auto;
        transition-property: transform, opacity, filter;
    }

    .categories-stack .swiper-slide:not(.swiper-slide-active) {
        filter: saturate(0.6) brightness(0.97);
    }

    .categories-stack .swiper-slide:not(.swiper-slide-active) .cat-card {
        pointer-events: none;
    }

    /* Card activa: glow verde, línea, punto y botón encendidos */
    .categories-stack .swiper-slide-active .cat-card-inner {
        box-shadow: 0 30px 60px -20px rgba(0, 0, 0, 0.35), 0 0 0 1px rgba(22, 163, 74, 0.25), 0 0 40px -8px rgba(22, 163, 74, 0.35);
    }

    /* Trazo de circuito bajo el nombre: gris en reposo, se dibuja en verde en la card activa */
    .cat-card-trace path {
        stroke-width: 2;
        stroke-linejoin: round;
        stroke-linecap: round;
    }

    .cat-card-trace-base {
        stroke: #e5e7eb;
    }

    .cat-card-trace-fill {
        stroke: #16A34A;
        stroke-dasharray: 100 100;
        stroke-dashoffset: 100;
        transition: none;
    }

    .cat-card-trace-dot {
        fill: #d1d5db;
        transition: fill .3s ease;
    }

    .categories-stack .swiper-slide-active .cat-card-trace-fill {
        stroke-dashoffset: 0;
        transition: stroke-dashoffset .8s cubic-bezier(0.65, 0, 0.35, 1) .5s;
    }

    .categories-stack .swiper-slide-active .cat-card-trace-dot {
        fill: #16A34A;
        filter: drop-shadow(0 0 3px rgba(22, 163, 74, 0.9));
    }

    /* Esquinas de circuito en el panel de la imagen */
    .cat-card-corner path {
        stroke: rgba(0, 0, 0, 0.12);
        stroke-width: 1.5;
        stroke-linejoin: round;
        transition: stroke .5s ease;
    }

    .cat-card-corner circle {
        fill: rgba(0, 0, 0, 0.15);
        transition: fill .5s ease;
    }

    .categories-stack .swiper-slide-active .cat-card-corner path {
        stroke: rgba(22, 163, 74, 0.55);
    }

    .categories-stack .swiper-slide-active .cat-card-corner circle {
        fill: #16A34A;
    }

    .categories-stack .swiper-slide-active .cat-card-dot {
        background: #16A34A;
        box-shadow: 0 0 10px rgba(22, 163, 74, 0.9);
    }

    .categories-stack .swiper-slide-active .cat-card:hover .cat-card-btn {
        background: #111827;
        box-shadow: 0 8px 20px -6px rgba(0, 0, 0, 0.45);
    }

    /* Borde que "crece" alrededor de la card del centro hasta cerrarse */
    .cat-card-border rect {
        width: calc(100% - 3px);
        height: calc(100% - 3px);
        fill: none;
        stroke-linecap: round;
    }

    .cat-card-border-worm {
        stroke: #16A34A;
        stroke-width: 2.5;
        stroke-dasharray: 100 100;
        stroke-dashoffset: 100; /* oculto: largo 0 */
        filter: drop-shadow(0 0 4px rgba(22, 163, 74, 0.6));
        transition: none; /* al salir del centro se reinicia */
    }

    .cat-card-border-glow {
        stroke: rgba(22, 163, 74, 0.12);
        stroke-width: 1.5;
    }

    .cat-card-border {
        opacity: 0;
        transition: opacity .4s ease;
    }

    .categories-stack .swiper-slide-active .cat-card-border {
        opacity: 1;
    }

    /* Al llegar al centro: empieza lento, crece y se queda quieto con el borde completo */
    .categories-stack .swiper-slide-active .cat-card-border-worm {
        stroke-dashoffset: 0;
        transition: stroke-dashoffset 0.9s cubic-bezier(0.65, 0, 0.35, 1) .1s;
    }

    @media (prefers-reduced-motion: reduce) {
        .categories-stack .swiper-slide-active .cat-card-border-worm {
            transition: none;
        }
    }

    .categories-stack-pagination .swiper-pagination-bullet {
        width: 6px;
        height: 6px;
        margin: 0 !important;
        background: #d1d5db;
        opacity: 1;
        transition: width .3s ease, background-color .3s ease;
    }

    .categories-stack-pagination .swiper-pagination-bullet-active {
        width: 22px;
        border-radius: 9999px;
        background: #16A34A;
    }
</style>
