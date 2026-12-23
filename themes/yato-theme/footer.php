
<?php
/* =========================================
   YATO FOOTER 122-OPT
   VERSION OPTIMIZADA
========================================= */

$yato_logo = get_theme_mod('custom_logo');

$yato_description = get_option(
    'yato_description',
    'Fabricamos implementos agrícolas de alta resistencia para el mercado peruano'
);

$yato_address = get_option(
    'yato_contact_address',
    'Av. Principal 123, Arequipa, Perú'
);

$yato_phone = get_option('yato_contact_phone', '');
$yato_email = get_option('yato_contact_email', 'info@yato.com');
$yato_company = get_option('company_name', 'Yato');

$yato_phone_clean = preg_replace('/[^0-9]/', '', $yato_phone);

if (strlen($yato_phone_clean) === 9) {
    $yato_phone_clean = '51' . $yato_phone_clean;
}

$yato_phone_display = strlen(preg_replace('/[^0-9]/', '', $yato_phone)) === 9
    ? '+51 ' . $yato_phone
    : $yato_phone;

$yato_map_url = 'https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d956.8718027742242!2d-71.58090689374531!3d-16.400064059975563!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x91423584f9c323bf%3A0xb3372f0b410b20ea!2sYato!5e0!3m2!1ses-419!2spe!4v1741402190993!5m2!1ses-419!2spe';

/* ICONOS SVG REUTILIZABLES */

$yato_whatsapp_icon = '<path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.76.982.998-3.677-.236-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.9 6.994c-.004 5.45-4.438 9.88-9.888 9.88m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.333.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.333 11.893-11.893 0-3.18-1.24-6.162-3.495-8.411"/>';

$yato_social_whatsapp = preg_replace(
    '/[^0-9]/',
    '',
    get_option('yato_social_whatsapp', '')
);

/* REDES SOCIALES */

