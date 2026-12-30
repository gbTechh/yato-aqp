<?php
/**
 * YATO CORP
 * FORMULARIO DE CONTACTO
 * VERSION 119-D.3
 */

$phone = get_option('yato_contact_phone');
$email = get_option('yato_contact_email');
$address = get_option('yato_contact_address');

$yato_socials = array(

    array(
        'name' => 'Facebook',
        'url' => get_option('yato_social_facebook'),
        'viewbox' => '2 2 20 20',
        'icon' => '<path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"/>'
    ),

        array(
        'name' => 'Instagram',
        'url' => get_option('yato_social_instagram'),
        'viewbox' => '0 0 24 24',
        'icon' => '<path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.227-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.229 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.059 1.689.073 4.948.073 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.281.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.779-6.98-6.979C15.668.014 15.259 0 12 0z"/>
        <path d="M12 5.838a6.162 6.162 0 1 0 0 12.324 6.162 6.162 0 0 0 0-12.324zm0 10.162a4 4 0 1 1 0-8 4 4 0 0 1 0 8z"/>
        <circle cx="18.406" cy="5.595" r="1.44"/>'
    ),

    array(
        'name' => 'TikTok',
        'url' => get_option('yato_social_tiktok'),
        'viewbox' => '0 0 24 24',
        'icon' => '<path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/>'
    ),

    array(
        'name' => 'YouTube',
        'url' => get_option('yato_social_youtube'),
        'viewbox' => '0 0 24 24',
        'icon' => '<path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"/>'
    ),

    array(
        'name' => 'X',
        'url' => get_option('yato_social_twitter'),
        'viewbox' => '0 0 24 24',
        'icon' => '<path d="M18.901 1.153h3.68l-8.04 9.19L24 22.846h-7.406l-5.8-7.584-6.638 7.584H.474l8.6-9.83L0 1.154h7.594l5.243 6.932ZM17.61 20.644h2.039L6.486 3.24H4.298Z"/>'
    )

);

$yato_socials = array_filter(
    $yato_socials,
    static function ($social) {
        return !empty($social['url'])
            && esc_url($social['url']) !== '';
    }
);
?>

