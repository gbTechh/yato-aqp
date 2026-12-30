<?php
if (!defined('_S_VERSION')) {
    define('_S_VERSION', '1.0.0');
}

function yato_support()
{
    // Enqueue editor styles.
    add_editor_style('style.css');
}
add_action('after_setup_theme', 'yato_support');

function yato_styles()
{
    $theme_version = wp_get_theme()->get('Version');
    $style_path = get_template_directory() . '/style.css';
    $style_version = file_exists($style_path) ? (string) filemtime($style_path) : $theme_version;

    wp_enqueue_style('style', get_stylesheet_uri(), array(), $style_version);

    $swiper_needed = is_front_page() || is_tax('categoria_producto');
    if ($swiper_needed) {
        wp_enqueue_style('swiper', 'https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.css', array(), null);
        wp_enqueue_script('swiper', 'https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js', array(), null, true);
        wp_script_add_data('swiper', 'strategy', 'defer');
    }

    $categories_slider_path = get_template_directory() . '/assets/js/categories-slider.js';
    $categories_slider_version = file_exists($categories_slider_path) ? (string) filemtime($categories_slider_path) : $theme_version;
    if (is_front_page()) {
        wp_enqueue_script('categories-slider', get_template_directory_uri() . '/assets/js/categories-slider.js', array('swiper'), $categories_slider_version, true);
        wp_script_add_data('categories-slider', 'strategy', 'defer');
    }

    $app_script_path = get_template_directory() . '/assets/js/app.js';
    $app_script_version = file_exists($app_script_path) ? (string) filemtime($app_script_path) : $theme_version;
    wp_enqueue_script('app-scripts', get_template_directory_uri() . '/assets/js/app.js', array(), $app_script_version, true);
    wp_script_add_data('app-scripts', 'strategy', 'defer');

    $home_script_path = get_template_directory() . '/assets/js/home.js';
    $home_script_version = file_exists($home_script_path) ? (string) filemtime($home_script_path) : $theme_version;
    wp_register_script('home', get_template_directory_uri() . '/assets/js/home.js', array('swiper'), $home_script_version, true);
    wp_script_add_data('home', 'strategy', 'defer');

    wp_register_script(
        'formHandler',
        get_template_directory_uri() . '/assets/js/formHandler.js',
        array(),
        $theme_version,
        true
    );
    wp_script_add_data('formHandler', 'type', 'module');
    wp_script_add_data('formHandler', 'strategy', 'defer');

    // Registrar carrusel
    wp_register_script(
        'carrusel',
        get_template_directory_uri() . '/assets/js/carrusel.js',
        array(),
        $theme_version,
        true
    );
    wp_script_add_data('carrusel', 'type', 'module');
    wp_script_add_data('carrusel', 'strategy', 'defer');

    wp_register_script(
        'contact',
        get_template_directory_uri() . '/assets/js/contact.js',
        array('formHandler'),
        $theme_version,
        true
    );
    wp_script_add_data('contact', 'type', 'module');
    wp_script_add_data('contact', 'strategy', 'defer');
    wp_register_script(
        'map',
        get_template_directory_uri() . '/assets/js/page-contact.js',
        array('jquery', 'google-maps'),
        $theme_version,
        true
    );
    wp_script_add_data('map', 'type', 'module');
    wp_script_add_data('map', 'strategy', 'defer');

    wp_register_script(
        'services-slider',
        get_template_directory_uri() . '/assets/js/services-slider.js',
        array('swiper'),
        $theme_version,
        true
    );
    wp_script_add_data('services-slider', 'strategy', 'defer');


    if (is_front_page()) {
        wp_enqueue_script('carrusel');
        wp_enqueue_script('home');
        wp_enqueue_script('services-slider');

    }

    if (is_tax('categoria_producto')) {
        $repuestos_js_path = get_template_directory() . '/assets/js/repuestos-cards.js';
        wp_enqueue_script(
            'repuestos-cards',
            get_template_directory_uri() . '/assets/js/repuestos-cards.js',
            array('swiper'),
            file_exists($repuestos_js_path) ? (string) filemtime($repuestos_js_path) : $theme_version,
            true
        );
        wp_script_add_data('repuestos-cards', 'strategy', 'defer');
    }

    if (is_page('eventos')) {
        wp_enqueue_script('eventos');
    }

    if (is_page('contacto')) {
        wp_enqueue_script('map');
        wp_enqueue_script('contact');
        wp_enqueue_script('formHandler'); // Aseguramos que formHandler se cargue
    }
}
add_action('wp_enqueue_scripts', 'yato_styles');