$yato_socials = array(

    array(
        'name' => 'Facebook',
        'url' => 'https://www.facebook.com/profile.php?id=61566345553481&locale=es_LA',
        'icon' => '<path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"/>'
    ),

    array(
        'name' => 'Instagram',
        'url' => get_option('yato_social_instagram'),
        'icon' => '<rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="17.5" cy="6.5" r="1.2"/>'
    ),

    array(
        'name' => 'TikTok',
        'url' => get_option('yato_social_tiktok')
            ? 'https://www.tiktok.com/@yato.peru'
            : '',
        'icon' => '<path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/>'
    ),

    array(
        'name' => 'YouTube',
        'url' => 'https://www.youtube.com/@Yato_peru',
        'icon' => '<path d="M21.58 5.4a2.76 2.76 0 0 0-1.94-1.95C17.92 3 12 3 12 3s-5.92 0-7.64.45A2.76 2.76 0 0 0 2.42 5.4C2 7.12 2 12 2 12s0 4.88.42 6.6a2.76 2.76 0 0 0 1.94 1.95C6.08 21 12 21 12 21s5.92 0 7.64-.45a2.8 2.8 0 0 0 1.94-1.95C22 16.88 22 12 22 12s0-4.88-.42-6.6zM9.75 15.02V8.98L15 12l-5.25 3.02z"/>'
    ),

    array(
        'name' => 'X',
        'url' => get_option('yato_social_twitter'),
        'icon' => '<path d="M18.901 1.153h3.68l-8.04 9.19L24 22.846h-7.406l-5.8-7.584-6.638 7.584H.474l8.6-9.83L0 1.154h7.594l5.243 6.932ZM17.61 20.644h2.039L6.486 3.24H4.298Z"/>'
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
?>

<footer
    class="bg-bg-primary text-white relative footer-clip-path pt-32 overflow-hidden"
    id="site-footer">

    <!-- ELEMENTO DECORATIVO SUPERIOR -->

    <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-yellow-400 to-yellow-600"></div>

    <div class="container mx-auto px-5 py-16">

        <!-- SECCION PRINCIPAL -->

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 mb-16">

            <!-- =============================
                 COLUMNA IZQUIERDA
            ============================== -->

            <div class="space-y-0 relative">

                <!-- LOGO -->

                <?php if ($yato_logo): ?>

                    <div class="flex items-center gap-4 absolute -top-10 left-10 z-10">

                        <div class="yato122-logo-box bg-white/10 p-4 rounded-2xl border shadow-lg">

                            <?php
                            echo wp_get_attachment_image(
                                $yato_logo,
                                'full',
                                false,
                                array(
                                    'class' => 'h-16 w-auto object-contain',
                                    'alt' => get_bloginfo('name'),
                                    'loading' => 'lazy',
                                    'decoding' => 'async'
                                )
                            );
                            ?>

                        </div>

                    </div>

                <?php endif; ?>

                <!-- TARJETA EMPRESARIAL -->

                <div class="rounded-2xl overflow-hidden bg-white/10 p-4">

                    <!-- DESCRIPCION -->

                    <div class="yato122-card bg-white p-6 border rounded-t-2xl pt-16">

                        <h4 class="text-green-600 font-bold mb-3">
                            Fabricamos Implementos Agrícolas
                        </h4>

                        <hr class="bg-bg-primary mb-3 h-1 w-20">

                        <p class="text-lg leading-relaxed max-w-2xl font-light">

                            <?php echo esc_html($yato_description); ?>

                        </p>

                    </div>

                    <!-- CONTACTO -->

                    <div class="yato122-card bg-white p-6 border rounded-b-2xl">

                        <h4 class="text-green-600 font-bold mb-3">
                            Contacto
                        </h4>

                        <hr class="bg-bg-primary mb-3 h-1 w-20">

                        <div class="space-y-4">

                            <!-- DIRECCION -->

                            <div class="yato122-contact-row flex items-center gap-4 rounded-xl">

                                <div class="yato122-contact-icon bg-bg-primary p-3 rounded-full">

                                    <svg
                                        class="w-5 h-5 text-white"
                                        fill="currentColor"
                                        viewBox="0 0 20 20"
                                        aria-hidden="true">

                                        <path
                                            fill-rule="evenodd"
                                            d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z"
                                            clip-rule="evenodd"/>

                                    </svg>

                                </div>

                                <p class="font-medium">

                                    <?php echo esc_html($yato_address); ?>

                                </p>

                            </div>

                            <!-- TELEFONO -->

                            <div class="yato122-contact-row flex items-center gap-4 rounded-xl">

                                <div class="yato122-contact-icon bg-bg-primary p-3 rounded-full">

                                    <svg
                                        class="w-5 h-5 text-white"
                                        fill="currentColor"
                                        viewBox="0 0 20 20"
                                        aria-hidden="true">

                                        <path
                                            fill-rule="evenodd"
                                            d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"
                                            clip-rule="evenodd"/>

                                    </svg>

                                </div>

                                <a
                                    href="tel:+<?php echo esc_attr($yato_phone_clean); ?>"
                                    class="font-medium yato122-contact-link">

                                    <?php echo esc_html($yato_phone_display); ?>

                                </a>

                            </div>

                            <!-- CORREO ELECTRONICO -->

                            <div class="yato122-contact-row flex items-center gap-4 rounded-xl">

                                <div class="yato122-contact-icon bg-bg-primary p-3 rounded-full">

                                    <svg
                                        class="w-5 h-5 text-white"
                                        fill="currentColor"
                                        viewBox="0 0 20 20"
                                        aria-hidden="true">

                                        <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>

                                        <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>

                                    </svg>

                                </div>

                                <a
                                    href="mailto:<?php echo esc_attr($yato_email); ?>"
                                    class="font-medium yato122-contact-link">

                                    <?php echo esc_html($yato_email); ?>

                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <!-- =============================
                 COLUMNA DERECHA
                 GOOGLE MAPS
            ============================== -->

            <div class="space-y-8">

                <div class="bg-transparent">

                    <h4 class="text-2xl font-bold text-white mb-6">
                        Nuestra Ubicación
                    </h4>

                    <div class="yato122-map-card bg-bg-primarydark rounded-xl overflow-hidden border border-white/10">

                        <!-- CONTENEDOR DEL MAPA -->

                        <div class="yato122-map-container h-64 md:h-72">

                            <!-- MENSAJE TEMPORAL -->

                            <div
                                class="yato122-map-placeholder"
                                id="yato-map-placeholder">

                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.5"
                                    aria-hidden="true">

                                    <path d="M20 10c0 6-8 11-8 11S4 16 4 10a8 8 0 1 1 16 0z"/>

                                    <circle cx="12" cy="10" r="3"/>

                                </svg>

                                <span>Cargando ubicación...</span>

                                <a
                                    href="https://www.google.com/maps/search/?api=1&query=Yato%2C+Cerro+Colorado%2C+Arequipa"
                                    target="_blank"
                                    rel="noopener noreferrer">

                                    Abrir en Google Maps

                                </a>

                            </div>

                            <!-- MAPA CON CARGA DIFERIDA -->

                            <iframe
                                id="yato-footer-map"
                                data-src="<?php echo esc_url($yato_map_url); ?>"
                                width="100%"
                                height="100%"
                                allowfullscreen
                                referrerpolicy="no-referrer-when-downgrade"
                                title="Ubicación de Yato en Google Maps">
                            </iframe>

                            <noscript>

                                <style>
                                    #yato-footer-map,
                                    #yato-map-placeholder {
                                        display: none;
                                    }
                                </style>

                                <iframe
                                    src="<?php echo esc_url($yato_map_url); ?>"
                                    width="100%"
                                    height="100%"
                                    style="border:0"
                                    loading="lazy"
                                    allowfullscreen
                                    title="Ubicación de Yato en Google Maps">
                                </iframe>

                            </noscript>

                        </div>

                        <!-- DIRECCION DEL MAPA -->

                        <div class="p-4 bg-bg-primary border-t border-white/10">

                            <p class="text-white text-sm font-medium">

                                <?php echo esc_html($yato_address); ?>

                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <!-- =============================
             REDES SOCIALES Y MENU LEGAL
        ============================== -->

        <div class="border-t border-white/20 pt-8 mt-8">

            <div class="flex flex-col md:flex-row justify-between items-center gap-6">

                <!-- REDES SOCIALES -->

                <div>

                    <h5 class="text-white text-base font-bold mb-4 text-center md:text-left">

                        Síguenos en redes sociales

                    </h5>

                    <div class="yato122-socials flex flex-wrap gap-4">

                        <?php foreach ($yato_socials as $social): ?>

                            <?php if (!empty($social['url'])): ?>

                                <a
                                    href="<?php echo esc_url($social['url']); ?>"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    aria-label="<?php echo esc_attr($social['name']); ?>"
                                    class="yato122-social-link bg-bg-primarydark text-white p-3 rounded-full">

                                    <svg
                                        class="w-5 h-5"
                                        fill="currentColor"
                                        viewBox="0 0 24 24"
                                        aria-hidden="true">

                                        <?php
                                        // SVG definidos localmente en este archivo.
                                        echo $social['icon'];
                                        ?>

                                    </svg>

                                </a>

                            <?php endif; ?>

                        <?php endforeach; ?>

                    </div>

                </div>

                <!-- MENU LEGAL -->

                <div class="text-center md:text-right">

                    <div class="flex flex-wrap justify-center md:justify-end gap-4 text-sm">

                        <?php
                        wp_nav_menu(array(
                            'theme_location' => 'menu-principal2',
                            'container' => false,
                            'menu_class' => 'flex flex-wrap justify-center md:justify-end gap-4',
                            'link_class' => 'text-white font-medium hover:text-yellow-300 transition-colors'
                        ));
                        ?>

                    </div>

                    <p class="text-white text-sm mt-4 font-medium">

                        &copy; <?php echo esc_html(wp_date('Y')); ?>

                        <?php echo esc_html($yato_company); ?>.

                        Todos los derechos reservados.

                    </p>

                </div>

            </div>

        </div>

    </div>

</footer>

<!-- =====================================
     BOTON FLOTANTE DE WHATSAPP
====================================== -->

<?php

$wa_phone = preg_replace(
    '/[^0-9]/',
    '',
    get_option('yato_contact_whatsapp', '')
);

if ($wa_phone):

    $wa_message = get_option(
        'yato_whatsapp_message',
        '¡Hola! Me gustaría obtener más información.'
    );

    $wa_url = 'https://wa.me/'
        . $wa_phone
        . '?text='
        . rawurlencode($wa_message);

?>

    <a
        href="<?php echo esc_url($wa_url); ?>"
        target="_blank"
        rel="noopener noreferrer"
        aria-label="Contactar por WhatsApp"
        class="fixed bottom-6 right-6 z-50 flex items-center justify-center whatsapp bg-green-500 text-white rounded-full shadow-lg group js-whatsapp-float">

        <svg
            class="w-9 h-9"
            fill="currentColor"
            viewBox="0 0 24 24"
            aria-hidden="true">

            <?php echo $yato_whatsapp_icon; ?>

        </svg>

        <span class="absolute right-16 bg-gray-900 text-white text-xs font-medium px-3 py-1.5 rounded-lg whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none shadow-md js-whatsapp-label">

            ¡Escríbenos!

        </span>

    </a>

<?php endif; ?>

<style>

/* =========================================
   YATO 122-OPT
   CONFIGURACION GENERAL
========================================= */

#site-footer {

    /* SOMBRAS OPTIMIZADAS */

    --yato122-card-shadow:
        0 5px 16px rgba(0,0,0,.08);

    --yato122-map-shadow:
        0 8px 20px rgba(0,0,0,.12);

    /* COLORES */

    --yato122-hover-color: #eab308;
    --yato122-placeholder-color: #16803d;

    /* VELOCIDAD DE TRANSICIONES */

    --yato122-transition: .3s;

}