<div class="yato113-contact max-w-6xl mx-auto">

    <div class="yato117-layout">

        <!-- =================================
             PANEL IZQUIERDO
        ================================= -->

        <div class="yato113-info">

            <h2 class="yato118-title">
                Estamos<span>cerca de ti.</span>
            </h2>

            <!-- INFORMACION DE CONTACTO -->

            <div class="yato119-contact-list">

                <!-- OFICINA -->

                <div class="yato119-item yato119-office">

                    <div class="yato117-contact-icon">

                        <svg xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            aria-hidden="true">

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>

                        </svg>

                    </div>

                    <div class="yato119-content">

                        <h3>Oficina</h3>

                        <p>
                            <?php echo nl2br(esc_html($address)); ?>
                        </p>

                    </div>

                </div>

                <!-- CORREO ELECTRONICO -->

                <div class="yato119-item yato119-email">

                    <div class="yato117-contact-icon">

                        <svg xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            aria-hidden="true">

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>

                        </svg>

                    </div>

                    <div class="yato119-content">

                        <h3>Correo Electrónico</h3>

                        <p>
                            <?php echo esc_html($email); ?>
                        </p>

                    </div>

                </div>

                <!-- TELEFONO -->

                <div class="yato119-item yato119-phone">

                    <div class="yato117-contact-icon">

                        <svg xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            aria-hidden="true">

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>

                        </svg>

                    </div>

                    <div class="yato119-content">

                        <h3>Teléfono</h3>

                        <p>
                            Celular:
                            <?php
                            if (!empty($phone)) {
                                echo esc_html(
                                    (preg_match('/^(?:\+?51)[\s-]*9(?:[\s-]*\d){8}$/', trim($phone)) ? '+' . ltrim(trim($phone), '+') : '+51 ' . ltrim(trim($phone), '+'))
                                );
                            }
                            ?>
                        </p>

                    </div>

                </div>

            </div>

            <!-- =================================
                 REDES SOCIALES
                 DISENO CENTRADO
            ================================= -->

            <?php if (!empty($yato_socials)): ?>

                <div class="yato119-social-section">

                    <h3 class="yato119-social-title">
                        Nuestras <span>redes sociales</span>
                    </h3>

                    <div class="yato117-social">

                        <?php foreach ($yato_socials as $social): ?>

                            <a href="<?php echo esc_url($social['url']); ?>"
                                target="_blank"
                                rel="noopener noreferrer"
                                aria-label="<?php echo esc_attr($social['name']); ?>"
                                class="yato119-social-link">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                    viewBox="<?php echo esc_attr($social['viewbox']); ?>"
                                    fill="currentColor"
                                    aria-hidden="true"
                                    focusable="false">

                                    <?php echo $social['icon']; ?>

                                </svg>

                            </a>

                        <?php endforeach; ?>

                    </div>

                </div>

            <?php endif; ?>

        </div>

        <!-- =================================
             PANEL DERECHO
             FORMULARIO DE CONTACTO
        ================================= -->

        <div class="yato113-form">

            <h2 class="text-2xl font-bold text-bg-primary mb-8">
                Impulsemos tu próximo desafío
            </h2>

            <?php if (isset($_GET['mensaje']) && $_GET['mensaje'] === 'enviado'): ?>

                <div class="bg-green-100 border border-green-400 text-bg-primary px-4 py-3 rounded mb-6"
                    role="alert">

                    <p>
                        ¡Gracias! Tu mensaje ha sido enviado exitosamente.
                    </p>

                </div>

            <?php endif; ?>

            <form id="contactForm"
                class="space-y-3"
                method="POST">

                <div class="yato119-form-grid">

                    <div>

                        <label for="nombre"
                            class="block text-sm font-medium text-gray-700 mb-1">
                            Nombre
                        </label>

                        <input type="text"
                            name="nombre"
                            id="nombre"
                            placeholder="Tu nombre"
                            autocomplete="name"
                            required
                            class="yato117-field">

                    </div>

                    <div>

                        <label for="compania"
                            class="block text-sm font-medium text-gray-700 mb-1">
                            Compañía
                        </label>

                        <input type="text"
                            name="compania"
                            id="compania"
                            placeholder="Nombre de tu empresa"
                            autocomplete="organization"
                            class="yato117-field">

                    </div>

                </div>

                <div class="yato119-form-grid">

                    <div>

                        <label for="celular"
                            class="block text-sm font-medium text-gray-700 mb-1">
                            Celular
                        </label>

                        <input type="tel"
                            name="celular"
                            id="celular"
                            placeholder="Tu número de contacto"
                            autocomplete="tel"
                            class="yato117-field">

                    </div>

                    <div>

                        <label for="email"
                            class="block text-sm font-medium text-gray-700 mb-1">
                            Correo electrónico
                        </label>

                        <input type="email"
                            name="email"
                            id="email"
                            placeholder="Tu correo electrónico"
                            autocomplete="email"
                            required
                            class="yato117-field">

                    </div>

                </div>

                <div>

                    <label for="asunto"
                        class="block text-sm font-medium text-gray-700 mb-1">
                        Asunto
                    </label>

                    <input type="text"
                        name="asunto"
                        id="asunto"
                        placeholder="Motivo de tu consulta"
                        required
                        class="yato117-field">

                </div>

                <div>

                    <label for="mensaje"
                        class="block text-sm font-medium text-gray-700 mb-1">
                        Mensaje
                    </label>

                    <textarea
                        name="mensaje"
                        id="mensaje"
                        placeholder="Cuéntanos cómo podemos ayudarte..."
                        rows="5"
                        required
                        class="yato117-field"></textarea>

                </div>

                <?php wp_nonce_field('submit_mensaje', 'mensaje_nonce'); ?>

                <div>

                    <button type="submit" class="yato117-send">

                        <span>Enviar mensaje</span>

                        <svg viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true">

                            <path d="M6 18L18 6M8 6h10v10"/>

                        </svg>

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<style>