function yato_optimize_frontend_runtime()
{
    if (is_admin()) {
        return;
    }

    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('wp_print_styles', 'print_emoji_styles');
    wp_deregister_script('wp-embed');

    if (!is_user_logged_in()) {
        wp_deregister_style('dashicons');
    }
}
add_action('wp_enqueue_scripts', 'yato_optimize_frontend_runtime', 100);

function yato_optimize_attachment_image_attributes($attr)
{
    if (is_admin()) {
        return $attr;
    }

    if (empty($attr['decoding'])) {
        $attr['decoding'] = 'async';
    }

    if (empty($attr['loading'])) {
        $attr['loading'] = 'lazy';
    }

    static $is_first_image = true;
    if ($is_first_image && is_front_page()) {
        $attr['loading'] = 'eager';
        $attr['fetchpriority'] = 'high';
        $is_first_image = false;
    }

    return $attr;
}
add_filter('wp_get_attachment_image_attributes', 'yato_optimize_attachment_image_attributes', 10, 3);

function yato_add_resource_hints($hints, $relation_type)
{
    if ('preconnect' === $relation_type) {
        $hints[] = 'https://cdn.jsdelivr.net';
        $hints[] = 'https://fonts.googleapis.com';
        $hints[] = 'https://fonts.gstatic.com';
    }

    return array_unique($hints);
}
add_filter('wp_resource_hints', 'yato_add_resource_hints', 10, 2);

function yato_optimize_img_tag_markup($html)
{
    if (is_admin() || trim($html) === '') {
        return $html;
    }

    $image_index = 0;

    return preg_replace_callback('/<img\b[^>]*>/i', function ($matches) use (&$image_index) {
        $image_index++;
        $img_tag = $matches[0];

        if (stripos($img_tag, 'decoding=') === false) {
            $img_tag = preg_replace('/\s*\/?\>$/', ' decoding="async"$0', $img_tag);
        }

        if (stripos($img_tag, 'loading=') === false) {
            $loading = $image_index === 1 ? 'eager' : 'lazy';
            $img_tag = preg_replace('/\s*\/?\>$/', ' loading="' . $loading . '"$0', $img_tag);
        }

        if ($image_index === 1 && stripos($img_tag, 'fetchpriority=') === false) {
            $img_tag = preg_replace('/\s*\/?\>$/', ' fetchpriority="high"$0', $img_tag);
        }

        return $img_tag;
    }, $html);
}

function yato_start_output_buffer_optimization()
{
    if (is_admin() || is_feed() || wp_doing_ajax() || (defined('REST_REQUEST') && REST_REQUEST)) {
        return;
    }

    ob_start('yato_optimize_img_tag_markup');
}
add_action('template_redirect', 'yato_start_output_buffer_optimization');

function yato_setup()
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');

    register_nav_menus(
        array(
            'menu-principal' => esc_html__('Menu principal', 'yato'),
            'menu-principal2' => esc_html__('Menu principal2', 'yato'),
        )
    );
}
add_action('after_setup_theme', 'yato_setup');

require_once get_template_directory() . '/inc/acf-fields.php';

