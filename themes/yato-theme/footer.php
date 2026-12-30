<?php
/* =====================================================
   YATO FOOTER 127-B.4.13 - REVISION TECNICA
   GOOGLE MAPS ORIGINAL RESTAURADO
===================================================== */

/* 01. DATOS ORIGINALES DE WORDPRESS */

$yato_logo = get_theme_mod('custom_logo');
$yato_address = get_option('yato_contact_address', '');
$yato_phone = (string) get_option('yato_contact_phone', '');
$yato_email = sanitize_email((string) get_option('yato_contact_email', ''));
$yato_company = get_option('company_name', 'Yato');

$yato_phone_clean = preg_replace('/[^0-9]/', '', $yato_phone);

if (strlen($yato_phone_clean) === 9) {
    $yato_phone_clean = '51' . $yato_phone_clean;
    $yato_phone_display = '+51 ' . $yato_phone;
} else {
    $yato_phone_display = $yato_phone;
}

/* 02. GOOGLE MAPS ORIGINAL */

$yato_map_url = 'https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d956.8718027742242!2d-71.58090689374531!3d-16.400064059975563!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x91423584f9c323bf%3A0xb3372f0b410b20ea!2sYato!5e0!3m2!1ses-419!2spe!4v1741402190993!5m2!1ses-419!2spe';

$yato_directions = 'https://www.google.com/maps/dir/?api=1&destination=Yato%2C+Cerro+Colorado%2C+Arequipa%2C+Peru';

/* 03. ICONOS SVG */

$yato_whatsapp_icon = '<path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.76.982.998-3.677-.236-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.9 6.994c-.004 5.45-4.438 9.88-9.888 9.88m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.333.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.333 11.893-11.893 0-3.18-1.24-6.162-3.495-8.411"/>';

$yato_arrow = '<path d="M6 18L18 6M8 6h10v10"/>';

$yato_phone_icon = '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.12.96.35 1.9.69 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.26a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.69A2 2 0 0 1 22 16.92z"/>';

$yato_email_icon = '<rect x="3" y="5" width="18" height="14" rx="1"/><path d="m3 6 9 7 9-7"/>';

/* 04. WHATSAPP */

$yato_social_whatsapp = preg_replace(
    '/[^0-9]/',
    '',
    (string) get_option('yato_social_whatsapp', '')
);

if (strlen($yato_social_whatsapp) === 9) {
    $yato_social_whatsapp = '51' . $yato_social_whatsapp;
}

$wa_phone = preg_replace(
    '/[^0-9]/',
    '',
    (string) get_option('yato_contact_whatsapp', '')
);

if (strlen($wa_phone) === 9) {
    $wa_phone = '51' . $wa_phone;
}

$wa_message = get_option(
    'yato_whatsapp_message',
    '¡Hola! Me gustaría obtener más información.'
);

$wa_url = $wa_phone
    ? 'https://wa.me/' . $wa_phone . '?text=' . rawurlencode($wa_message)
    : '';

/* 05. REDES SOCIALES */

$yato_socials = array(

    array(
        'name' => 'Facebook',
        'url' => 'https://www.facebook.com/profile.php?id=61566345553481&locale=es_LA',
        'icon' => '<path d="M9.101 23.691v-7.98H6.627v-3.667h2.474v-1.58c0-4.085 1.848-5.978 5.858-5.978.401 0 .955.042 1.468.103a8.68 8.68 0 0 1 1.141.195v3.325a8.623 8.623 0 0 0-.653-.036 26.805 26.805 0 0 0-.733-.009c-.707 0-1.259.096-1.675.309a1.686 1.686 0 0 0-.679.622c-.258.42-.374.995-.374 1.752v1.297h3.919l-.386 2.103-.287 1.564h-3.246v8.245C19.396 23.238 24 18.179 24 12.044c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.628 3.874 10.35 9.101 11.647Z"/>'
    ),

    array(
        'name' => 'Instagram',
        'url' => get_option('yato_social_instagram'),
        'icon' => '<path d="M7.0301.084c-1.2768.0602-2.1487.264-2.911.5634-.7888.3075-1.4575.72-2.1228 1.3877-.6652.6677-1.075 1.3368-1.3802 2.127-.2954.7638-.4956 1.6365-.552 2.914-.0564 1.2775-.0689 1.6882-.0626 4.947.0062 3.2586.0206 3.6671.0825 4.9473.061 1.2765.264 2.1482.5635 2.9107.308.7889.72 1.4573 1.388 2.1228.6679.6655 1.3365 1.0743 2.1285 1.38.7632.295 1.6361.4961 2.9134.552 1.2773.056 1.6884.069 4.9462.0627 3.2578-.0062 3.668-.0207 4.9478-.0814 1.28-.0607 2.147-.2652 2.9098-.5633.7889-.3086 1.4578-.72 2.1228-1.3881.665-.6682 1.0745-1.3378 1.3795-2.1284.2957-.7632.4966-1.636.552-2.9124.056-1.2809.0692-1.6898.063-4.948-.0063-3.2583-.021-3.6668-.0817-4.9465-.0607-1.2797-.264-2.1487-.5633-2.9117-.3084-.7889-.72-1.4568-1.3876-2.1228C21.2982 1.33 20.628.9208 19.8378.6165 19.074.321 18.2017.1197 16.9244.0645 15.6471.0093 15.236-.005 11.977.0014 8.718.0076 8.31.0215 7.0301.0839m.1402 21.6932c-1.17-.0509-1.8053-.2453-2.2287-.408-.5606-.216-.96-.4771-1.3819-.895-.422-.4178-.6811-.8186-.9-1.378-.1644-.4234-.3624-1.058-.4171-2.228-.0595-1.2645-.072-1.6442-.079-4.848-.007-3.2037.0053-3.583.0607-4.848.05-1.169.2456-1.805.408-2.2282.216-.5613.4762-.96.895-1.3816.4188-.4217.8184-.6814 1.3783-.9003.423-.1651 1.0575-.3614 2.227-.4171 1.2655-.06 1.6447-.072 4.848-.079 3.2033-.007 3.5835.005 4.8495.0608 1.169.0508 1.8053.2445 2.228.408.5608.216.96.4754 1.3816.895.4217.4194.6816.8176.9005 1.3787.1653.4217.3617 1.056.4169 2.2263.0602 1.2655.0739 1.645.0796 4.848.0058 3.203-.0055 3.5834-.061 4.848-.051 1.17-.245 1.8055-.408 2.2294-.216.5604-.4763.96-.8954 1.3814-.419.4215-.8181.6811-1.3783.9-.4224.1649-1.0577.3617-2.2262.4174-1.2656.0595-1.6448.072-4.8493.079-3.2045.007-3.5825-.006-4.848-.0608M16.953 5.5864A1.44 1.44 0 1 0 18.39 4.144a1.44 1.44 0 0 0-1.437 1.4424M5.8385 12.012c.0067 3.4032 2.7706 6.1557 6.173 6.1493 3.4026-.0065 6.157-2.7701 6.1506-6.1733-.0065-3.4032-2.771-6.1565-6.174-6.1498-3.403.0067-6.156 2.771-6.1496 6.1738M8 12.0077a4 4 0 1 1 4.008 3.9921A3.9996 3.9996 0 0 1 8 12.0077"/>'
    ),

    array(
        'name' => 'TikTok',
        'url' => get_option('yato_social_tiktok')
            ? 'https://www.tiktok.com/@yato.peru'
            : '',
        'icon' => '<path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/>'
    ),

    array(
        'name' => 'YouTube',
        'url' => 'https://www.youtube.com/@Yato_peru',
        'icon' => '<path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>'
    ),

    array(
        'name' => 'X',
        'url' => get_option('yato_social_twitter'),
        'icon' => '<path d="M14.234 10.162 22.977 0h-2.072l-7.591 8.824L7.251 0H.258l9.168 13.343L.258 24H2.33l8.016-9.318L16.749 24h6.993zm-2.837 3.299-.929-1.329L3.076 1.56h3.182l5.965 8.532.929 1.329 7.754 11.09h-3.182z"/>'
    ),

    array(
        'name' => 'LinkedIn',
        'url' => get_option('yato_social_linkedin'),
        'icon' => '<path d="M19.7 3H4.3A1.3 1.3 0 003 4.3v15.4A1.3 1.3 0 004.3 21h15.4a1.3 1.3 0 001.3-1.3V4.3A1.3 1.3 0 0019.7 3zM8.339 17.3H5.667v-8.59h2.672v8.59zM7.004 7.547A1.547 1.547 0 115.457 6a1.547 1.547 0 011.547 1.547zM17.3 17.3h-2.669v-4.177c0-.996-.017-2.278-1.387-2.278-1.389 0-1.601 1.086-1.601 2.206v4.249h-2.667v-8.59h2.56v1.174h.037c.356-.675 1.227-1.387 2.526-1.387 2.703 0 3.203 1.778 3.203 4.092V17.3z"/>'
    ),

    array(
        'name' => 'WhatsApp',
        'url' => $yato_social_whatsapp
            ? 'https://wa.me/' . $yato_social_whatsapp
            : '',
        'icon' => $yato_whatsapp_icon
    )
);