/* =========================================
   YATO 119-D.3
   01. CONFIGURACION GENERAL
   COMPUTADORA - TABLET - CELULAR
========================================= */

.yato113-contact {

    /* TIPOGRAFIA */

    --yf-font: "Segoe UI", Arial, sans-serif;

    /* COLORES */

    --yato117-green: #149e46;
    --yato117-button-green: #16803d;
    --yato117-button-hover: #105d2c;
    --yato117-background: #F8FAF8;

    /* CORTES DIAGONALES */

    --yato117-cut: 55px;
    --yato117-button-cut: 16px;

    /* DISTRIBUCION DE PANELES */

    --yato119-info-width: 40%;
    --yato119-form-width: 60%;
    --yato119-panel-padding: 48px;

    /* TITULO PRINCIPAL */

    --yato117-title-size: 40px;
    --yato117-title-weight: 300;
    --yato118-title-bold: 750;
    --yato118-title-gap: 3px;
    --yato119-title-bottom: 32px;

    /* LETRAS DE CONTACTO */

    --yato119-label-size: 19px;
    --yato119-text-size: 17px;
    --yato119-label-weight: 700;
    --yato119-text-weight: 400;

    /* ALTURAS DE TEXTO */

    --yato119-label-line: 24px;
    --yato119-text-line: 24px;
    --yato119-text-gap: 5px;

    /* ICONOS DE CONTACTO */

    --yato119-icon-size: 34px;
    --yato119-icon-box: 48px;
    --yato119-icon-gap: 16px;
    --yato119-icon-stroke: 1.8;
    --yato119-office-icon-offset: 12px;

    /* SEPARADORES */

    --yato119-spacing: 15px;
    --yato119-line-size: 1px;
    --yato119-line-color: rgba(255,255,255,.35);

    /* ALTURAS RESERVADAS PARA PC */

    --yato119-office-height: 96px;
    --yato119-email-height: 84px;
    --yato119-phone-height: 65px;

    /* =====================================
       REDES SOCIALES - TITULO
    ===================================== */

    --yato119-social-top: 20px;

    --ys-title-size: 22px;
    --ys-title-weight: 300;
    --ys-title-bold: 700;

    --ys-title-bottom: 20px;
    --ys-padding-top: 22px;

	/* LINEA SEPARADORA SUPERIOR */

	--ys-top-line-width: 2px;
	--ys-top-line-color: rgba(255,255,255,.35);

    /* LINEA DECORATIVA */

    --ys-line-width: 50px;
    --ys-line-height: 2px;
    --ys-line-gap: 10px;
    --ys-line-color: rgba(255,255,255,.60);

    /* LOGOTIPOS */

    --ys-icon-size: 25px;
    --ys-icon-gap: 28px;
    --ys-icon-min-gap: 12px;
    --ys-icon-color: #ffffff;
    --ys-transition: .25s;

    /* ESCALAS INDIVIDUALES */

    --ys-facebook-scale: 1.10;
    --ys-instagram-scale: 1.05;
    --ys-tiktok-scale: 0.98;
    --ys-youtube-scale: 1.10;
    --ys-x-scale: 0.90;

    /* =====================================
       FORMULARIO DERECHO
    ===================================== */

    --yato119-form-title: 25px;
	
	/* LINEA DECORATIVA DEL TITULO */

	--yf-title-line-color: #b8cfc0;
	--yf-title-line-height: 1px;
	--yf-title-accent-color: #16803d;
	--yf-title-accent-width: 80px;
	--yf-title-accent-height: 3px;
	--yf-title-line-gap: 10px;
    --yato119-form-label-size: 16px;
    --yato119-form-label-weight: 400;

    --yato119-field-size: 14px;
    --yato119-field-height: 42px;
    --yato119-field-line: #a7b9ac;
	--yato119-field-background: #EDF4EF;
	--yato119-field-padding: 12px;
	--yato119-field-radius: 0px;
    --yato119-form-gap: 24px;

    --yato119-button-size: 16px;
    --yato119-button-height: 46px;

    /* ESTILO GENERAL */

    width: 100%;

    border: 0;
    border-radius: 0;
    box-shadow: none;

    background: var(--yato117-background) !important;

    clip-path: polygon(
        0 0,
        100% 0,
        100% calc(100% - var(--yato117-cut)),
        calc(100% - var(--yato117-cut)) 100%,
        0 100%
    );

    font-family: Arial, sans-serif;
}