// Manejar el envío del formulario de contacto
function yato_procesar_formulario_contacto()
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mensaje_nonce'])) {
        if (!wp_verify_nonce($_POST['mensaje_nonce'], 'submit_mensaje')) {
            die('Verificación de seguridad fallida');
        }

        $nombre = sanitize_text_field($_POST['nombre']);
        $email = sanitize_email($_POST['email']);
        $asunto = sanitize_text_field($_POST['asunto']);
        $mensaje = sanitize_textarea_field($_POST['mensaje']);
        $compania = isset($_POST['compania']) ? sanitize_text_field($_POST['compania']) : '';
        $celular = isset($_POST['celular']) ? sanitize_text_field($_POST['celular']) : '';

        // Crear el post del mensaje
        $post_data = array(
            'post_title' => wp_strip_all_tags($asunto),
            'post_content' => $mensaje,
            'post_status' => 'publish',
            'post_type' => 'mensaje'
        );

        $post_id = wp_insert_post($post_data);

        if ($post_id) {
            // Guardar meta datos adicionales
            update_post_meta($post_id, '_contacto_nombre', $nombre);
            update_post_meta($post_id, '_contacto_email', $email);
            update_post_meta($post_id, '_contacto_compania', $compania);
            update_post_meta($post_id, '_contacto_celular', $celular);

            // Obtener el email del administrador o el configurado en las opciones
            $to_email = get_option('yato_contact_email');
            if (empty($to_email)) {
                $to_email = get_option('admin_email');
            }

            $sitio = get_bloginfo('name');
            $sitio_url = get_bloginfo('url');

            // Asunto del correo
            $email_subject = "Nuevo mensaje de contacto - $asunto";

            // Construir el contenido HTML del correo
            $email_body = "
            <html>
            <head>
                <title>Nuevo mensaje de contacto</title>
                <style>
                    body {
                        font-family: Arial, sans-serif;
                        line-height: 1.6;
                        color: #333;
                    }
                    .container {
                        max-width: 600px;
                        margin: 0 auto;
                        padding: 20px;
                        background-color: #f9f9f9;
                        border: 1px solid #ddd;
                        border-radius: 5px;
                    }
                    h2 {
                        color: #4CAF50;
                        border-bottom: 1px solid #ddd;
                        padding-bottom: 10px;
                    }
                    .info {
                        margin-bottom: 20px;
                    }
                    .label {
                        font-weight: bold;
                    }
                    .mensaje {
                        background-color: #fff;
                        padding: 15px;
                        border: 1px solid #ddd;
                        border-radius: 3px;
                    }
                    .footer {
                        margin-top: 30px;
                        font-size: 12px;
                        color: #777;
                        text-align: center;
                    }
                </style>
            </head>
            <body>
                <div class='container'>
                    <h2>Nuevo mensaje de contacto en $sitio</h2>
                    <div class='info'>
                        <p><span class='label'>De:</span> $nombre</p>";

            if (!empty($compania)) {
                $email_body .= "<p><span class='label'>Compañía:</span> $compania</p>";
            }

            $email_body .= "
                        <p><span class='label'>Email:</span> $email</p>";

            if (!empty($celular)) {
                $email_body .= "<p><span class='label'>Celular:</span> $celular</p>";
            }

            $email_body .= "
                        <p><span class='label'>Asunto:</span> $asunto</p>
                    </div>
                    <div class='mensaje'>
                        <p><span class='label'>Mensaje:</span></p>
                        <p>" . nl2br($mensaje) . "</p>
                    </div>
                    <div class='footer'>
                        <p>Este mensaje fue enviado desde el formulario de contacto en <a href='$sitio_url'>$sitio</a></p>
                        <p>Puedes ver todos los mensajes en el <a href='" . admin_url('edit.php?post_type=mensaje') . "'>panel de administración</a>.</p>
                    </div>
                </div>
            </body>
            </html>";

            // Cabeceras para enviar correo HTML
            $headers = array(
                'Content-Type: text/html; charset=UTF-8',
                'From: ' . $sitio . ' <' . $to_email . '>',
                'Reply-To: ' . $nombre . ' <' . $email . '>'
            );

            // Enviar el correo
            $mail_sent = wp_mail($to_email, $email_subject, $email_body, $headers);

            // Redirigir con mensaje de éxito
            wp_redirect(add_query_arg('mensaje', $mail_sent ? 'enviado' : 'error', wp_get_referer()));
            exit;
        }
    }
}
add_action('init', 'yato_procesar_formulario_contacto');

// Personalizar columnas en el admin
function yato_columnas_mensajes($columns)
{
    $columns = array(
        'cb' => $columns['cb'],
        'title' => __('Asunto'),
        'nombre' => __('Nombre'),
        'compania' => __('Compañía'),
        'email' => __('Email'),
        'celular' => __('Celular'),
        'fecha' => __('Fecha'),
    );
    return $columns;
}
add_filter('manage_mensaje_posts_columns', 'yato_columnas_mensajes');