/* 06. ENLACES RAPIDOS SINCRONIZADOS */

$yf_links = array();
$yf_menu_locations = get_nav_menu_locations();
$yf_menu_id = $yf_menu_locations['menu-principal'] ?? 0;

if ($yf_menu_id) {

    $yf_menu_items = wp_get_nav_menu_items($yf_menu_id);

    if (!empty($yf_menu_items)) {

        foreach ($yf_menu_items as $yf_item) {

            if ((int) $yf_item->menu_item_parent !== 0) {
                continue;
            }

            if (!empty($yf_item->url) && esc_url($yf_item->url)) {
                $yf_links[] = array('label' => $yf_item->title, 'url' => $yf_item->url);
            }
        }
    }
}

?>

<style>

/* =====================================================
   01. CONFIGURACION PERSONALIZABLE
===================================================== */

#site-footer.yato127-footer {

    /* COLORES */

    --yf-green: #16803d;
    --yf-panel-green: #126c35;
    --yf-black: #000000;
    --yf-white: #ffffff;
    --yf-gray: #626262;
    --yf-line: rgba(22,128,61,.20);

    /* TIPOGRAFIA */

    --yf-font: "Segoe UI", Arial, sans-serif;

    /* TITULO PRINCIPAL */

    --yf-title-size: 64px;
    --yf-title-first-weight: 200;
    --yf-title-second-weight: 600;
    --yf-title-spacing: -1.8px;
    --yf-title-line-height: 1.12;
    --yf-title-gap: 3px;

    /* LOGO ORIGINAL */

    --yf-logo-width: 300px;

    /* DIMENSIONES GENERALES */

    --yf-max-width: 100%;
    --yf-side-padding: 5vw;
    --yf-top-padding: 40px;
    --yf-hero-bottom: 40px;
    --yf-hero-gap: 40px;

    /* COLUMNAS */

    --yf-left-width: 42%;
    --yf-right-width: 58%;
    --yf-panel-padding: 40px;
    --yf-panel-cut: 40px;

    /* TITULOS SECUNDARIOS */

    --yf-heading-size: 36px;
    --yf-heading-weight: 400;
    --yf-heading-spacing: -0.8px;
    --yf-heading-bottom: 24px;

    /* INFORMACION DE CONTACTO */

    --yf-label-size: 20px;
    --yf-label-weight: 500;
    --yf-label-color: #16803d;

    --yf-info-size: 21px;
    --yf-info-weight: 400;
    --yf-icon-size: 29px;
    --yf-icon-gap: 18px;
    --yf-contact-spacing: 22px;


    /* ENLACES RAPIDOS */

    --yf-nav-top: 8px;
    --yf-link-size: 18px;
    --yf-link-gap: 30px;
    --yf-link-padding: 15px;

    /* GOOGLE MAPS ORIGINAL */

    --yf-map-height: 320px;
    --yf-map-radius: 0px;
    --yf-address-size: 15px;
    --yf-address-gap: 20px;

    /* BOTON COMO LLEGAR */

    --yf-button-size: 14px;
    --yf-button-padding-v: 12px;
    --yf-button-padding-h: 18px;
    --yf-button-radius: 0px;

    /* REDES SOCIALES */

    --yf-social-size: 42px;
    --yf-social-icon: 20px;
    --yf-social-gap: 12px;

    /* PARTE INFERIOR */

    --yf-bottom-padding: 24px;
    --yf-copyright-size: 13px;

    display: block;
    position: relative;

    width: 100%;
    max-width: none;

    margin: 0;
    padding: 0 !important;

    background: var(--yf-white) !important;
    color: var(--yf-black);

    font-family: var(--yf-font);

    clip-path: none !important;
    box-shadow: none !important;

    overflow: hidden;
}

#site-footer.yato127-footer,
#site-footer.yato127-footer * {
    box-sizing: border-box;
}

#site-footer.yato127-footer::before,
#site-footer.yato127-footer::after {
    content: none !important;
}

#site-footer.yato127-footer .yf-wrapper {
    width: 100%;
    max-width: var(--yf-max-width);
    margin: 0 auto;
}

/* =====================================================
   02. ENCABEZADO PRINCIPAL
===================================================== */