/* =========================================
   LOGO
========================================= */

#site-footer .yato122-logo-box {

    background: rgba(255,255,255,.18);

    box-shadow: 0 4px 12px rgba(0,0,0,.10);

}

#site-footer .yato122-logo-box img {

    display: block;

    object-fit: contain;

    max-width: 100%;

}

/* =========================================
   TARJETAS EMPRESARIALES
========================================= */

#site-footer .yato122-card {

    box-shadow: var(--yato122-card-shadow);

    background: #ffffff;

    color: #202020;

}

/* =========================================
   INFORMACION DE CONTACTO
========================================= */

#site-footer .yato122-contact-row {

    min-width: 0;

}

#site-footer .yato122-contact-icon {

    flex-shrink: 0;

}

#site-footer .yato122-contact-row p,
#site-footer .yato122-contact-link {

    min-width: 0;

    overflow-wrap: anywhere;

}

#site-footer .yato122-contact-link {

    color: #202020;

    text-decoration: none;

    transition:
        color var(--yato122-transition) ease;

}

#site-footer .yato122-contact-link:hover {

    color: #16803d;

}

/* =========================================
   MAPA DE GOOGLE
========================================= */

#site-footer .yato122-map-card {

    box-shadow: var(--yato122-map-shadow);

}

#site-footer .yato122-map-container {

    position: relative;

    overflow: hidden;

    background: #e8eee9;

}