// Mostrar contenido en las columnas
function yato_contenido_columnas_mensajes($column, $post_id)
{
    switch ($column) {
        case 'nombre':
            echo get_post_meta($post_id, '_contacto_nombre', true);
            break;
        case 'compania':
            echo get_post_meta($post_id, '_contacto_compania', true);
            break;
        case 'email':
            echo get_post_meta($post_id, '_contacto_email', true);
            break;
        case 'celular':
            echo get_post_meta($post_id, '_contacto_celular', true);
            break;
        case 'fecha':
            echo get_the_date();
            break;
    }
}
add_action('manage_mensaje_posts_custom_column', 'yato_contenido_columnas_mensajes', 10, 2);

function yato_personalizar_editor_mensaje()
{
    global $post_type;
    if ($post_type === 'mensaje') {
        // Mostrar la información del contacto en un metabox
        add_meta_box(
            'informacion_contacto',
            'Información de Contacto',
            'yato_mostrar_info_contacto',
            'mensaje',
            'normal',
            'high'
        );
    }
}
add_action('add_meta_boxes', 'yato_personalizar_editor_mensaje');

// Función para mostrar la información de contacto
function yato_mostrar_info_contacto($post)
{
    $nombre = get_post_meta($post->ID, '_contacto_nombre', true);
    $compania = get_post_meta($post->ID, '_contacto_compania', true);
    $email = get_post_meta($post->ID, '_contacto_email', true);
    $celular = get_post_meta($post->ID, '_contacto_celular', true);
    ?>
    <div style="margin-bottom: 20px;">
        <p><strong>Nombre:</strong> <?php echo esc_html($nombre); ?></p>
        <?php if (!empty($compania)): ?>
            <p><strong>Compañía:</strong> <?php echo esc_html($compania); ?></p>
        <?php endif; ?>
        <p><strong>Email:</strong> <?php echo esc_html($email); ?></p>
        <?php if (!empty($celular)): ?>
            <p><strong>Celular:</strong> <?php echo esc_html($celular); ?></p>
        <?php endif; ?>
    </div>
    <div>
        <strong>Mensaje:</strong>
        <div style="margin-top: 10px; padding: 10px; background: #f8f9fa; border: 1px solid #ddd;">
            <?php echo wpautop(get_post_field('post_content', $post->ID)); ?>
        </div>
    </div>
    <?php
}

// Hacer que el contenido del mensaje no sea editable
function yato_hacer_mensaje_no_editable()
{
    remove_post_type_support('mensaje', 'editor');
}
add_action('init', 'yato_hacer_mensaje_no_editable');

function yato_add_custom_variables()
{
    ?>
    <style>
        :root {
            --pattern-url: url('<?php echo get_template_directory_uri(); ?>/assets/pattern-blue.svg');
        }
    </style>
    <?php
}
add_action('wp_head', 'yato_add_custom_variables');

// Agregar menú de opciones del tema
function yato_theme_options_page()
{
    add_menu_page(
        'Configuración del Tema', // Título de la página
        'Configuración Yato', // Título del menú
        'manage_options', // Capacidad requerida
        'yato-options', // Slug
        'yato_theme_options_page_html', // Función que muestra la página
        'dashicons-admin-generic', // Icono
        20 // Posición
    );
}
add_action('admin_menu', 'yato_theme_options_page');

// Registrar las opciones
function yato_register_settings()
{
    register_setting('yato_options', 'yato_social_facebook');
    register_setting('yato_options', 'yato_social_instagram');
    register_setting('yato_options', 'yato_social_tiktok');
    register_setting('yato_options', 'yato_social_youtube');
    register_setting('yato_options', 'yato_social_twitter');
    register_setting('yato_options', 'yato_contact_phone');
    register_setting('yato_options', 'yato_contact_email');
    register_setting('yato_options', 'yato_contact_whatsapp');
    register_setting('yato_options', 'yato_contact_address');
    register_setting('yato_options', 'yato_whatsapp_message');
    register_setting('yato_options', 'yato_google_maps_api_key');
}
add_action('admin_init', 'yato_register_settings');