#site-footer.yato127-footer .yf-hero {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: var(--yf-hero-gap);

    padding:
        var(--yf-top-padding)
        var(--yf-side-padding)
        var(--yf-hero-bottom);

    background: #ffffff;
}

#site-footer.yato127-footer h2.yf-title {
    display: block !important;

    flex: 1;
    min-width: 0;

    margin: 0 !important;
    padding: 0 !important;

    font-family: var(--yf-font) !important;
    font-size: var(--yf-title-size) !important;
    line-height: var(--yf-title-line-height) !important;
    letter-spacing: var(--yf-title-spacing) !important;

    text-transform: none !important;
    text-decoration: none !important;
    text-shadow: none !important;

    background: none !important;
    border: none !important;

    opacity: 1 !important;
}

#site-footer.yato127-footer h2.yf-title::before,
#site-footer.yato127-footer h2.yf-title::after,
#site-footer.yato127-footer .yf-title-first::before,
#site-footer.yato127-footer .yf-title-first::after,
#site-footer.yato127-footer .yf-title-second::before,
#site-footer.yato127-footer .yf-title-second::after {
    content: none !important;
    display: none !important;
}

#site-footer.yato127-footer h2.yf-title .yf-title-first,
#site-footer.yato127-footer h2.yf-title .yf-title-second {
    display: block !important;

    margin: 0 !important;
    padding: 0 !important;

    font-family: var(--yf-font) !important;
    font-size: var(--yf-title-size) !important;
    line-height: var(--yf-title-line-height) !important;
    letter-spacing: var(--yf-title-spacing) !important;

    text-transform: none !important;
    text-shadow: none !important;
    text-decoration: none !important;

    background: none !important;
    border: none !important;

    opacity: 1 !important;
}

/* DESDE AREQUIPA */

#site-footer.yato127-footer h2.yf-title .yf-title-first {
    font-weight: var(--yf-title-first-weight) !important;
    color: #000000 !important;
    -webkit-text-fill-color: #000000 !important;
}

/* IMPULSAMOS EL CAMPO */

#site-footer.yato127-footer h2.yf-title .yf-title-second {
    margin-top: var(--yf-title-gap) !important;
    font-weight: var(--yf-title-second-weight) !important;
    color: var(--yf-green) !important;
    -webkit-text-fill-color: var(--yf-green) !important;
}

/* =====================================================
   03. LOGO ORIGINAL DE YATO
===================================================== */

#site-footer.yato127-footer .yf-logo {
    display: flex;
    align-items: center;
    justify-content: center;

    width: var(--yf-logo-width);
    flex-shrink: 0;

    margin: 0;
    padding: 0;

    background: transparent !important;
    border: none !important;
    border-radius: 0 !important;

    box-shadow: none !important;
    backdrop-filter: none !important;
}

#site-footer.yato127-footer .yf-logo img {
    display: block;

    width: 100%;
    max-width: 100%;
    height: auto;

    object-fit: contain;

    margin: 0;
    padding: 0;

    background: transparent !important;
    border: none !important;
    box-shadow: none !important;
    filter: none !important;
}

/* =====================================================
   04. DISTRIBUCION PRINCIPAL
===================================================== */

#site-footer.yato127-footer .yf-layout {
    display: grid;

    grid-template-columns:
        minmax(0, var(--yf-left-width))
        minmax(0, var(--yf-right-width));

    align-items: stretch;

    border-top: 1px solid rgba(22,128,61,.40);
}

/* COLUMNA IZQUIERDA */

#site-footer.yato127-footer .yf-left {
    border-bottom: 1px solid rgba(22,128,61,.40);
    min-width: 0;

    display: flex;
    flex-direction: column;
    justify-content: center;

    padding:
        var(--yf-panel-padding)
        var(--yf-panel-padding)
        var(--yf-panel-padding)
        var(--yf-side-padding);

    background: #ffffff;
    color: #000000;
}

/* COLUMNA DERECHA */

#site-footer.yato127-footer .yf-right {
    min-width: 0;

    padding:
        var(--yf-panel-padding)
        var(--yf-side-padding)
        var(--yf-panel-padding)
        var(--yf-panel-padding);

    background: var(--yf-panel-green) !important;
    color: #ffffff;

    clip-path: polygon(
        0 0,
        100% 0,
        100% calc(100% - var(--yf-panel-cut)),
        calc(100% - var(--yf-panel-cut)) 100%,
        0 100%
    );
}

/* =====================================================
   05. TITULOS SECUNDARIOS
===================================================== */

#site-footer.yato127-footer h3.yf-heading {
    margin: 0 0 var(--yf-heading-bottom) !important;
    padding: 0 !important;

    font-family: var(--yf-font) !important;
    font-size: var(--yf-heading-size) !important;
    font-weight: var(--yf-heading-weight) !important;

    line-height: 1.2 !important;
    letter-spacing: var(--yf-heading-spacing) !important;

    text-transform: none !important;
    text-shadow: none !important;
    text-decoration: none !important;

    border: none !important;
    background: none !important;

    opacity: 1 !important;
}

#site-footer.yato127-footer h3.yf-heading::before,
#site-footer.yato127-footer h3.yf-heading::after {
    content: none !important;
    display: none !important;
}

#site-footer.yato127-footer .yf-left h3.yf-heading {
    color: #000000 !important;
    -webkit-text-fill-color: #000000 !important;
}

#site-footer.yato127-footer .yf-right h3.yf-heading {
    color: #ffffff !important;
    -webkit-text-fill-color: #ffffff !important;
}

/* =====================================================
   06. INFORMACION DE CONTACTO
===================================================== */

#site-footer.yato127-footer .yf-contact-row {
    display: flex;
    align-items: center;

    gap: var(--yf-icon-gap);
    padding: var(--yf-contact-spacing) 0;

    border-bottom: 1px solid var(--yf-line);
}

#site-footer.yato127-footer .yf-contact-icon {
    width: var(--yf-icon-size);
    height: var(--yf-icon-size);

    flex-shrink: 0;
    color: var(--yf-green);
}

#site-footer.yato127-footer .yf-line-icon {
    display: block;

    width: 100%;
    height: 100%;

    fill: none;
    stroke: currentColor;
    stroke-width: 1.6;
    stroke-linecap: round;
    stroke-linejoin: round;
}

#site-footer.yato127-footer .yf-contact-content {
    flex: 1;
    min-width: 0;
}

#site-footer.yato127-footer .yf-contact-label {
    display: block;

    margin-bottom: 5px;

    font-family: var(--yf-font) !important;
    font-size: var(--yf-label-size) !important;
    font-weight: calc(var(--yf-label-weight) - 100) !important;

    line-height: 1.5;
    color: var(--yf-label-color) !important;
}

