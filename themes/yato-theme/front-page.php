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
    <style>
    .yato-home-spacing {
        --yato-section-space: 32px;
        padding-bottom: var(--yato-section-space);
    }

    .yato-home-spacing .yato114-section {
    --y114-padding-bottom: calc(
        var(--yato-section-space) +
        var(--y114-corner-offset)
    ) !important;
}

    .yato-home-contact {
        padding-top: var(--yato-section-space);
    }

    @media (max-width: 1023px) {
        .yato-home-spacing {
            --yato-section-space: 24px;
        }
    }

    @media (max-width: 767px) {
        .yato-home-spacing {
            --yato-section-space: 16px;
        }
    }

    .yato-home-spacing + #site-footer .yf-hero {
        padding-top: 32px;
    }

    @media (max-width: 1023px) {
        .yato-home-spacing + #site-footer .yf-hero {
            padding-top: 24px;
        }
    }

    @media (max-width: 767px) {
        .yato-home-spacing + #site-footer .yf-hero {
            padding-top: 16px;
        }
    }
</style>

<main class="relative yato-home-spacing">
      <section class="pt-0 yato-distributors-section">
<div class="yato-distributors-10b">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap');
/* YATO - DISTRIBUIDORES 10-B */

.yato-distributors-10b {
    container-type: inline-size;
    width: 100%;
    box-sizing: border-box;
    text-align: center;
    font-family: Arial, sans-serif;
    padding: 20px 10px;
    margin: 0 auto;
}

/* Titulo principal */

.yato-distributors-10b .yato-10b-title {
    font-family: Arial, sans-serif !important;
    font-size: min(34px, 4.2cqw) !important;
    font-weight: 800 !important;
    letter-spacing: -0.035em;
    line-height: 1.4;
    color: #17251b !important;
    text-align: center !important;
    white-space: nowrap;
    margin: 0 !important;
    padding: 0 !important;
}

/* Letras verdes con aura */

.yato-10b-title .yato-10b-aura {
    display: inline-block;
    font-family: inherit !important;
    font-size: inherit !important;
    font-weight: inherit !important;
    line-height: inherit !important;
    letter-spacing: inherit !important;
    color: #146b36 !important;
    animation: yatoAura10B 4s ease-in-out infinite;
}

@keyframes yatoAura10B {
    0%, 100% {
        text-shadow:
            0 1px 0 #8de6a9,
            0 3px 6px rgba(22,163,74,0.081);
    }

    50% {
        text-shadow:
            0 1px 0 #baffcd,
            0 4px 8px rgba(22,163,74,0.45),
            0 8px 18px rgba(22,163,74,0.252);
    }
}

/* Subtitulo */

.yato-10b-subtitle {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 11px;
    margin-top: 5px;

    font-family: Arial, sans-serif !important;
    font-size: min(18px, 3.4cqw) !important;
    font-weight: 400 !important;
    letter-spacing: 0.7px;
    color: #68766c !important;
}

.yato-10b-subtitle .yato-10b-message {
    font-family: inherit !important;
    font-size: inherit !important;
    font-weight: inherit !important;
    color: inherit !important;
    white-space: nowrap;
}

/* Lineas decorativas */

.yato-10b-line {
    display: block;
    width: 120px;
    height: 1px;
    flex-shrink: 1;
    background: linear-gradient(
        90deg, transparent, #16803d
    );
}

.yato-10b-line:last-child {
    transform: rotate(180deg);
}

/* Rombos */

.yato-10b-diamond {
    display: block;
    width: 5px;
    height: 5px;
    background: #16803d;
    transform: rotate(45deg);
    flex-shrink: 0;
}

/* Adaptacion para celulares */

