<section id="nuestros-repuestos" class="py-16 hd:py-24 relative overflow-hidden bg-gradient-to-b from-bg-primary/[0.07] via-white to-white">
  <!-- Rejilla técnica sutil -->
  <div class="absolute inset-0 pointer-events-none opacity-60" style="background-image: radial-gradient(rgba(22,163,74,0.12) 1px, transparent 1px); background-size: 22px 22px; -webkit-mask-image: radial-gradient(ellipse at center, #000 20%, transparent 70%); mask-image: radial-gradient(ellipse at center, #000 20%, transparent 70%);"></div>

  <!-- Línea superior -->
  <div class="absolute top-0 left-1/2 -translate-x-1/2 w-64 h-px bg-gradient-to-r from-transparent via-bg-primary/40 to-transparent"></div>

  <div class="max-w-7xl mx-auto px-4 relative z-10">
    <!-- Encabezado -->
    <?php get_template_part('template-parts/section-title', null, array('title' => 'Nuestros Repuestos', 'subtitle' => 'Calidad garantizada para tus necesidades', 'class' => 'mb-10 hd:mb-14')); ?>

    <!-- Slider -->
    <?php get_template_part('template-parts/repuestos-slider2'); ?>
  </div>
</section>