#site-footer.yato127-footer .yf-contact-value {
    display: block;

    font-family: var(--yf-font) !important;
    font-size: var(--yf-info-size) !important;
    font-weight: var(--yf-info-weight) !important;

    line-height: 1.5;

    color: #000000;
    text-decoration: none;
    overflow-wrap: anywhere;

    transition: color .25s ease;
}

#site-footer.yato127-footer .yf-contact-value:hover {
    color: var(--yf-green);
}

/* =====================================================
   07. ENLACES RAPIDOS
===================================================== */

#site-footer.yato127-footer .yf-nav {
    display: grid;

    grid-template-columns:
        repeat(2, minmax(0, 1fr));

    column-gap: var(--yf-link-gap);

    margin-top: var(--yf-nav-top);
}

#site-footer.yato127-footer .yf-nav-link {
    display: flex;
    align-items: center;
    justify-content: space-between;

    gap: 10px;
    padding: var(--yf-link-padding) 0;

    font-family: var(--yf-font) !important;
    font-size: var(--yf-link-size) !important;
    font-weight: 400;

    color: #000000;
    text-decoration: none;

    border-bottom: 1px solid var(--yf-line);

    transition: color .25s ease;
}

#site-footer.yato127-footer .yf-nav-link span {
    font-size: var(--yf-link-size) !important;
}

#site-footer.yato127-footer .yf-nav-link svg {
    width: 17px;
    height: 17px;

    flex-shrink: 0;
    color: var(--yf-green);

    transition: transform .25s ease;
}

#site-footer.yato127-footer .yf-nav-link:hover {
    color: var(--yf-green);
}

@media (hover: hover) {

    #site-footer.yato127-footer .yf-nav-link:hover svg {
        transform: translate(3px,-3px);
    }
}

/* =====================================================
   08. GOOGLE MAPS ORIGINAL
===================================================== */

#site-footer.yato127-footer .yf-map {
    position: relative;

    width: 100%;
    height: var(--yf-map-height);

    background: #e8eee9;

    border-radius: var(--yf-map-radius);

    overflow: hidden;
}

#site-footer.yato127-footer .yf-map iframe {
    display: block;

    width: 100%;
    height: 100%;

    margin: 0;
    padding: 0;

    border: 0;
    opacity: 1;
}

/* DIRECCION */

#site-footer.yato127-footer .yf-address {
    display: flex;
    align-items: center;
    justify-content: space-between;

    flex-wrap: wrap;

    gap: var(--yf-address-gap);
    margin-top: var(--yf-address-gap);
}

#site-footer.yato127-footer .yf-address p {
    flex: 1 1 220px;

    margin: 0 !important;

    font-family: var(--yf-font) !important;
    font-size: var(--yf-address-size) !important;
    font-weight: 400;

    line-height: 1.6;
    color: #ffffff !important;

    overflow-wrap: anywhere;
}

/* =====================================================
   09. BOTON COMO LLEGAR
===================================================== */

#site-footer.yato127-footer .yf-directions {
    display: inline-flex;
    align-items: center;
    justify-content: center;

    gap: 14px;
    flex-shrink: 0;

    margin-right: 45px;

    padding:
        var(--yf-button-padding-v)
        var(--yf-button-padding-h);

    background: transparent;
    color: #ffffff !important;

    border: 1px solid rgba(255,255,255,.75);
    border-radius: var(--yf-button-radius);

    font-family: var(--yf-font) !important;
    font-size: var(--yf-button-size) !important;
    font-weight: 400;

    text-decoration: none;
    white-space: nowrap;

    transition:
        background-color .25s ease,
        color .25s ease;
}

#site-footer.yato127-footer .yf-directions svg {
    width: 17px;
    height: 17px;
    flex-shrink: 0;
}

#site-footer.yato127-footer .yf-directions:hover {
    background: #ffffff;
    color: var(--yf-panel-green) !important;
}

/* =====================================================
   10. FRANJA SOCIAL - DISEÑO 01
===================================================== */

#site-footer.yato127-footer {

    --ys-background: #ffffff;
    --ys-icon-color: #16803d;
    --ys-hover-color: #105d2c;

    --ys-height: 145px;
    --ys-icon-size: 30px;
    --ys-icon-gap: 25px;

    --ys-side-padding: 5.5vw;
    --ys-title-gap: 35px;

    --ys-title-size: 25px;
    --ys-title-weight: 600;
    --ys-title-color: #16803d;

    --ys-copyright-size: 15px;
    --ys-copyright-weight: 500;
    --ys-copyright-color: #202422;

    --ys-border-size: 1px;
    --ys-border-color: #d6d6d6;

    --ys-transition: .25s;
}

#site-footer.yato127-footer .yf-bottom {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;

    width: 100%;
    min-height: var(--ys-height);

    gap: 30px;

    padding: 25px var(--ys-side-padding);

    background: var(--ys-background);

    border-top: none;

    border-bottom:
        var(--ys-border-size) solid var(--ys-border-color);
}

#site-footer.yato127-footer .yf-social-group {
    display: flex;
    align-items: center;
    flex-wrap: wrap;

    gap: var(--ys-title-gap);
}

#site-footer.yato127-footer .yf-social-title {
    font-family: var(--yf-font) !important;
    font-size: var(--ys-title-size) !important;
    font-weight: var(--ys-title-weight) !important;

    color: var(--ys-title-color) !important;

    line-height: 1 !important;

    align-self: center;
    position: relative;
    top: -2px;

    white-space: nowrap;

    margin: 0;
    padding: 0;
}

#site-footer.yato127-footer .yf-socials {
    display: flex;
    align-items: center;
    flex-wrap: wrap;

    gap: var(--ys-icon-gap);
}

#site-footer.yato127-footer .yf-social-link {
    display: inline-flex;
    align-items: center;
    justify-content: center;

    width: var(--ys-icon-size);
    height: var(--ys-icon-size);

    flex-shrink: 0;

    padding: 0;
    margin: 0;

    color: var(--ys-icon-color) !important;

    background: transparent !important;
    border: none !important;
    border-radius: 0 !important;
    box-shadow: none !important;

    text-decoration: none;

    transition:
        color var(--ys-transition) ease,
        transform var(--ys-transition) ease;
}

#site-footer.yato127-footer .yf-social-link svg {
    display: block;

    width: 100% !important;
    height: 100% !important;

    flex-shrink: 0;

    fill: currentColor;

    transform: scale(var(--ys-icon-scale, 1));
}


/* AJUSTE INDIVIDUAL DE CADA LOGO */

#site-footer.yato127-footer .yf-social-link[aria-label="Facebook"] {
    --ys-icon-scale: 1.10;
}

#site-footer.yato127-footer .yf-social-link[aria-label="Instagram"] {
    --ys-icon-scale: 1.05;
}

