<?php
/**
 * Configurações básicas do tema, suporte, menus, widgets e enfileiramento de scripts/estilos.
 *
 * @package Intranet3C
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Suporte do tema, textos e configurações iniciais
 */
function intranet_setup() {
    // Suporte a tags de título automáticas
    add_theme_support('title-tag');

    // Suporte a thumbnails
    add_theme_support('post-thumbnails');
    add_image_size('noticia-thumb', 400, 250, true);

    // Suporte a resumo nas páginas (usado no subtítulo do cabeçalho)
    add_post_type_support('page', 'excerpt');

    // Suporte a tradução
    load_theme_textdomain('intranet', get_template_directory() . '/languages');

    // Suporte a HTML5
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script'
    ));
}
add_action('after_setup_theme', 'intranet_setup');

/**
 * Registro de menus de navegação
 */
function intranet_menus() {
    register_nav_menus(array(
        'menu-principal' => __('Menu Principal', 'intranet')
    ));
}
add_action('after_setup_theme', 'intranet_menus');

/**
 * Enfileiramento de scripts e estilos
 */
function intranet_scripts() {
    // Design System da Prefeitura (tokens e componentes)
    // A ordem é obrigatória: tokens primeiro, componentes depois.
    wp_enqueue_style(
        'ds-tokens',
        get_template_directory_uri() . '/design-system/design-tokens.css',
        array(),
        '1.2.3'
    );

    wp_enqueue_style(
        'ds-components',
        get_template_directory_uri() . '/design-system/components.css',
        array('ds-tokens'),
        '1.2.3'
    );

    // Camada visual do tema, construída sobre os tokens/componentes do Design System
    wp_enqueue_style(
        'intranet-ds',
        get_template_directory_uri() . '/assets/css/intranet-ds.css',
        array('ds-components', 'google-fonts-inter', 'font-awesome'),
        wp_get_theme()->get('Version') . '.flip2'
    );

    // Google Fonts (Inter) - Enfileirado corretamente no head para evitar render-blocking
    wp_enqueue_style(
        'google-fonts-inter',
        'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap',
        array(),
        null
    );

    // Font Awesome 6
    wp_enqueue_style(
        'font-awesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css',
        array(),
        '6.4.0'
    );

    // Dashicons nativo do WordPress
    wp_enqueue_style('dashicons');

    // Script do menu mobile
    wp_enqueue_script(
        'intranet-mobile-menu',
        get_template_directory_uri() . '/assets/js/mobile-menu.js',
        array(),
        wp_get_theme()->get('Version'),
        true
    );

    // Comportamentos do Design System (modais, abas e grupos alternáveis)
    wp_enqueue_script(
        'intranet-ds-components',
        get_template_directory_uri() . '/assets/js/ds-components.js',
        array(),
        wp_get_theme()->get('Version'),
        true
    );

    // Recursos avançados: Spotlight Search (Ctrl+K), Acessibilidade e Drawer Mobile
    wp_enqueue_script(
        'intranet-features',
        get_template_directory_uri() . '/assets/js/intranet-features.js',
        array(),
        wp_get_theme()->get('Version'),
        true
    );

    wp_localize_script('intranet-features', 'wpApiSettings', array(
        'root'  => esc_url_raw(rest_url()),
        'nonce' => wp_create_nonce('wp_rest'),
    ));
}
add_action('wp_enqueue_scripts', 'intranet_scripts');

/**
 * Pré-conexão de recursos externos para alta performance
 */
function intranet_resource_hints($urls, $relation_type) {
    if ('preconnect' === $relation_type) {
        $urls[] = array(
            'href' => 'https://fonts.googleapis.com',
            'crossorigin' => 'anonymous',
        );
        $urls[] = array(
            'href' => 'https://fonts.gstatic.com',
            'crossorigin' => 'anonymous',
        );
        $urls[] = array(
            'href' => 'https://cdnjs.cloudflare.com',
            'crossorigin' => 'anonymous',
        );
    }
    return $urls;
}
add_filter('wp_resource_hints', 'intranet_resource_hints', 10, 2);

/**
 * Adiciona uma meta description básica quando não há plugin de SEO ativo.
 */
