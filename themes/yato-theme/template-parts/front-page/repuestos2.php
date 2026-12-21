<section class="py-16 hd:py-24 relative"
         style="background: #ffffff;">

    <div class="max-w-7xl mx-auto px-4 relative z-10">

        
<!-- ENCABEZADO YATO 75-D -->
<div class="yato75d-heading">

    <div class="yato75d-exhibit">

        <div class="yato75d-bars" aria-hidden="true">
            <span></span>
            <span></span>
            <span></span>
        </div>

        <div class="yato75d-copy">

            <h2>Explora nuestros repuestos</h2>

            <p>Soluciones para maquinaria agrícola.</p>

        </div>

    </div>

</div>

<style>

/* CONFIGURACIÓN DEL DISEÑO 75-D */

.yato75d-heading {
    --yato75d-green: #16803d;
    --yato75d-title-size: 36px;
    --yato75d-title-weight: 700;
    --yato75d-subtitle-size: 16px;
    --yato75d-bar-height: 45px;
    --yato75d-bar-width: 15px;
    --yato75d-bar-gap: 5px;
    --yato75d-angle: -17deg;
    --yato75d-duration: 3.6s;
    --yato75d-delay: 0.3s;
    --yato75d-separator: 1px;
    --yato75d-distance: 19px;

    display: flex;
    justify-content: center;
    align-items: center;
    width: 100%;
    margin-bottom: 10px;
    padding: 15px 0 5px;
    font-family: Arial, sans-serif;
}

/* DISTRIBUCIÓN DEL ENCABEZADO */

.yato75d-exhibit {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: var(--yato75d-distance);
    max-width: 100%;
}

/* BARRAS INCLINADAS */

.yato75d-bars {
    display: flex;
    align-items: center;
    gap: var(--yato75d-bar-gap);
    padding: 0 5px;
    flex-shrink: 0;
}

.yato75d-bars span {
    display: block;
    width: var(--yato75d-bar-width);
    height: var(--yato75d-bar-height);

    transform: skewX(var(--yato75d-angle));

    background: linear-gradient(
        180deg,
        var(--yato75d-green) 0%,
        var(--yato75d-green) 45%,
        #c1e0c9 50%,
        #c1e0c9 100%
    );

    background-size: 100% 220%;

    animation: yato75d-energy
        var(--yato75d-duration)
        linear infinite;
}

/* RETRASO ENTRE BARRAS */

.yato75d-bars span:nth-child(2) {
    animation-delay: var(--yato75d-delay);
}

.yato75d-bars span:nth-child(3) {
    animation-delay: calc(var(--yato75d-delay) * 2);
}

/* ANIMACIÓN ASCENDENTE */

@keyframes yato75d-energy {

    0% {
        background-position: 0 100%;
    }

    60%, 100% {
        background-position: 0 0;
    }

}

/* LÍNEA VERTICAL Y TEXTOS */

.yato75d-copy {
    border-left: var(--yato75d-separator) solid #b9d7c1;
    padding-left: 13px;
    text-align: left;
    min-width: 0;
}

/* TÍTULO PRINCIPAL */

.yato75d-copy h2 {
    font-family: Arial, sans-serif !important;
    font-size: var(--yato75d-title-size) !important;
    font-weight: var(--yato75d-title-weight) !important;
    line-height: 1.15 !important;
    letter-spacing: -0.7px;
    color: #254a34 !important;
    margin: 0 !important;
    padding: 0 !important;
}

/* SUBTÍTULO */

.yato75d-copy p {
    font-family: Arial, sans-serif !important;
    font-size: var(--yato75d-subtitle-size) !important;
    font-weight: 400 !important;
    line-height: 1.4;
    color: #526359 !important;
    margin: 6px 0 0 !important;
    padding: 0 !important;
}

/* ADAPTACIÓN PARA COMPUTADORAS GRANDES */

@media (min-width: 1280px) {

    .yato75d-heading {
        margin-bottom: 10px;
    }

}

/* ADAPTACIÓN PARA CELULARES */

@media (max-width: 767px) {

    .yato75d-heading {
        margin-bottom: 30px;
        padding: 12px 0;

        --yato75d-title-size: 23px;
        --yato75d-subtitle-size: 11px;
        --yato75d-bar-height: 30px;
        --yato75d-bar-width: 10px;
        --yato75d-distance: 10px;
    }

    .yato75d-copy {
        padding-left: 10px;
    }

}

/* ACCESIBILIDAD */

@media (prefers-reduced-motion: reduce) {

    .yato75d-bars span {
        animation: none;
        background: var(--yato75d-green);
    }

}

</style>
		<!-- CARRUSEL YATO 53-I6 -->
<div class="relative">
    <?php get_template_part('template-parts/repuestos-slider2'); ?>
</div>