@media (max-width: 768px) {
    .yato-10b-subtitle {
        gap: 6px;
        letter-spacing: 0.3px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .yato-10b-title .yato-10b-aura {
        animation: none;
    }
}
/* YATO - DISTRIBUIDORES EN CELULARES */

@media (max-width: 768px) {

    .yato-distributors-10b .yato-10b-title {
        font-size: min(34px, 5cqw) !important;
    }

    .yato-distributors-10b .yato-10b-subtitle {
        font-size: min(18px, 4.3cqw) !important;
    }


}


/* ================================================================
   AJUSTES DEL CLIENTE hechos a mano en style.css (23/12/2026)
   ================================================================ */
.yato-distributors-10b .yato-10b-title,
.yato-distributors-10b .yato-10b-aura {
    font-weight: 700 !important
}

        .yato-distributors-section {
            --yato-brands-top: 32px;
            --yato-brands-middle: 0px;
            --yato-brands-bottom: 8px;
            padding-top: var(--yato-brands-top) !important;
            padding-bottom: var(--yato-brands-bottom) !important;
        }
        .yato-distributors-section .yato-distributors-10b {
            margin: 0 !important;
            padding: 0 !important;
        }
        .yato-distributors-section .yato-10b-title {
            margin: 0 !important;
            padding: 0 !important;
        }
        .yato-distributors-section .scroll-container-marcas {
            margin-top: var(--yato-brands-middle) !important;
            margin-bottom: 0 !important;
        }
        @media (min-width: 768px) and (max-width: 1023px) {
            .yato-distributors-section {
                --yato-brands-top: 24px;
                --yato-brands-bottom: 24px;
            }
        }
        @media (max-width: 767px) {
            .yato-distributors-section {
                --yato-brands-top: 16px;
                --yato-brands-bottom: 16px;
            }
        }
        .yato-distributors-10b .yato-10b-title {
            font-family: 'Outfit', sans-serif !important;
            font-weight: 400 !important;
            color: #222222 !important;
            font-size: 36px !important;
        }
        @media (max-width: 767px) {
            .yato-distributors-10b .yato-10b-title {
                font-size: 23px !important;
            }
        }
    </style>
    <h2 class="yato-10b-title">
        Distribuidores de <span style="font: inherit; background: linear-gradient(90deg, #104b2a, #42ad60); background-clip: text; -webkit-background-clip: text; color: transparent !important; -webkit-text-fill-color: transparent;">marcas internacionales</span>
    </h2>

</div>
        <?php get_template_part('template-parts/marcas-slider'); ?>
      </section>
      
<!--MOSTRAR VIDEO -->

<?php $group = get_field('nosotros'); ?>

<?php if (!empty($group['titulo'])): ?>

<style>
/* =========================================
   YATO - SOBRE NOSOTROS PREMIUM
   ========================================= */

.yato-about-premium {
    position: relative;
    container-type: inline-size;
    width: 100%;
    margin: 0;
    padding: 0;
    overflow: hidden;
    background: #252d37;
}

/* FOTOGRAFIA DEL EQUIPO */

.yato-about-image {
    position: relative;
    width: 100%;
    overflow: hidden;
}

.yato-about-image img {
    display: block;
    width: 100% !important;
    height: auto !important;
    aspect-ratio: auto !important;
    object-fit: contain;
    border-radius: 0 !important;
}

/* DEGRADADO OSCURO DE LA FOTOGRAFIA */

.yato-about-image::after {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(
        to bottom,
        transparent 70%,
        rgba(37,45,55,0.15) 83%,
        rgba(37,45,55,0.65) 95%,
        #252d37 100%
    );
    pointer-events: none;
}

/* CONTENIDO INFERIOR */

.yato-about-content {
    position: relative;
    display: grid;
    grid-template-columns: minmax(0, 1fr) auto;
    align-items: center;
    gap: 3cqw;

    padding: 0 4.2% 3.3% 5.2%;

    background: linear-gradient(
        180deg,
        #252d37,
        #222a34
    );
}

/* TEXTO PEQUEÑO NOSOTROS */

.yato-about-label {
    display: flex;
    align-items: center;
    gap: 22px;

    font-family: Georgia, serif !important;
    font-size: clamp(13px, 1.35cqw, 24px) !important;
    font-weight: 700 !important;
    letter-spacing: 5px;
    color: #ffffff !important;

    margin-bottom: 12px;
}

/* LINEA VERDE AL LADO DE NOSOTROS */

.yato-about-label span {
    display: block;
    width: 7cqw;
    height: 4px;
    background: #16a34a;
}

/* TITULO PRINCIPAL */

.yato-about-premium .yato-about-title {
    font-family: Georgia, serif !important;
    font-size: clamp(26px, 4.05cqw, 76px) !important;
    font-weight: 700 !important;
    line-height: 1.18 !important;

    color: #ffffff !important;
    letter-spacing: -0.035em;

    margin: 0 0 20px !important;
    padding: 0 !important;
}

/* PALABRAS AL CAMPO */

.yato-about-title span {
    font-family: inherit !important;
    font-size: inherit !important;
    font-weight: inherit !important;
    line-height: inherit !important;
    letter-spacing: inherit !important;

    font-style: italic;
    color: #16a34a !important;
    white-space: nowrap;
}

/* DESCRIPCION */

.yato-about-premium .yato-about-description {
    font-family: Arial, sans-serif !important;
    font-size: clamp(15px, 1.5cqw, 28px) !important;
    font-weight: 400 !important;
    line-height: 1.4 !important;

    color: #ffffff !important;
    border-left: 4px solid #16a34a;

    padding-left: 2.4cqw;
    margin: 0 !important;
}

/* BOTON DESCUBRIR MAS */

.yato-about-premium .yato-about-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 20px;

    align-self: end;
    margin-bottom: 2.3cqw;

    padding: 12px 2.1cqw;

    font-family: Arial, sans-serif !important;
    font-size: clamp(14px, 1.45cqw, 26px) !important;
    font-weight: 700 !important;

    color: #ffffff !important;
    background: transparent;
    border: 1.5px solid #ffffff;
    border-radius: 2px;

    text-decoration: none !important;
    white-space: nowrap;

    transition: background 0.3s ease,
                border-color 0.3s ease;
}