// HTML de la página de opciones
function yato_theme_options_page_html()
{
    if (!current_user_can('manage_options')) {
        return;
    }
    ?>
    <div class="wrap">
        <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
        <form action="options.php" method="post">
            <?php
            settings_fields('yato_options');
            ?>
            <table class="form-table">
                <tr>
                    <th scope="row">Facebook</th>
                    <td>
                        <input type="url" name="yato_social_facebook"
                            value="<?php echo esc_attr(get_option('yato_social_facebook')); ?>" class="regular-text">
                    </td>
                </tr>
                <tr>
                    <th scope="row">Instagram</th>
                    <td>
                        <input type="url" name="yato_social_instagram"
                            value="<?php echo esc_attr(get_option('yato_social_instagram')); ?>" class="regular-text">
                    </td>
                </tr>
                <tr>
                    <th scope="row">TikTok</th>
                    <td>
                        <input type="url" name="yato_social_tiktok"
                            value="<?php echo esc_attr(get_option('yato_social_tiktok')); ?>" class="regular-text">
                    </td>
                </tr>
                <tr>
                    <th scope="row">YouTube</th>
                    <td>
                        <input type="url" name="yato_social_youtube"
                            value="<?php echo esc_attr(get_option('yato_social_youtube')); ?>" class="regular-text">
                    </td>
                </tr>
                <tr>
                    <th scope="row">Twitter / X</th>
                    <td>
                        <input type="url" name="yato_social_twitter"
                            value="<?php echo esc_attr(get_option('yato_social_twitter')); ?>" class="regular-text">
                    </td>
                </tr>
                <tr>
                    <th scope="row">Teléfono</th>
                    <td>
                        <input type="tel" name="yato_contact_phone"
                            value="<?php echo esc_attr(get_option('yato_contact_phone')); ?>" class="regular-text">
                    </td>
                </tr>
                <tr>
                    <th scope="row">WhatsApp</th>
                    <td>
                        <input type="tel" name="yato_contact_whatsapp"
                            value="<?php echo esc_attr(get_option('yato_contact_whatsapp')); ?>" class="regular-text">
                        <p class="description">Número con código de país, sin + ni espacios. Ej: 51987654321</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">Mensaje de WhatsApp</th>
                    <td>
                        <textarea name="yato_whatsapp_message" rows="3"
                            class="regular-text"><?php echo esc_textarea(get_option('yato_whatsapp_message', '¡Hola! Me gustaría obtener más información.')); ?></textarea>
                        <p class="description">Este mensaje aparecerá pre-escrito cuando el visitante haga clic en el botón flotante de WhatsApp.</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">Email</th>
                    <td>
                        <input type="email" name="yato_contact_email"
                            value="<?php echo esc_attr(get_option('yato_contact_email')); ?>" class="regular-text">
                    </td>
                </tr>
                <tr>
                    <th scope="row">Google Maps API Key</th>
                    <td>
                        <input type="text" name="yato_google_maps_api_key"
                            value="<?php echo esc_attr(get_option('yato_google_maps_api_key')); ?>" class="regular-text">
                        <p class="description">Se usa solo en la página de contacto para cargar el mapa.</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">Dirección</th>
                    <td>
                        <textarea name="yato_contact_address" rows="3"
                            class="regular-text"><?php echo esc_textarea(get_option('yato_contact_address')); ?></textarea>
                    </td>
                </tr>
            </table>
            <?php submit_button('Guardar cambios'); ?>
        </form>
    </div>
    <?php
}

// Agregar clases a los enlaces del menú
function yato_add_menu_link_class($atts, $item, $args)
{
    if (property_exists($args, 'link_class')) {
        $atts['class'] = $args->link_class;
    }
    return $atts;
}
add_filter('nav_menu_link_attributes', 'yato_add_menu_link_class', 1, 3);

@ini_set('upload_max_filesize', '128M');
@ini_set('post_max_size', '128M');
@ini_set('max_execution_time', '300');



function tu_tema_customizer_settings($wp_customize)
{
    // Añadir sección para el banner global
    $wp_customize->add_section('banner_global_section', array(
        'title' => __('Banner Global', 'tu-tema'),
        'priority' => 30,
    ));

    // Añadir configuración para la imagen del banner
    $wp_customize->add_setting('banner_global_image', array(
        'default' => '',
        'transport' => 'refresh',
    ));

    // Añadir control para subir la imagen
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'banner_global_image', array(
        'label' => __('Subir Banner Global', 'tu-tema'),
        'section' => 'banner_global_section',
        'settings' => 'banner_global_image',
    )));
}
add_action('customize_register', 'tu_tema_customizer_settings');