function intranet_meta_description() {
    if (is_admin() || is_feed() || is_404()) {
        return;
    }

    if (defined('WPSEO_VERSION') || defined('RANK_MATH_VERSION') || defined('AIOSEO_VERSION')) {
        return;
    }

    $description = '';

    if (is_front_page()) {
        $description = get_theme_mod('hero_description', get_bloginfo('description'));
    } elseif (is_singular()) {
        $description = get_the_excerpt();

        if (empty($description)) {
            $description = get_post_field('post_content', get_queried_object_id());
        }
    } elseif (is_category() || is_tag() || is_tax() || is_post_type_archive()) {
        $description = get_the_archive_description();
    }

    $description = trim(wp_strip_all_tags((string) $description));

    if (empty($description)) {
        return;
    }

    $description = wp_trim_words($description, 30, '…');

    echo '<meta name="description" content="' . esc_attr($description) . '">' . PHP_EOL;
}
add_action('wp_head', 'intranet_meta_description', 1);

/**
 * Scripts para o Customizer
 */
function intranet_customizer_scripts() {
    wp_enqueue_style(
        'font-awesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css',
        array(),
        '6.4.0'
    );
}
add_action('customize_controls_enqueue_scripts', 'intranet_customizer_scripts');

/**
 * Registrar áreas de widgets (Sidebars)
 */
function intranet_widgets() {
    register_sidebar(array(
        'name'          => __('Barra Lateral', 'intranet'),
        'id'            => 'sidebar-1',
        'description'   => __('Adicione widgets para a barra lateral.', 'intranet'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));

    register_sidebar(array(
        'name'          => __('Rodapé', 'intranet'),
        'id'            => 'sidebar-footer',
        'description'   => __('Adicione widgets para o rodapé.', 'intranet'),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ));
}
add_action('widgets_init', 'intranet_widgets');

/**
 * Permitir upload de imagens WebP
 */
function webp_upload_mimes($existing_mimes) {
    $existing_mimes['webp'] = 'image/webp';
    return $existing_mimes;
}
add_filter('mime_types', 'webp_upload_mimes');

/**
 * Adicionar loading="lazy" e decoding="async" em anexos de imagem
 */
add_filter('wp_get_attachment_image_attributes', function ($attr) {
    $attr['loading']  = 'lazy';
    $attr['decoding'] = 'async';
    return $attr;
});

/**
 * Isolamento do shortcode de calendário contra conflitos de CSS
 */
add_filter('do_shortcode_tag', function ($output, $tag) {
    if ($tag === 'mostra-calendario') {
        return '<div style="all: initial !important;">' . $output . '</div>';
    }
    return $output;
}, 10, 2);

/**
 * Detecta o menu desktop que usa as classes do componente ds-nav.
 * O drawer mobile usa a mesma localização, mas não recebe as classes DS.
 */
function intranet_is_ds_nav_menu($args) {
    if (is_array($args)) {
        return isset($args['items_wrap']) && strpos($args['items_wrap'], 'ds-nav__list') !== false;
    }

    return isset($args->items_wrap) && strpos($args->items_wrap, 'ds-nav__list') !== false;
}

/**
 * Aplica as classes do componente ds-nav aos itens do menu desktop.
 */
add_filter('nav_menu_css_class', function ($classes, $item, $args) {
    if (!intranet_is_ds_nav_menu($args)) {
        return $classes;
    }

    $is_subitem = !empty($item->menu_item_parent);

    if ($is_subitem) {
        $classes[] = 'ds-nav__subitem';
        return $classes;
    }

    $classes[] = 'ds-nav__item';

    if (in_array('menu-item-has-children', $classes, true)) {
        $classes[] = 'ds-nav__item--has-children';
    }

    if (array_intersect(array('current-menu-item', 'current_page_item'), $classes)) {
        $classes[] = 'ds-nav__item--current';
    }

    return $classes;
}, 10, 3);

/**
 * Aplica a classe ds-nav__submenu aos submenus do menu desktop.
 */
add_filter('nav_menu_submenu_css_class', function ($classes, $args) {
    if (intranet_is_ds_nav_menu($args)) {
        $classes[] = 'ds-nav__submenu';
    }
    return $classes;
}, 10, 2);

/**
 * Aplica ds-nav__link / ds-nav__sublink aos links do menu desktop.
 */
add_filter('nav_menu_link_attributes', function ($atts, $item, $args) {
    if (!intranet_is_ds_nav_menu($args)) {
        return $atts;
    }

    $class = !empty($item->menu_item_parent) ? 'ds-nav__sublink' : 'ds-nav__link';
    $atts['class'] = trim((isset($atts['class']) ? $atts['class'] . ' ' : '') . $class);

    return $atts;
}, 10, 3);