#site-footer.yato127-footer .yf-social-link[aria-label="TikTok"] {
    --ys-icon-scale: 0.98;
}

#site-footer.yato127-footer .yf-social-link[aria-label="YouTube"] {
	--ys-icon-scale: 1.10;
}

#site-footer.yato127-footer .yf-social-link[aria-label="X"] {
    --ys-icon-scale: 0.85;
}


@media (hover: hover) {

    #site-footer.yato127-footer .yf-social-link:hover {
        color: var(--ys-hover-color) !important;
        transform: translateY(-3px);
        background: transparent !important;
    }
}

/* COPYRIGHT */

#site-footer.yato127-footer .yf-legal {
    min-width: 0;
    text-align: right;
}

#site-footer.yato127-footer .yf-copyright {
    margin: 0 !important;
    padding: 0;

    font-family: var(--yf-font) !important;
    font-size: var(--ys-copyright-size) !important;
    font-weight: var(--ys-copyright-weight) !important;

    color: var(--ys-copyright-color) !important;

    line-height: 1.5;
}

#site-footer.yato127-footer .yf-legal-menu {
    display: flex;
    justify-content: flex-end;
    flex-wrap: wrap;

    gap: 15px;

    margin: 0 0 8px;
    padding: 0;

    list-style: none;
}

#site-footer.yato127-footer .yf-legal-menu a {
    font-family: var(--yf-font) !important;
    font-size: 13px !important;

    color: var(--ys-copyright-color);
    text-decoration: none;
}

#site-footer.yato127-footer .yf-legal-menu a:hover {
    color: var(--ys-icon-color);
}

@media (max-width: 1100px) {

    #site-footer.yato127-footer {
        --ys-icon-size: 27px;
        --ys-icon-gap: 20px;
        --ys-title-gap: 25px;
        --ys-copyright-size: 13px;
    }
}

@media (max-width: 767px) {

    #site-footer.yato127-footer {
        --ys-height: 160px;
        --ys-icon-size: 27px;
        --ys-icon-gap: 22px;
        --ys-title-size: 17px;
        --ys-title-gap: 20px;
        --ys-copyright-size: 12px;
    }

    #site-footer.yato127-footer .yf-bottom {
        flex-direction: column;
        justify-content: center;
        align-items: center;

        gap: 25px;

        padding: 30px 20px 90px;
    }

    #site-footer.yato127-footer .yf-social-group {
        flex-direction: column;
        align-items: center;
    }

    #site-footer.yato127-footer .yf-socials {
        justify-content: center;
    }

    #site-footer.yato127-footer .yf-legal {
        text-align: center;
    }

    #site-footer.yato127-footer .yf-legal-menu {
        justify-content: center;
    }
}

@media (prefers-reduced-motion: reduce) {

    #site-footer.yato127-footer .yf-social-link {
        transition: none !important;
        transform: none !important;
    }
}

/* =====================================================
   11. WHATSAPP FLOTANTE OPTIMIZADO
===================================================== */

#yato127-whatsapp {

    --wa-size: 76px;
    --wa-icon-size: 36px;
    --wa-right: 24px;
    --wa-bottom: 24px;

    --wa-color: #22c55e;
    --wa-duration: 3s;
    --wa-jump: -18px;
    --wa-second-jump: -8px;

    position: fixed;

    right: var(--wa-right);
    bottom: var(--wa-bottom);

    z-index: 50;

    display: flex;
    align-items: center;
    justify-content: center;

    width: var(--wa-size);
    height: var(--wa-size);

    border-radius: 50%;

    background: var(--wa-color);
    color: #ffffff;

    text-decoration: none;

    box-shadow: 0 4px 12px rgba(0,0,0,.12);

    animation:
        yato127WhatsappBounce
        var(--wa-duration)
        infinite;
}

#yato127-whatsapp svg {
    display: block;

    width: var(--wa-icon-size);
    height: var(--wa-icon-size);

    fill: currentColor;
}

#yato127-whatsapp .yf-wa-label {
    position: absolute;

    right: calc(100% + 10px);

    padding: 7px 12px;

    border-radius: 8px;

    background: #111827;
    color: #ffffff;

    font-family: "Segoe UI", Arial, sans-serif !important;
    font-size: 13px !important;
    font-weight: 600;

    white-space: nowrap;
    pointer-events: none;

    opacity: 0;

    transition: opacity .25s ease;
}

@keyframes yato127WhatsappBounce {

    0%, 60%, 80%, 92%, 100% {
        transform: translateY(0);
    }

    70% {
        transform: translateY(var(--wa-jump));
    }

    86% {
        transform: translateY(var(--wa-second-jump));
    }
}

@media (hover: hover) {

    #yato127-whatsapp:hover {
        animation: none;
        transform: scale(1.08);
        background: #16a34a;
    }

    #yato127-whatsapp:hover .yf-wa-label {
        opacity: 1;
    }
}

#yato127-whatsapp:focus-visible {
    animation: none;
    outline: 2px solid #16803d;
    outline-offset: 4px;
}

#yato127-whatsapp:focus-visible .yf-wa-label {
    opacity: 1;
}

#yato127-whatsapp.yf-wa-paused {
    animation-play-state: paused;
}

/* =====================================================
   12. TABLETS Y PANTALLAS MEDIANAS
===================================================== */

@media (max-width: 1200px) {

    #site-footer.yato127-footer {

        --yf-title-size: 48px;
        --yf-title-spacing: -1.4px;

        --yf-logo-width: 190px;

        --yf-panel-padding: 30px;

        --yf-heading-size: 30px;

        --yf-label-size: 19px;
        --yf-label-weight: 550;
        --yf-label-color: #16803d;

        --yf-info-size: 20px;
        --yf-info-weight: 400;
        --yf-icon-size: 27px;
        --yf-icon-gap: 16px;
        --yf-contact-spacing: 20px;

        --yf-nav-top: 8px;
        --yf-link-size: 12px;
        --yf-link-gap: 20px;

        --yf-map-height: 290px;
        --yf-address-size: 14px;
    }
}

/* =====================================================
   13. DISEÑO PARA CELULARES
===================================================== */