/* MAPA */

#yato-footer-map {

    display: block;

    position: relative;

    width: 100%;

    height: 100%;

    border: 0;

    opacity: 0;

    transition: opacity .35s ease;

}

/* MAPA CARGADO */

#yato-footer-map.yato-map-loaded {

    opacity: 1;

}

/* MENSAJE TEMPORAL */

#site-footer .yato122-map-placeholder {

    position: absolute;

    inset: 0;

    display: flex;

    flex-direction: column;

    align-items: center;

    justify-content: center;

    gap: 12px;

    padding: 20px;

    background: #e8eee9;

    color: var(--yato122-placeholder-color);

    text-align: center;

    font-family: Arial, sans-serif;

    font-size: 14px;

    font-weight: 500;

    z-index: 1;

}

#site-footer .yato122-map-placeholder svg {

    width: 36px;

    height: 36px;

}

#site-footer .yato122-map-placeholder a {

    color: #16803d;

    font-size: 13px;

    text-decoration: underline;

}

#site-footer .yato122-map-placeholder[hidden] {

    display: none !important;

}

/* =========================================
   REDES SOCIALES
========================================= */

#site-footer .yato122-social-link {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    flex-shrink: 0;

    transition:

        background-color var(--yato122-transition) ease,

        transform var(--yato122-transition) ease;

}

#site-footer .yato122-social-link svg {

    display: block;

    flex-shrink: 0;

}

@media (hover: hover) {

    #site-footer .yato122-social-link:hover {

        background-color: var(--yato122-hover-color);

        transform: translateY(-4px);

    }

}

#site-footer .yato122-social-link:focus-visible {

    outline: 2px solid #ffffff;

    outline-offset: 4px;

}