function cargar_api_google_maps()
{
    if (!is_page('contacto')) {
        return;
    }

    $api_key = trim((string) get_option('yato_google_maps_api_key', ''));
    if ($api_key === '') {
        $api_key = trim((string) getenv('GOOGLE_MAPS_API_KEY'));
    }

    if ($api_key === '' || $api_key === 'TU_API_KEY') {
        return;
    }

    wp_enqueue_script(
        'google-maps',
        'https://maps.googleapis.com/maps/api/js?key=' . rawurlencode($api_key),
        array(),
        null,
        true
    );
    wp_script_add_data('google-maps', 'strategy', 'defer');
}

add_action('wp_enqueue_scripts', 'cargar_api_google_maps');


//ACF GUARDADO
add_filter('acf/settings/save_json', 'my_acf_json_save_point');
function my_acf_json_save_point($path)
{
    return get_template_directory() . '/acf-json';
}

// 2. Dile a ACF de dónde CARGAR los archivos JSON
add_filter('acf/settings/load_json', 'my_acf_json_load_point');
function my_acf_json_load_point($paths)
{
    unset($paths[0]); // Limpia la ruta por defecto
    $paths[] = get_template_directory() . '/acf-json';
    return $paths;
}

// YATO: centralizar Noticias en la lista de Paginas.
add_filter('page_row_actions', function ($actions, $post) {
    if ((int) $post->ID !== (int) get_option('page_for_posts')) {
        return $actions;
    }
    if (current_user_can('edit_post', $post->ID)) {
        $actions['edit'] = '<a href="' . esc_url(get_edit_post_link($post->ID, 'raw')) . '">Configuración de Noticias</a>';
    }
    $type = get_post_type_object('post');
    if ($type && current_user_can($type->cap->edit_posts)) {
        $actions['yato_news_list'] = '<a href="' . esc_url(admin_url('edit.php?post_type=post')) . '">Administrar noticias</a>';
    }
    if ($type && current_user_can($type->cap->create_posts)) {
        $actions['yato_news_add'] = '<a href="' . esc_url(admin_url('post-new.php?post_type=post')) . '">Añadir noticia</a>';
    }
    return $actions;
}, 20, 2);

// Mostrar los accesos de Noticias sin necesidad de pasar el cursor.
add_action('admin_head-edit.php', function () {
    $screen = get_current_screen();
    $id = (int) get_option('page_for_posts');
    if ($screen && $screen->post_type === 'page' && $id) {
        echo '<style>#post-' . $id . ' .row-actions{position:static!important;}</style>';
    }
});