@media (max-width: 767px) {

    #site-footer.yato127-footer {

        --yf-title-size: clamp(26px,7.5vw,36px);
        --yf-title-spacing: -1px;
        --yf-title-gap: 3px;

        --yf-logo-width: 140px;

        --yf-side-padding: 20px;
        --yf-top-padding: 25px;
        --yf-hero-bottom: 30px;
        --yf-hero-gap: 22px;

        --yf-panel-padding: 30px;
        --yf-panel-cut: 25px;

        --yf-heading-size: 28px;
        --yf-heading-bottom: 18px;

        --yf-label-size: 18px;
        --yf-label-weight: 550;
        --yf-label-color: #16803d;

        --yf-info-size: 19px;
        --yf-info-weight: 400;
        --yf-icon-size: 25px;
        --yf-icon-gap: 15px;
        --yf-contact-spacing: 18px;


        --yf-nav-top: 8px;
        --yf-link-size: 15px;
        --yf-link-gap: 20px;
        --yf-link-padding: 14px;

        --yf-map-height: 260px;
        --yf-address-size: 13px;
        --yf-address-gap: 15px;

        --yf-social-size: 38px;
        --yf-social-icon: 18px;
        --yf-social-gap: 10px;

        --yf-bottom-padding: 24px;
    }

    #site-footer.yato127-footer .yf-hero {
        flex-direction: column;
        align-items: flex-start;
    }

    #site-footer.yato127-footer .yf-logo {
        order: -1;
    }

    #site-footer.yato127-footer .yf-layout {
        grid-template-columns: minmax(0,1fr);
    }

    #site-footer.yato127-footer .yf-left,
    #site-footer.yato127-footer .yf-right {

        padding:
            var(--yf-panel-padding)
            var(--yf-side-padding);
    }

    #site-footer.yato127-footer .yf-address {
        flex-direction: column;
        align-items: flex-start;
    }

    #site-footer.yato127-footer .yf-address p {
        flex: initial;
    }

    #site-footer.yato127-footer .yf-directions {
        margin-right: 0;
    }

    #site-footer.yato127-footer .yf-bottom {
        flex-direction: column;
        align-items: center;

        padding:
            var(--yf-bottom-padding)
            var(--yf-side-padding)
            100px;

        gap: 20px;
    }

    #site-footer.yato127-footer .yf-socials {
        justify-content: center;
    }

    #site-footer.yato127-footer .yf-legal {
        text-align: center;
    }

    #site-footer.yato127-footer .yf-legal-menu {
        justify-content: center;
    }

    #yato127-whatsapp {

        --wa-size: 58px;
        --wa-icon-size: 29px;

        --wa-right: 16px;
        --wa-bottom: 18px;

        --wa-jump: -12px;
        --wa-second-jump: -5px;
    }
}

/* =====================================================
   14. ACCESIBILIDAD
===================================================== */

#site-footer.yato127-footer a:focus-visible {
    outline: 2px solid currentColor;
    outline-offset: 4px;
}

@media (prefers-reduced-motion: reduce) {

    #site-footer.yato127-footer *,
    #yato127-whatsapp,
    #yato127-whatsapp * {
        animation: none !important;
        transition: none !important;
    }

    #yato127-whatsapp:hover,
    #site-footer.yato127-footer .yf-social-link:hover,
    #site-footer.yato127-footer .yf-nav-link:hover svg {
        transform: none !important;
    }
}

/* =====================================================
   15. FONDO GRIS VERDOSO CORPORATIVO
===================================================== */

#site-footer.yato127-footer {

    --yf-footer-background: #edf2ed;

    background: var(--yf-footer-background) !important;
}

#site-footer.yato127-footer .yf-hero,
#site-footer.yato127-footer .yf-left,
#site-footer.yato127-footer .yf-bottom {
    background: transparent !important;
}

/* =====================================================
   16. UBICACION - DISEÑO 03-G.1
===================================================== */

#site-footer.yato127-footer {

    --yg-address-size: 19px;
    --yg-pin-size: 30px;
    --yg-pin-gap: 12px;

    --yg-button-size: 17px;
    --yg-button-weight: 500;
    --yg-button-padding-v: 16px;
    --yg-button-padding-h: 22px;
    --yg-button-cut: 15px;

    --yg-button-bg: #ffffff;
    --yg-button-color: #126c35;
    --yg-button-hover: #d9eddd;

    --yg-arrow-size: 19px;
    --yg-arrow-gap: 20px;

    --yg-map-gap: 20px;
    --yg-content-gap: 20px;

    --yg-transition: .35s;
}

#site-footer.yato127-footer .yf-address {
    display: flex;
    align-items: center;
    justify-content: space-between;

    flex-wrap: nowrap;

    gap: var(--yg-content-gap);
    margin-top: var(--yg-map-gap);
}

#site-footer.yato127-footer .yf-address p {
    display: flex;
    align-items: center;

    flex: 1 1 0;

    gap: var(--yg-pin-gap);

    font-size: var(--yg-address-size) !important;
    font-weight: 400 !important;

    line-height: 1.5;

    color: #ffffff !important;

    margin: 0 !important;

    min-width: 0;
}

/* ICONO DE UBICACION */

#site-footer.yato127-footer .yf-address p::before {
    content: "";

    display: block;

    width: var(--yg-pin-size);
    height: var(--yg-pin-size);

    flex-shrink: 0;

    background-color: #ffffff;

    -webkit-mask: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='black' stroke-width='1.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Z'/%3E%3Ccircle cx='12' cy='10' r='3'/%3E%3C/svg%3E") center / contain no-repeat;

    mask: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='black' stroke-width='1.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Z'/%3E%3Ccircle cx='12' cy='10' r='3'/%3E%3C/svg%3E") center / contain no-repeat;
}

/* BOTON COMO LLEGAR */

#site-footer.yato127-footer .yf-directions {
    display: inline-flex;
    align-items: center;
    justify-content: space-between;

    flex-shrink: 0;

    gap: var(--yg-arrow-gap);

    margin: 0 0 0 auto;

    padding:
        var(--yg-button-padding-v)
        var(--yg-button-padding-h);

    background: var(--yg-button-bg) !important;
    color: var(--yg-button-color) !important;

    border: none !important;
    border-radius: 0 !important;

    font-size: var(--yg-button-size) !important;
    font-weight: var(--yg-button-weight) !important;

    text-decoration: none;
    white-space: nowrap;

    clip-path: polygon(
        0 0,
        100% 0,
        100% calc(100% - var(--yg-button-cut)),
        calc(100% - var(--yg-button-cut)) 100%,
        0 100%
    );

    transition:
        background-color var(--yg-transition) ease,
        color var(--yg-transition) ease;
}

#site-footer.yato127-footer .yf-directions svg {
    width: var(--yg-arrow-size);
    height: var(--yg-arrow-size);

    flex-shrink: 0;

    transition: transform var(--yg-transition) ease;
}

@media (hover: hover) {

    #site-footer.yato127-footer .yf-directions:hover {
        background: var(--yg-button-hover) !important;
        color: var(--yg-button-color) !important;
    }

    #site-footer.yato127-footer .yf-directions:hover svg {
        transform: translate(3px, -3px);
    }
}