/* =========================================
   02. ESTRUCTURA GENERAL
========================================= */

.yato113-contact .yato117-layout {
    display: flex;
    flex-direction: row;
    align-items: stretch;
    width: 100%;
}

.yato113-contact .yato113-info,
.yato113-contact .yato113-form {
    box-sizing: border-box;
    min-width: 0;

    padding: var(--yato119-panel-padding);
}

/* =========================================
   03. PANEL IZQUIERDO
========================================= */

.yato113-contact .yato113-info {

    width: var(--yato119-info-width);

    background: var(--yato117-green) !important;

    padding-bottom: calc(0px + var(--yato117-cut));

    border: none !important;
    border-radius: 0 !important;

    clip-path: polygon(
        0 0,
        100% 0,
        100% calc(100% - var(--yato117-cut)),
        calc(100% - var(--yato117-cut)) 100%,
        0 100%
    );
}

/* COLOR BLANCO DEL PANEL */

.yato113-contact .yato113-info h2,
.yato113-contact .yato113-info h3,
.yato113-contact .yato113-info p {
    color: #ffffff !important;
    -webkit-text-fill-color: #ffffff !important;
}

/* =========================================
   04. TITULO PRINCIPAL
========================================= */

.yato113-contact .yato113-info > h2.yato118-title {

    display: block !important;

    font-family: var(--yf-font) !important;
    font-size: var(--yato117-title-size) !important;
    font-weight: var(--yato117-title-weight) !important;

    line-height: 1.12 !important;
    letter-spacing: -1.4px !important;

    text-align: left !important;
    text-transform: none !important;

    margin: 0 0 var(--yato119-title-bottom) !important;
    padding: 0 !important;

    border: none !important;
    background: transparent !important;
    box-shadow: none !important;
    text-shadow: none !important;

    animation: none !important;
}

.yato113-contact .yato113-info > h2.yato118-title span {

    display: block !important;

    font-family: inherit !important;
    font-size: inherit !important;
    font-weight: var(--yato118-title-bold) !important;

    line-height: inherit !important;
    letter-spacing: inherit !important;

    color: #ffffff !important;
    -webkit-text-fill-color: #ffffff !important;

    margin: var(--yato118-title-gap) 0 0 !important;
    padding: 0 !important;

    border: none !important;
    background: transparent !important;
    box-shadow: none !important;
    text-shadow: none !important;

    animation: none !important;
}

/* ELIMINAR DECORACIONES EXTERNAS */

.yato113-contact .yato118-title::before,
.yato113-contact .yato118-title::after,
.yato113-contact .yato118-title span::before,
.yato113-contact .yato118-title span::after {
    content: none !important;
    display: none !important;
}

/* =========================================
   05. INFORMACION DE CONTACTO
========================================= */

.yato113-contact .yato119-contact-list {
    display: flex;
    flex-direction: column;
    width: 100%;
}

