<?php get_header(); ?>

<?php
get_template_part('template-parts/front-page/header-banner');
?>

<?php
if (have_posts()):
  while (have_posts()):
    the_post();
    $services_data = get_field('services');
    $ambiental = get_field('responsabilidad_ambiental');
    $header_data = get_field('header');
    $marcas_data = get_field('marcas_galeria');
    ?>
    <main class=" pb-20 hd:pb-32 relative">
      <section class="pt-0">
<div class="yato-distributors-10b">

    <h2 class="yato-10b-title">
        Distribuidores de
        <span class="yato-10b-aura">marcas internacionales</span>
    </h2>

    <div class="yato-10b-subtitle">

        <span class="yato-10b-line"></span>
        <span class="yato-10b-diamond"></span>

        <span class="yato-10b-message">
            Calidad mundial, confianza local.
        </span>

        <span class="yato-10b-diamond"></span>
        <span class="yato-10b-line"></span>

    </div>

</div>
        <?php get_template_part('template-parts/marcas-slider'); ?>
      </section>
      
<!--MOSTRAR VIDEO -->

<?php $group = get_field('nosotros'); ?>

<?php if (!empty($group['titulo'])): ?>

<section class="yato-about-premium">

    <div class="yato-about-image">
        <img
            src="<?= esc_url($group['imagen']['url']) ?>"
            alt="<?= esc_attr($group['imagen']['alt']) ?>"
        >
    </div>

    <div class="yato-about-content">

        <div class="yato-about-information">

            <div class="yato-about-label">
                NOSOTROS <span></span>
            </div>

            <h2 class="yato-about-title">
                Compromiso que impulsa
                <span>al campo</span>
            </h2>

            <p class="yato-about-description">
                En YATO somos un equipo de profesionales
                comprometidos con brindar soluciones
                confiables y de calidad que impulsan
                la productividad del campo.
            </p>

        </div>

        <a href="<?= esc_url($group['link']) ?>"
           class="yato-about-button">
            Descubrir más <span>→</span>
        </a>

    </div>

    <div class="yato-about-bottom"></div>

</section>

<?php endif; ?>

<!--END VIDEO -->

      <!--MOSTRAR CATEGOIRIAS-->
      <?php get_template_part('template-parts/front-page/categorias2'); ?>
      <!--END MOSTRAR CATEGOIRIAS-->
      <!--REPUESTOS-->
      <?php get_template_part('template-parts/front-page/repuestos2'); ?>
      <!--END REPUESTOS-->
      <!--BLOG-->
      <?php get_template_part('template-parts/front-page/blog'); ?>

      <!--MARCAS GALERIA-->
      <!-- <?php get_template_part('template-parts/front-page/marcas-galeria'); ?> -->
      <!--END MARCAS GALERIA-->
      <!--CONTACT-->
      <?php get_template_part('template-parts/contact-form'); ?>
      <!--END CONTACT-->



    </main>
  <?php endwhile;
endif;
?>



<?php get_footer(); ?>