@media (max-width: 767px) {

    #site-footer.yato127-footer {

        --yg-address-size: 15px;
        --yg-pin-size: 25px;

        --yg-button-size: 15px;
        --yg-button-padding-v: 13px;
        --yg-button-padding-h: 20px;

        --yg-content-gap: 15px;
        --yg-map-gap: 16px;
    }

    #site-footer.yato127-footer .yf-address {
        flex-direction: column;
        align-items: flex-start;
    }

    #site-footer.yato127-footer .yf-directions {
        margin: 0 0 0 auto;
    }
}

@media (prefers-reduced-motion: reduce) {

    #site-footer.yato127-footer .yf-directions,
    #site-footer.yato127-footer .yf-directions svg {
        transition: none !important;
        transform: none !important;
    }
}


/* 17. DESPLAZAMIENTO HORIZONTAL DEL CONTENIDO */

@media (min-width: 768px) {

    #site-footer.yato127-footer .yf-right {

        --yf-content-offset: 20px;

        --yf-content-top: var(--yf-panel-padding);

        padding-top: var(--yf-content-top);

        padding-left: calc(
            var(--yf-panel-padding) + var(--yf-content-offset)
        );

        padding-right: calc(
            var(--yf-side-padding) - var(--yf-content-offset)
        );
    }
}

/* 18. CORTE INDUSTRIAL DEL MAPA */

#site-footer.yato127-footer .yf-map {

    --yf-map-cut: 30px;

    clip-path: polygon(
        0 0,
        calc(100% - var(--yf-map-cut)) 0,
        100% var(--yf-map-cut),
        100% 100%,
        0 100%
    );
}


/* =====================================================
   19. HORARIO DE ATENCION - CORPORATIVO COMPACTO
===================================================== */

/* CONFIGURACION PARA COMPUTADORA */

#site-footer.yato127-footer {

    --yh-background: #dbe8dc;
    --yh-title-color: #16803d;
    --yh-text-color: #000000;

    --yh-title-size: 20px;
    --yh-title-weight: 550;

    --yh-text-size: 16px;
    --yh-text-weight: 400;

    --yh-padding-v: 8px;
    --yh-padding-h: 18px;

    --yh-margin-top: 20px;
    --yh-row-gap: 6px;
    --yh-column-gap: 15px;

    --yh-border-size: 4px;
    --yh-divider-size: 1px;
    --yh-divider-color: rgba(22,128,61,.35);

    --yh-cut: 20px;

    --yh-left-top: 0px;
    --yh-left-bottom: 25px;
}

/* ESPACIOS DE LA COLUMNA IZQUIERDA */

#site-footer.yato127-footer .yf-left {
    padding-top: var(--yh-left-top);
    padding-bottom: var(--yh-left-bottom);
}

/* CONTENEDOR PRINCIPAL */

#site-footer.yato127-footer .yf-hours {
    display: flex;
    align-items: center;

    gap: var(--yh-column-gap);

    margin-top: var(--yh-margin-top);

    padding:
        var(--yh-padding-v)
        var(--yh-padding-h);

    background: var(--yh-background);

    border-left:
        var(--yh-border-size) solid
        var(--yh-title-color);

    clip-path: polygon(
        0 0,
        100% 0,
        100% calc(100% - var(--yh-cut)),
        calc(100% - var(--yh-cut)) 100%,
        0 100%
    );
}

/* TITULO DEL HORARIO */

#site-footer.yato127-footer .yf-hours-title {
    flex: 0 1 auto;
    min-width: 0;
    overflow-wrap: anywhere;

    font-family: var(--yf-font) !important;
    font-size: var(--yh-title-size) !important;
    font-weight: var(--yh-title-weight) !important;

    color: var(--yh-title-color) !important;

    line-height: 1.5;
}

/* CONTENIDO Y LINEA DIVISORIA */

#site-footer.yato127-footer .yf-hours-content {
    display: flex;
    flex-direction: column;

    flex: 1;
    min-width: 0;

    gap: var(--yh-row-gap);

    padding-left: var(--yh-column-gap);

    border-left:
        var(--yh-divider-size) solid
        var(--yh-divider-color);
}

/* DIAS Y HORARIOS */

#site-footer.yato127-footer .yf-hours-row {
    display: flex;
    justify-content: space-between;
    align-items: baseline;
    flex-wrap: wrap;

    gap: 2px 10px;
}

#site-footer.yato127-footer .yf-hours-row span {
    font-family: var(--yf-font) !important;
    font-size: var(--yh-text-size) !important;
    font-weight: var(--yh-text-weight) !important;

    color: var(--yh-text-color) !important;

    line-height: 1.5;
}

/* CONFIGURACION PARA TABLETS */

@media (max-width: 1200px) {

    #site-footer.yato127-footer {

        --yh-background: #dbe8dc;
        --yh-title-color: #16803d;
        --yh-text-color: #000000;

        --yh-title-size: 19px;
        --yh-title-weight: 550;

        --yh-text-size: 15px;
        --yh-text-weight: 400;

        --yh-padding-v: 8px;
        --yh-padding-h: 16px;

        --yh-margin-top: 18px;
        --yh-row-gap: 6px;
        --yh-column-gap: 8px;

        --yh-border-size: 4px;
        --yh-divider-size: 1px;
        --yh-divider-color: rgba(22,128,61,.35);

        --yh-cut: 18px;

        --yh-left-top: 0px;
        --yh-left-bottom: 22px;
    }

    #site-footer.yato127-footer .yf-hours {
        flex-direction: column;
        align-items: stretch;
    }

    #site-footer.yato127-footer .yf-hours-content {
        padding-left: 0;
        padding-top: var(--yh-column-gap);

        border-left: none;

        border-top:
            var(--yh-divider-size) solid
            var(--yh-divider-color);
    }
}

/* CONFIGURACION PARA CELULARES */

@media (max-width: 767px) {

    #site-footer.yato127-footer {

        --yh-background: #dbe8dc;
        --yh-title-color: #16803d;
        --yh-text-color: #000000;

        --yh-title-size: 18px;
        --yh-title-weight: 550;

        --yh-text-size: 15px;
        --yh-text-weight: 400;

        --yh-padding-v: 8px;
        --yh-padding-h: 14px;

        --yh-margin-top: 15px;
        --yh-row-gap: 6px;
        --yh-column-gap: 8px;

        --yh-border-size: 3px;
        --yh-divider-size: 1px;
        --yh-divider-color: rgba(22,128,61,.35);

        --yh-cut: 15px;

        --yh-left-top: 0px;
        --yh-left-bottom: 25px;
    }
}

</style>

<!-- ==================================================
     FOOTER PRINCIPAL
=================================================== -->