.yato113-contact .yato119-item {

    display: grid !important;

    grid-template-columns:
        var(--yato119-icon-box)
        minmax(0, 1fr);

    column-gap: var(--yato119-icon-gap);

    align-items: start;

    width: 100%;
    box-sizing: border-box;

    margin: 0 !important;
    padding: var(--yato119-spacing) 0 !important;

    border-bottom:
        var(--yato119-line-size)
        solid
        var(--yato119-line-color) !important;
}

/* PRIMER BLOQUE */

.yato113-contact .yato119-office {
    padding-top: 0 !important;
}

.yato113-contact .yato119-office .yato117-contact-icon {
    transform: translateY(
        var(--yato119-office-icon-offset)
    );
}

/* ULTIMO BLOQUE */

.yato113-contact .yato119-phone {
    border-bottom: none !important;
    padding-bottom: 0 !important;
}

.yato113-contact .yato119-content {
    min-width: 0;
    width: 100%;
}

/* =========================================
   06. ENCABEZADOS DE CONTACTO
========================================= */

.yato113-contact .yato119-content h3 {

    font-family: Arial, sans-serif !important;

    font-size: var(--yato119-label-size) !important;
    font-weight: var(--yato119-label-weight) !important;

    line-height: var(--yato119-label-line) !important;
    letter-spacing: 0 !important;

    color: #ffffff !important;
    -webkit-text-fill-color: #ffffff !important;

    text-transform: none !important;
    text-shadow: none !important;

    opacity: 1 !important;

    margin: 0 0 var(--yato119-text-gap) !important;
    padding: 0 !important;

    overflow-wrap: anywhere;
}

/* =========================================
   07. TEXTOS DE CONTACTO
========================================= */

.yato113-contact .yato119-content p {

    font-family: Arial, sans-serif !important;

    font-size: var(--yato119-text-size) !important;
    font-weight: var(--yato119-text-weight) !important;

    line-height: var(--yato119-text-line) !important;
    letter-spacing: 0 !important;

    color: #ffffff !important;
    -webkit-text-fill-color: #ffffff !important;

    text-shadow: none !important;
    opacity: 1 !important;

    margin: 0 !important;
    padding: 0 !important;

    overflow-wrap: anywhere;
    word-break: normal;
}

/* =========================================
   08. ICONOS DE CONTACTO
========================================= */

.yato113-contact .yato117-contact-icon {

    display: flex !important;
    align-items: center !important;
    justify-content: center !important;

    width: var(--yato119-icon-box) !important;
    height: var(--yato119-icon-box) !important;

    margin: 0 !important;
    padding: 0 !important;

    background: transparent !important;
    border: none !important;
    border-radius: 0 !important;
    box-shadow: none !important;

    color: #ffffff !important;
}

.yato113-contact .yato117-contact-icon svg {

    display: block;

    width: var(--yato119-icon-size) !important;
    height: var(--yato119-icon-size) !important;

    max-width: 100%;
    max-height: 100%;

    flex-shrink: 0 !important;

    color: #ffffff !important;
    stroke: #ffffff !important;
    fill: none !important;

    stroke-width: var(--yato119-icon-stroke) !important;
}

.yato113-contact .yato117-contact-icon svg path {
    stroke-width: var(--yato119-icon-stroke) !important;
}

/* =========================================
   09. REDES SOCIALES
   DISENO CENTRADO
========================================= */

.yato113-contact .yato119-social-section {

    display: flex;
    flex-direction: column;
    align-items: center;

    width: 100%;
    min-width: 0;

    margin-top: var(--yato119-social-top) !important;
    padding-top: var(--ys-padding-top);

    border-top: var(--ys-top-line-width)
        solid var(--ys-top-line-color) !important;

    border-left: 0 !important;
    border-right: 0 !important;
    border-bottom: 0 !important;
}

/* TITULO DE REDES SOCIALES */