.yato-about-button span {
    font-size: inherit !important;
    color: inherit !important;
}

.yato-about-button:hover {
    background: rgba(255,255,255,0.08);
    border-color: #16a34a;
}

/* LINEA VERDE INFERIOR */

.yato-about-bottom {
    width: 100%;
    height: 3cqw;
    border-top: 3px solid #16a34a;
    background: linear-gradient(
        180deg,
        #252d37,
        #303944
    );
}

/* ADAPTACION PARA CELULARES */

@media (max-width: 768px) {

    .yato-about-content {
        grid-template-columns: 1fr;
        padding: 10px 6% 25px;
        gap: 22px;
    }

    .yato-about-label {
        letter-spacing: 3px;
        gap: 15px;
    }

    .yato-about-title {
        margin-bottom: 15px !important;
    }

    .yato-about-description {
        padding-left: 15px;
    }

    .yato-about-premium .yato-about-button {
        justify-self: start;
        margin-bottom: 0;
        padding: 12px 22px;
    }

    .yato-about-bottom {
        height: 15px;
    }
}

@media (max-width: 768px) {
  .yato-about-image {
          height: 210px !important;
          overflow: hidden
  }
  
  .yato-about-image img {
          width: 100% !important;
          height: 100% !important;
          object-fit: cover !important;
          object-position: center center
  }
  
  .yato-about-image::after {
          background: linear-gradient(
              to bottom,
              transparent 90%,
              #252d37 100%
          ) !important
  }
}
    .yato-about-premium {background:radial-gradient(ellipse 85% 260px at 90% 100%,#237745 0%,#232a34 100%) !important;}
    .yato-about-premium .yato-about-image {position:relative; margin-bottom:0 !important; border-bottom:0 !important; background:transparent !important; overflow:hidden; padding-bottom:0 !important;}
    .yato-about-premium .yato-about-image img {display:block;}
    .yato-about-premium .yato-about-image::before {content:none !important;}
    .yato-about-premium .yato-about-image img {mask-image:linear-gradient(to bottom,#000 0%,#000 94%,rgba(0,0,0,.96) 95%,rgba(0,0,0,.82) 96%,rgba(0,0,0,.56) 97%,rgba(0,0,0,.27) 98%,rgba(0,0,0,.07) 99%,transparent 100%) !important; mask-size:100% 100%; mask-repeat:no-repeat;}
    .yato-about-premium .yato-about-image::after {content:none !important;}
    .yato-about-premium .yato-about-content {position:relative; z-index:3;}
    .yato-about-premium .yato-about-content {border-top:0 !important; margin-top:0 !important; box-shadow:none !important;}
    .yato-about-premium .yato-about-content {
        display:flex !important; align-items:center !important; justify-content:space-between !important;
        gap:32px !important; background:transparent !important;
        padding:28px 5% 36px !important; font-family:Outfit,sans-serif !important;
    }
    .yato-about-premium .yato-about-information {flex:1; min-width:0; max-width:none !important;}
    .yato-about-premium .yato-about-label {
        display:flex !important; align-items:center !important; gap:16px;
        font:400 19px/1.4 Outfit,sans-serif !important; letter-spacing:3px !important;
        color:#fff !important; margin:0 0 18px !important;
    }
    .yato-about-premium .yato-about-label span {
        display:block !important; width:72px !important; height:2px !important; flex-shrink:0; align-self:center;
        background:#42ad60 !important; transform-origin:left;
    }
    .yato-about-premium .yato-about-title {
        font:400 clamp(30px,4vw,58px)/1.15 Outfit,sans-serif !important;
        color:#fff !important; margin:0 !important; padding:0 !important;
    }
    .yato-about-premium .yato-about-title span {
        display:inline !important; font:500 1em/1.15 Outfit,sans-serif !important;
        color:#65c87e !important;
    }
    .yato-about-premium .yato-about-button {
        display:inline-flex !important; align-items:center; justify-content:center;
        flex:0 0 auto; width:72px !important; height:72px !important;
        padding:16px !important; margin:0 !important; border:3px solid #fff !important; border-radius:50% !important;
        background:transparent !important; box-shadow:none !important; color:#fff !important;
    }
    .yato-about-premium .yato-about-button svg {width:100%; height:auto; transition:transform .3s ease;}
    .yato-about-premium .yato-about-button:hover svg {transform:translateX(4px);}
    .yato-about-premium .yato-about-button:focus-visible {outline:2px solid #8bc99b;}
    .yato-about-premium .yato-about-bottom {display:none !important;}
    .yato-about-premium .yato-about-content.yato-visible .yato-about-label span {animation:yatoAboutLine .7s ease both;}
    .yato-about-premium .yato-about-content.yato-visible .yato-about-title {animation:yatoAboutTitle .7s ease both;}
    @keyframes yatoAboutLine {from{transform:scaleX(0)}to{transform:scaleX(1)}}
    @keyframes yatoAboutTitle {from{opacity:0;transform:translateY(12px)}to{opacity:1;transform:translateY(0)}}
    @media(max-width:1023px) {
        .yato-about-premium .yato-about-content {gap:20px !important; padding:24px 5% 30px !important;}
    }
    @media(max-width:767px) {
        .yato-about-premium .yato-about-content {flex-direction:row !important; gap:12px !important; padding:22px 5% 28px !important;}
        .yato-about-premium .yato-about-label {font-size:19px !important; letter-spacing:3px !important; margin-bottom:12px !important;}
        .yato-about-premium .yato-about-label span {width:44px !important;}
        .yato-about-premium .yato-about-title {font-size:clamp(25px,6vw,36px) !important;}
        .yato-about-premium .yato-about-button {width:48px !important; height:48px !important; padding:10px !important;}
    }
    @media(prefers-reduced-motion:reduce) {
        .yato-about-premium .yato-about-content * {animation:none !important; transition:none !important;}
    }
</style>
<section class="yato-about-premium">

    <div class="yato-about-image">
        <img
            src="<?= esc_url($group['imagen']['url']) ?>"
            alt="<?= esc_attr($group['imagen']['alt']) ?>"
        >
    </div>

    <div class="yato-about-content">
        <div class="yato-about-information">
            <h2 class="yato-about-title">Nuestra gente, <span>nuestra fuerza.</span></h2>
        </div>
        <a href="<?= esc_url($group['link']) ?>" class="yato-about-button" aria-label="Descubre quienes somos">
            <svg viewBox="0 0 60 36" fill="none" stroke="currentColor" stroke-width="4" aria-hidden="true"><path d="M3 18H55M41 4L55 18L41 32"/></svg>
        </a>
    </div>
</section>
<script>
(function(){
    const el=document.querySelector('.yato-about-premium .yato-about-content');
    if(!el || !('IntersectionObserver' in window)) return;
    const observer=new IntersectionObserver(function(entries){
        if(entries[0].isIntersecting){el.classList.add('yato-visible');observer.disconnect();}
    },{threshold:0.15});
    observer.observe(el);
})();
</script>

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
		<div class="yato-home-contact">
      		<?php get_template_part('template-parts/contact-form'); ?>
		</div>
      <!--END CONTACT-->



    </main>
  <?php endwhile;
endif;
?>



<style>
@import url('https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&display=swap');
.yato-home-spacing, #site-footer {
    font-family: 'Outfit', sans-serif;
    --yf-font: 'Outfit', sans-serif;
    --y114-font: 'Outfit', sans-serif;
}
.yato-home-spacing.yato-home-spacing.yato-home-spacing :is(h1,h2,h3,h4,h5,h6,p,a,button,label,input,textarea,select,option,li,span,strong,small):not([class*="icon"]):not([class*="dashicons"]):not([class*="fa-"]),
#site-footer#site-footer :is(h1,h2,h3,h4,h5,h6,p,a,button,label,li,span,strong,small):not([class*="icon"]):not([class*="dashicons"]):not([class*="fa-"]) {
    font-family: 'Outfit', sans-serif !important;
}
/* El tamaño responsive de Implementos se controla en categorias2.php. */
/* Restaurar la geometria original de los numeros delineados. */
.yato-home-spacing.yato-home-spacing.yato-home-spacing .yato111-section .yato111-number,
.yato-home-spacing.yato-home-spacing.yato-home-spacing .yato111-section .yato111-number * {
    font-family: Arial, sans-serif !important;
}
/* Mantener las dos filas del horario sin cambiar el tamano nominal. */
@media (min-width: 1201px) {
    #site-footer#site-footer.yato127-footer .yf-hours {
        gap: 10px;
    }
    #site-footer#site-footer.yato127-footer .yf-hours-content {
        padding-left: 10px;
    }
    #site-footer#site-footer.yato127-footer .yf-hours-row {
        flex-wrap: nowrap;
        gap: 6px;
    }
    #site-footer#site-footer.yato127-footer .yf-hours-row span {
        white-space: nowrap;
        letter-spacing: -0.35px;
    }
}
</style>
<?php get_footer(); ?>