<footer id="site-footer" class="yato127-footer">

    <div class="yf-wrapper">

        <!-- ENCABEZADO PRINCIPAL -->

        <div class="yf-hero">

            <h2 class="yf-title">

                <span class="yf-title-first">
                    Desde Arequipa
                </span>

                <span class="yf-title-second">
                    Impulsamos el campo
                </span>

            </h2>

            <?php if ($yato_logo): ?>

                <a
                    class="yf-logo"
                    href="<?php echo esc_url(home_url('/')); ?>"
                    aria-label="YATO - Inicio">

                    <?php
                    echo wp_get_attachment_image(
                        $yato_logo,
                        'full',
                        false,
                        array(
                            'alt' => 'YATO',
                            'loading' => 'lazy'
                        )
                    );
                    ?>

                </a>

            <?php endif; ?>

        </div>

        <!-- DISTRIBUCION PRINCIPAL -->

        <div class="yf-layout">

            <!-- COLUMNA IZQUIERDA -->

            <div class="yf-left">

                <!-- TELEFONO -->

                <?php if ($yato_phone_clean): ?>

                    <div class="yf-contact-row">

                        <div class="yf-contact-icon">

                            <svg
                                class="yf-line-icon"
                                viewBox="0 0 24 24"
                                aria-hidden="true">

                                <?php echo $yato_phone_icon; ?>

                            </svg>

                        </div>

                        <div class="yf-contact-content">

                            <span class="yf-contact-label">
                                Teléfono
                            </span>

                            <a
                                class="yf-contact-value"
                                href="tel:+<?php echo esc_attr($yato_phone_clean); ?>">

                                <?php echo esc_html($yato_phone_display); ?>

                            </a>

                        </div>

                    </div>

                <?php endif; ?>

                <!-- CORREO ELECTRONICO -->

                <?php if ($yato_email): ?>

                    <div class="yf-contact-row">

                        <div class="yf-contact-icon">

                            <svg
                                class="yf-line-icon"
                                viewBox="0 0 24 24"
                                aria-hidden="true">

                                <?php echo $yato_email_icon; ?>

                            </svg>

                        </div>

                        <div class="yf-contact-content">

                            <span class="yf-contact-label">
                                Correo electrónico
                            </span>

                            <a
                                class="yf-contact-value"
                                href="mailto:<?php echo esc_attr($yato_email); ?>">

                                <?php echo esc_html($yato_email); ?>

                            </a>

                        </div>

                    </div>

                <?php endif; ?>

                <!-- ENLACES RAPIDOS -->

                <?php if (!empty($yf_links)): ?>

                    <nav
                        class="yf-nav"
                        aria-label="Enlaces rápidos">

                        <?php foreach ($yf_links as $link): ?>

                            <a
                                class="yf-nav-link"
                                href="<?php echo esc_url($link['url']); ?>">

                                <span>
                                    <?php echo esc_html($link['label']); ?>
                                </span>

                                <svg
                                    class="yf-line-icon"
                                    viewBox="0 0 24 24"
                                    aria-hidden="true">

                                    <?php echo $yato_arrow; ?>

                                </svg>

                            </a>

                        <?php endforeach; ?>

                    </nav>

                <?php endif; ?>


            </div>

            <!-- COLUMNA DERECHA -->

            <div class="yf-right">

                <!-- GOOGLE MAPS ORIGINAL -->

                <div class="yf-map">

                    <iframe
                        src="<?php echo esc_url($yato_map_url); ?>"
                        width="100%"
                        height="320"
                        loading="lazy"
                        allowfullscreen
                        referrerpolicy="no-referrer-when-downgrade"
                        title="Ubicación de YATO en Google Maps">
                    </iframe>

                </div>

                <!-- DIRECCION -->

                <div class="yf-address">

                    <?php if ($yato_address): ?>

                        <p>
                            <?php echo esc_html(preg_replace('/\s+/', ' ', trim($yato_address))); ?>
                        </p>

                    <?php endif; ?>

                    <a
                        class="yf-directions"
                        href="<?php echo esc_url($yato_directions); ?>"
                        target="_blank"
                        rel="noopener noreferrer">

                        Cómo llegar

                        <svg
                            class="yf-line-icon"
                            viewBox="0 0 24 24"
                            aria-hidden="true">

                            <?php echo $yato_arrow; ?>

                        </svg>

                    </a>

                </div>

            </div>

        </div>

        <!-- FRANJA SOCIAL Y COPYRIGHT -->

        <div class="yf-bottom">

            <div class="yf-social-group">

                <span class="yf-social-title">
                    Síguenos
                </span>

                <div class="yf-socials">

                    <?php foreach ($yato_socials as $social): ?>

                        <?php if (!empty($social['url']) && esc_url($social['url'], array('http', 'https'))): ?>

                            <a
                                class="yf-social-link"
                                href="<?php echo esc_url($social['url'], array('http', 'https')); ?>"
                                target="_blank"
                                rel="noopener noreferrer"
                                aria-label="<?php echo esc_attr($social['name']); ?>"
                                title="<?php echo esc_attr($social['name']); ?>">

                                <svg
                                    viewBox="0 0 24 24"
                                    aria-hidden="true">

                                    <?php echo $social['icon']; ?>

                                </svg>

                            </a>

                        <?php endif; ?>

                    <?php endforeach; ?>

                </div>

            </div>

            <div class="yf-legal">

                <p class="yf-copyright">

                    &copy; <?php echo esc_html(wp_date('Y')); ?>
                    <?php echo esc_html($yato_company); ?>.
                    Todos los derechos reservados.

                </p>

            </div>

        </div>

    </div>

</footer>

<!-- ==================================================
     WHATSAPP FLOTANTE
=================================================== -->

<?php if ($wa_url): ?>

    <a
        id="yato127-whatsapp"
        class="whatsapp js-whatsapp-float"
        href="<?php echo esc_url($wa_url); ?>"
        target="_blank"
        rel="noopener noreferrer"
        aria-label="Contactar por WhatsApp">

        <svg
            viewBox="0 0 24 24"
            aria-hidden="true">

            <?php echo $yato_whatsapp_icon; ?>

        </svg>

        <span class="yf-wa-label js-whatsapp-label">

            ¡Escríbenos!

        </span>

    </a>

    <script>
    (function () {

        'use strict';

        const whatsapp = document.getElementById(
            'yato127-whatsapp'
        );

        if (!whatsapp) return;

        function updateAnimation() {

            whatsapp.classList.toggle(
                'yf-wa-paused',
                document.hidden
            );
        }

        document.addEventListener(
            'visibilitychange',
            updateAnimation
        );

        updateAnimation();

    })();
    </script>

<?php endif; ?>

<!-- LIBRERIA CONSERVADA POR COMPATIBILIDAD CON EL TEMA -->

<script
    defer
    src="https://unpkg.com/boxicons@2.1.4/dist/boxicons.js">
</script>

<?php wp_footer(); ?>

</body>
</html>