.yato113-contact .yato119-social-title {

    display: block !important;

    font-family: var(--yf-font) !important;
    font-size: var(--ys-title-size) !important;
    font-weight: var(--ys-title-weight) !important;

    line-height: 1.25 !important;

    text-align: center !important;
    text-transform: none !important;
    letter-spacing: 0 !important;

    color: #ffffff !important;
    -webkit-text-fill-color: #ffffff !important;

    margin: 0 0 var(--ys-title-bottom) !important;
    padding: 0 !important;

    border: none !important;
    background: transparent !important;
    box-shadow: none !important;
    text-shadow: none !important;
}

.yato113-contact .yato119-social-title span {

    display: inline !important;

    font-family: inherit !important;
    font-size: inherit !important;
    font-weight: var(--ys-title-bold) !important;

    color: #ffffff !important;
    -webkit-text-fill-color: #ffffff !important;

    background: transparent !important;
}

/* ELIMINAR DECORACIONES EXTERNAS */

.yato113-contact .yato119-social-title::before,
.yato113-contact .yato119-social-title span::before,
.yato113-contact .yato119-social-title span::after {
    content: none !important;
    display: none !important;
}

/* LINEA DECORATIVA CENTRADA */

.yato113-contact .yato119-social-title::after {

    content: "" !important;
    display: block !important;

    position: static !important;

    width: var(--ys-line-width);
    height: var(--ys-line-height);

    margin: var(--ys-line-gap) auto 0;

    background: var(--ys-line-color);

    border: none !important;
    transform: none !important;
}

/* DISTRIBUCION AUTOMATICA DE LOGOTIPOS */

.yato113-contact .yato117-social {

    display: flex !important;

    align-items: center;
    justify-content: center;
    flex-wrap: wrap;

    width: 100%;
    min-width: 0;

    gap: clamp(
        var(--ys-icon-min-gap),
        calc((100% - 5 * var(--ys-icon-size)) / 4),
        var(--ys-icon-gap)
    ) !important;
}

/* CONTENEDOR DE CADA LOGOTIPO */

.yato113-contact .yato119-social-link {

    display: inline-flex !important;

    align-items: center;
    justify-content: center;

    width: var(--ys-icon-size) !important;
    height: var(--ys-icon-size) !important;

    flex: 0 0 var(--ys-icon-size) !important;

    padding: 0 !important;
    margin: 0 !important;

    color: var(--ys-icon-color) !important;
    background: transparent !important;

    border: none !important;
    border-radius: 0 !important;
    box-shadow: none !important;

    text-decoration: none !important;

    transition: transform var(--ys-transition) ease;
}

/* SVG ORIGINALES */

.yato113-contact .yato119-social-link svg {

    display: block;

    width: 100% !important;
    height: 100% !important;

    max-width: 100%;
    max-height: 100%;

    flex-shrink: 0;

    color: inherit !important;
    fill: currentColor !important;

    transform: scale(var(--ys-icon-scale, 1));
    transform-origin: center;
}

/* PROPORCIONES INDIVIDUALES */

.yato113-contact .yato119-social-link[aria-label="Facebook"] {
    --ys-icon-scale: var(--ys-facebook-scale);
}

.yato113-contact .yato119-social-link[aria-label="Instagram"] {
    --ys-icon-scale: var(--ys-instagram-scale);
}

.yato113-contact .yato119-social-link[aria-label="TikTok"] {
    --ys-icon-scale: var(--ys-tiktok-scale);
}

.yato113-contact .yato119-social-link[aria-label="YouTube"] {
    --ys-icon-scale: var(--ys-youtube-scale);
}

.yato113-contact .yato119-social-link[aria-label="X"] {
    --ys-icon-scale: var(--ys-x-scale);
}

/* ACCESIBILIDAD DE REDES SOCIALES */

.yato113-contact .yato119-social-link:focus-visible {
    outline: 2px solid #ffffff;
    outline-offset: 4px;
}

/* ANIMACION DE REDES SOCIALES */

@media (hover: hover) {

    .yato113-contact .yato119-social-link:hover {

        color: var(--ys-icon-color) !important;
        background: transparent !important;

        transform: translateY(-3px);
    }
}