/* =========================================
   WHATSAPP
   CONFIGURACION PERSONALIZABLE
========================================= */

.js-whatsapp-float {

    /* DURACION DEL REBOTE */

    --yato-wa-duration: 3s;

    /* ALTURA DEL REBOTE PRINCIPAL */

    --yato-wa-jump: -18px;

    /* ALTURA DEL REBOTE SECUNDARIO */

    --yato-wa-second-jump: -8px;

    /* ESCALA AL PASAR EL MOUSE */

    --yato-wa-hover-scale: 1.10;

    animation:

        yatoWhatsappBounce

        var(--yato-wa-duration)

        infinite;

    transition:

        transform .3s ease,

        background-color .3s ease;

}

/* ANIMACION OPTIMIZADA */

@keyframes yatoWhatsappBounce {

    0%, 60%, 80%, 92%, 100% {

        transform: translateY(0);

    }

    70% {

        transform: translateY(var(--yato-wa-jump));

    }

    86% {

        transform: translateY(var(--yato-wa-second-jump));

    }

}

/* EFECTO HOVER */

@media (hover: hover) {

    .js-whatsapp-float:hover {

        animation: none;

        transform: scale(var(--yato-wa-hover-scale));

        background-color: #16a34a;

    }

}

.js-whatsapp-float:focus-visible {

    animation: none;

    outline: 2px solid #ffffff;

    outline-offset: 4px;

}

.js-whatsapp-float:focus-visible .js-whatsapp-label {

    opacity: 1;

}

/* PAUSAR REBOTE EN PESTAÑAS INACTIVAS */

.js-whatsapp-float.yato-wa-paused {

    animation-play-state: paused;

}

/* =========================================
   OPTIMIZACION PARA CELULARES
========================================= */

@media (max-width: 767px) {

    #site-footer {

        --yato122-card-shadow:
            0 3px 10px rgba(0,0,0,.07);

        --yato122-map-shadow:
            0 4px 12px rgba(0,0,0,.09);

    }

    #site-footer .yato122-socials {

        justify-content: center;

    }

}

/* =========================================
   ACCESIBILIDAD
========================================= */

@media (prefers-reduced-motion: reduce) {

    #site-footer .yato122-social-link,
    #site-footer .yato122-contact-link,
    #yato-footer-map,
    .js-whatsapp-float {

        animation: none !important;

        transition: none !important;

    }

    #site-footer .yato122-social-link:hover,
    .js-whatsapp-float:hover {

        transform: none !important;

    }

}

</style>

<!-- =====================================
     CARGA OPTIMIZADA DEL MAPA
====================================== -->

<script>
(function () {

    'use strict';

    const map = document.getElementById(
        'yato-footer-map'
    );

    const placeholder = document.getElementById(
        'yato-map-placeholder'
    );

    if (!map) return;

    let mapRequested = false;

    function loadMap() {

        if (mapRequested || !map.dataset.src) return;

        mapRequested = true;

        map.addEventListener('load', function () {

            map.classList.add('yato-map-loaded');

            if (placeholder) {

                placeholder.hidden = true;

            }

        }, { once: true });

        map.src = map.dataset.src;

        map.removeAttribute('data-src');

    }

    if ('IntersectionObserver' in window) {

        const mapObserver = new IntersectionObserver(

            function (entries) {

                for (const entry of entries) {

                    if (entry.isIntersecting) {

                        loadMap();

                        mapObserver.disconnect();

                        break;

                    }

                }

            },

            {

                rootMargin: '200px 0px',

                threshold: 0

            }

        );

        mapObserver.observe(map);

    } else {

        loadMap();

    }

})();
</script>

<!-- =====================================
     PAUSAR WHATSAPP EN PESTAÑAS INACTIVAS
====================================== -->

<script>
(function () {

    'use strict';

    const whatsapp = document.querySelector(
        '.js-whatsapp-float'
    );

    if (!whatsapp) return;

    function updateAnimation() {

        whatsapp.classList.toggle(
            'yato-wa-paused',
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

<!-- LIBRERIA EXTERNA SIN BLOQUEAR EL HTML -->

<script
    defer
    src="https://unpkg.com/boxicons@2.1.4/dist/boxicons.js">
</script>

<?php wp_footer(); ?>

</body>
</html>
