<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+TC:wght@100..900&display=swap" rel="stylesheet">

  <?php wp_head(); ?>
  <style>
/* YATO - ENCABEZADO INTELIGENTE */

.main-header.yato-smart-header {
    position: sticky !important;
    top: var(--yato-admin-offset, 0px) !important;
    z-index: 100;
    background: #ffffff !important;

    transition: top 0.35s ease,
                box-shadow 0.35s ease !important;
}

/* Ocultar encabezado al bajar */

.main-header.yato-smart-header.yato-header-hidden {
    top: calc(
        var(--yato-admin-offset, 0px) -
        var(--yato-header-height, 120px)
    ) !important;
}

/* Sombra cuando aparece durante el scroll */

.main-header.yato-smart-header.yato-header-scrolled {
    box-shadow: 0 4px 18px rgba(0, 0, 0, 0.10);
}

/* Accesibilidad */

@media (prefers-reduced-motion: reduce) {
    .main-header.yato-smart-header {
        transition: none !important;
    }
}
  </style>
</head>

<body class="min-h-screen">
  <div
    class="main-header w-full h-auto flex flex-col relative top-0 left-0 z-50 group hover:bg-white/90 transition-all ">
    <?php
    // get_template_part('template-parts/header/header-top');
    ?>
    <?php
    get_template_part('template-parts/header/header-left');
    ?>

  </div>