/* =========================================
   10. PANEL DERECHO
========================================= */

.yato113-contact .yato113-form {

    width: var(--yato119-form-width);

    background: transparent !important;

    border: none;
    border-radius: 0;

    padding-bottom: 48px;
}

.yato113-contact .yato113-form > h2 {

    font-family: Arial, sans-serif !important;

    font-size: var(--yato119-form-title) !important;
    font-weight: 500 !important;

    color: var(--yato117-button-green) !important;
}
	/* LINEA DECORATIVA SIN ALTERAR DIMENSIONES */

.yato113-contact .yato113-form > h2 {
    position: relative;
}

.yato113-contact .yato113-form > h2::after {

    content: "" !important;
    display: block !important;

    position: absolute !important;

    top: calc(100% + var(--yf-title-line-gap));
    left: 0;

    width: 100%;
    height: var(--yf-title-accent-height);

    background:
        linear-gradient(
            var(--yf-title-accent-color),
            var(--yf-title-accent-color)
        ) left center / var(--yf-title-accent-width) 100% no-repeat,

        linear-gradient(
            var(--yf-title-line-color),
            var(--yf-title-line-color)
        ) left center / 100% var(--yf-title-line-height) no-repeat;

    border: none !important;
    transform: none !important;
    pointer-events: none;
}

/* =========================================
   11. DISTRIBUCION DEL FORMULARIO
========================================= */

.yato113-contact .yato119-form-grid {

    display: grid;

    grid-template-columns: repeat(2, minmax(0, 1fr));

    gap: var(--yato119-form-gap);
}

.yato113-contact .yato119-form-grid > div {
    min-width: 0;
}

/* =========================================
   12. ETIQUETAS DEL FORMULARIO
========================================= */

.yato113-contact #contactForm label {

    display: block;

    color: #000000 !important;

    font-size: var(--yato119-form-label-size) !important;
    font-weight: var(--yato119-form-label-weight) !important;
}

/* =========================================
   13. CAMPOS DEL FORMULARIO
========================================= */

.yato113-contact #contactForm .yato117-field {

    display: block;

    width: 100%;
    min-width: 0;
    min-height: var(--yato119-field-height);

    box-sizing: border-box;

    background: var(--yato119-field-background) !important;
    color: #000000 !important;

    border: none !important;
    border-bottom: 1px solid var(--yato119-field-line) !important;
    border-radius: var(--yato119-field-radius) !important;

    padding: 10px var(--yato119-field-padding);

    font-family: Arial, sans-serif;
    font-size: var(--yato119-field-size);
    font-weight: 400;

    box-shadow: none !important;
    outline: none;

    transition:
        border-color .3s ease,
        box-shadow .3s ease;
}

.yato113-contact #contactForm .yato117-field:focus {

    border-bottom-color: var(--yato117-green) !important;

    box-shadow: 0 1px 0 var(--yato117-green) !important;
}

.yato113-contact #contactForm textarea.yato117-field {
    min-height: 100px;
    resize: vertical;
}

/* =========================================
   14. BOTON ENVIAR MENSAJE
========================================= */

.yato113-contact #contactForm .yato117-send {

    display: flex;

    align-items: center;
    justify-content: space-between;

    width: 100%;
    min-height: var(--yato119-button-height);

    box-sizing: border-box;

    padding: 12px 22px;

    background: var(--yato117-button-green) !important;
    color: #ffffff !important;

    font-family: Arial, sans-serif;
    font-size: var(--yato119-button-size);
    font-weight: 600;

    border: none;
    border-radius: 0;

    clip-path: polygon(
        0 0,
        100% 0,
        100% calc(100% - var(--yato117-button-cut)),
        calc(100% - var(--yato117-button-cut)) 100%,
        0 100%
    );

    cursor: pointer;

    transition: background .4s ease;
}