// YATO: gestor de noticias dentro del editor de la pagina de entradas.
add_action('add_meta_boxes_page', function ($post) {
    if ((int) $post->ID !== (int) get_option('page_for_posts')) return;
    $type = get_post_type_object('post');
    if (!$type || !current_user_can($type->cap->edit_posts)) return;
    add_meta_box('yato-news-manager', 'Administración de noticias', function () use ($type) {
        echo '<p>';
        if (current_user_can($type->cap->create_posts)) {
            echo '<a class="button button-primary" href="' . esc_url(admin_url('post-new.php')) . '">Añadir noticia</a> ';
        }
        echo '<a class="button" href="' . esc_url(admin_url('edit.php?post_type=post')) . '">Todas las noticias / gestión completa</a> ';
        foreach (array('category' => 'Categorías', 'post_tag' => 'Etiquetas') as $taxonomy => $label) {
            $tax = get_taxonomy($taxonomy);
            if ($tax && current_user_can($tax->cap->manage_terms)) {
                echo '<a class="button" href="' . esc_url(admin_url('edit-tags.php?taxonomy=' . $taxonomy . '&post_type=post')) . '">' . esc_html($label) . '</a> ';
            }
        }
        echo '</p>';
        $query = new WP_Query(array(
            'post_type' => 'post',
            'post_status' => array('publish', 'draft', 'pending', 'future', 'private'),
            'posts_per_page' => 30,
            'orderby' => 'date',
            'order' => 'DESC',
            'perm' => 'readable',
            'no_found_rows' => true,
        ));
        echo '<table class="widefat striped"><thead><tr><th>Título</th><th>Estado</th><th>Fecha</th><th>Acciones</th></tr></thead><tbody>';
        $visible = 0;
        foreach ($query->posts as $news) {
            if (!current_user_can('edit_post', $news->ID)) continue;
            $visible++;
            $status = get_post_status_object($news->post_status);
            echo '<tr><td><strong><a href="' . esc_url(get_edit_post_link($news->ID, 'raw')) . '">' . esc_html(get_the_title($news) ?: '(Sin título)') . '</a></strong></td>';
            echo '<td>' . esc_html($status ? $status->label : $news->post_status) . '</td><td>' . esc_html(get_the_date('', $news)) . '</td><td>';
            echo '<a href="' . esc_url(get_edit_post_link($news->ID, 'raw')) . '">Editar</a>';
            if ($news->post_status === 'publish') {
                echo ' | <a href="' . esc_url(get_permalink($news)) . '" target="_blank" rel="noopener">Ver</a>';
            }
            if (current_user_can('delete_post', $news->ID) && EMPTY_TRASH_DAYS) {
                echo ' | <a style="color:#b32d2e" href="' . esc_url(get_delete_post_link($news->ID)) . '" onclick="return confirm(\'¿Enviar esta noticia a la papelera?\');">Papelera</a>';
            }
            echo '</td></tr>';
        }
        if (!$visible) echo '<tr><td colspan="4">No hay noticias disponibles.</td></tr>';
        echo '</tbody></table><p>Se muestran hasta 30 noticias recientes. Para búsquedas, filtros, acciones masivas y papelera, utiliza Gestión completa.</p>';
    }, 'page', 'normal', 'low');
});

// YATO: agrupar las pantallas nativas de noticias bajo Paginas.
add_action('admin_menu', function () {
    $id = (int) get_option('page_for_posts');
    if (!$id || !current_user_can('edit_post', $id) || !current_user_can('edit_posts')) return;
    remove_menu_page('edit.php');
    add_submenu_page('edit.php?post_type=page', 'Noticias', 'Noticias', 'edit_posts', 'post.php?post=' . $id . '&action=edit');
}, 99);

add_filter('parent_file', function ($parent) {
    $id = (int) get_option('page_for_posts');
    $screen = get_current_screen();
    if ($id && $screen && $screen->post_type === 'post' && current_user_can('edit_post', $id)) {
        return 'edit.php?post_type=page';
    }
    return $parent;
});

add_action('admin_notices', function () {
    $id = (int) get_option('page_for_posts');
    $screen = get_current_screen();
    if (!$id || !$screen || $screen->post_type !== 'post' || !current_user_can('edit_post', $id)) return;
    echo '<div class="notice notice-info"><p><a href="' . esc_url(get_edit_post_link($id, 'raw')) . '">← Volver a Páginas / Noticias</a></p></div>';
});

// Ocultar solamente la etiqueta automatica de pagina de entradas.
add_filter('display_post_states', function ($states, $post) {
    if ($post->post_type === 'page' && (int) $post->ID === (int) get_option('page_for_posts')) {
        unset($states['page_for_posts']);
    }
    return $states;
}, 20, 2);

// Orden corporativo fijo en el listado administrativo de paginas.
add_action('pre_get_posts', function ($query) {
    global $pagenow;
    if (!is_admin() || $pagenow !== 'edit.php' || !$query->is_main_query() || $query->get('post_type') !== 'page') return;
    $query->set('orderby', 'post__in');
}, PHP_INT_MAX);
add_filter('posts_orderby', function ($orderby, $query) {
    global $pagenow, $wpdb;
    if (!is_admin() || $pagenow !== 'edit.php' || !$query->is_main_query() || $query->get('post_type') !== 'page') return $orderby;
    return "CASE {$wpdb->posts}.ID WHEN 10 THEN 1 WHEN 42 THEN 2 WHEN 945 THEN 3 WHEN 326 THEN 4 WHEN 128 THEN 5 WHEN 8 THEN 6 WHEN 133 THEN 7 ELSE 8 END ASC, {$wpdb->posts}.post_title ASC";
}, PHP_INT_MAX, 2);