/* TEXTO DEL BOTON */

.yato113-contact #contactForm .yato117-send span {

    font-family: Arial, sans-serif !important;
    font-size: var(--yato119-button-size) !important;
    font-weight: 600 !important;

    color: #ffffff !important;
    -webkit-text-fill-color: #ffffff !important;

    background: transparent !important;
    text-shadow: none !important;
}

/* FLECHA DEL BOTON */

.yato113-contact #contactForm .yato117-send svg {

    width: 20px;
    height: 20px;

    flex-shrink: 0;

    color: #ffffff !important;
    stroke: #ffffff !important;
    fill: none !important;

    transition: transform .4s ease;
}

/* ANIMACION DEL BOTON */

@media (hover: hover) {

    .yato113-contact #contactForm .yato117-send:hover {
        background: var(--yato117-button-hover) !important;
    }

    .yato113-contact #contactForm .yato117-send:hover svg {
        transform: translate(3px,-3px);
    }
}

.yato113-contact #contactForm .yato117-send:focus-visible {

    background: var(--yato117-button-hover) !important;

    box-shadow: inset 0 0 0 3px #d4f5de;
}

/* =========================================
   15. ADAPTACION PARA COMPUTADORAS
========================================= */

@media (min-width: 1024px) {

    .yato113-contact .yato119-office {
        min-height: var(--yato119-office-height);
    }

    .yato113-contact .yato119-email {
        min-height: var(--yato119-email-height);
    }

    .yato113-contact .yato119-phone {
        min-height: var(--yato119-phone-height);
    }
}

/* =========================================
   16. ADAPTACION PARA TABLETS
========================================= */

@media (min-width: 768px) and (max-width: 1023px) {

    .yato113-contact {

        --yato117-cut: 40px;

        --yato117-title-size: 34px;

        --yato119-icon-size: 30px;
        --yato119-icon-box: 42px;
        --yato119-icon-gap: 12px;
    }

    .yato113-contact .yato113-info,
    .yato113-contact .yato113-form {

        padding-left: 24px;
        padding-right: 24px;
    }
}

/* =========================================
   17. ADAPTACION PARA CELULARES
========================================= */

@media (max-width: 767px) {

    .yato113-contact {

        --yato117-cut: 35px;

        --yato117-title-size: 32px;
        --yato119-title-bottom: 28px;

        --yato119-label-line: 22px;
        --yato119-text-line: 23px;

        --yato119-icon-size: 27px;
        --yato119-icon-box: 40px;
        --yato119-icon-gap: 12px;

        --yato119-spacing: 18px;

        --yato119-social-top: 36px;

        --yato119-field-size: 16px;
    }

    .yato113-contact .yato117-layout {
        flex-direction: column;
    }

    .yato113-contact .yato113-info,
    .yato113-contact .yato113-form {

        width: 100%;

        padding-left: 24px;
        padding-right: 24px;
        padding-top: 28px;
    }

    .yato113-contact .yato113-info > h2.yato118-title {
        letter-spacing: -1px !important;
    }

    .yato113-contact .yato119-item {
        height: auto !important;
        min-height: 0 !important;
    }

    .yato113-contact .yato119-form-grid {
        grid-template-columns: minmax(0, 1fr);
    }

    .yato113-contact .yato113-form {
        padding-bottom: calc(28px + var(--yato117-cut));
    }
}

/* =========================================
   18. ACCESIBILIDAD
   MOVIMIENTO REDUCIDO
========================================= */

@media (prefers-reduced-motion: reduce) {

    .yato113-contact .yato119-social-link,
    .yato113-contact #contactForm .yato117-field,
    .yato113-contact #contactForm .yato117-send,
    .yato113-contact #contactForm .yato117-send svg {

        transition: none !important;
    }

    .yato113-contact .yato119-social-link:hover,
    .yato113-contact #contactForm .yato117-send:hover svg {

        transform: none !important;
    }
}

</style>