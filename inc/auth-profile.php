<?php
/**
 * Controle de acesso, segurança, customização da tela de login e foto de perfil.
 *
 * @package Intranet3C
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Redireciona visitantes não autenticados para a tela de login
 */
function bloquear_site_para_visitantes() {
    if (!is_user_logged_in() && !is_admin()) {
        auth_redirect();
    }
}
add_action('template_redirect', 'bloquear_site_para_visitantes');

/**
 * Redirecionamento pós-login: Administradores vão para /wp-admin, assinantes vão para a Home
 */
function intranet_login_redirect($redirect_to, $request, $user) {
    if (isset($user->roles) && is_array($user->roles)) {
        if (in_array('administrator', $user->roles, true)) {
            return admin_url();
        }
        return home_url('/');
    }
    return $redirect_to;
}
add_filter('login_redirect', 'intranet_login_redirect', 10, 3);

/**
 * Impede que usuários sem permissão de administração naveguem pelo wp-admin.
 *
 * O perfil continua liberado porque é usado para troca de foto e dados
 * pessoais. Requisições AJAX e admin-post também seguem liberadas para não
 * quebrar formulários dos plugins.
 */
function intranet_restrict_admin_area() {
    if (!is_user_logged_in() || current_user_can('manage_options')) {
        return;
    }

    if (function_exists('wp_doing_ajax') && wp_doing_ajax()) {
        return;
    }

    global $pagenow;

    $allowed = array('profile.php', 'admin-ajax.php', 'admin-post.php', 'async-upload.php');

    if (in_array($pagenow, $allowed, true)) {
        return;
    }

    wp_safe_redirect(home_url('/'));
    exit;
}
add_action('admin_init', 'intranet_restrict_admin_area');

/**
 * Remove a barra de administração para quem não é administrador.
 */
function intranet_hide_admin_bar_for_subscribers($show) {
    return current_user_can('manage_options') ? $show : false;
}
add_filter('show_admin_bar', 'intranet_hide_admin_bar_for_subscribers');

/**
 * Esconder o menu "Painel" do admin para usuários que não são administradores
 */
function hide_dashboard_menu_for_non_admin() {
    if (!current_user_can('administrator')) {
        remove_menu_page('index.php');
        remove_submenu_page('index.php', 'index.php');
        remove_submenu_page('index.php', 'update-core.php');
    }
}
add_action('admin_menu', 'hide_dashboard_menu_for_non_admin', 999);

/**
 * Remover logo do WordPress da barra superior de administração
 */
function remover_logo_wp_admin_bar($wp_admin_bar) {
    $wp_admin_bar->remove_node('wp-logo');
}
add_action('admin_bar_menu', 'remover_logo_wp_admin_bar', 999);

/**
 * Enfileirar estilos e scripts customizados na tela de login
 */
function intranet_login_enqueue_scripts() {
    wp_enqueue_style(
        'ds-tokens',
        get_template_directory_uri() . '/design-system/design-tokens.css',
        array(),
        '1.2.3'
    );
    wp_enqueue_style(
        'intranet-login-custom',
        get_template_directory_uri() . '/assets/css/login-custom.css',
        array('ds-tokens'),
        '2.0.0'
    );
}
add_action('login_enqueue_scripts', 'intranet_login_enqueue_scripts');

/**
 * Injetar CSS dinâmico na tela de login a partir do Personalizador
 */
function intranet_login_dynamic_css() {
    $button_color = sanitize_hex_color(get_theme_mod('login_button_color', '#006494')) ?: '#006494';
    $form_bg      = sanitize_hex_color(get_theme_mod('login_form_bg', '#ffffff')) ?: '#ffffff';
    $text_color   = sanitize_hex_color(get_theme_mod('login_text_color', '#212529')) ?: '#212529';
    $page_bg      = sanitize_hex_color(get_theme_mod('login_page_bg', '#f0f2f5')) ?: '#f0f2f5';
    $button_hover = function_exists('darken_hex') ? darken_hex($button_color, 15) : $button_color;
    $button_hover = sanitize_hex_color($button_hover) ?: $button_color;

    $bg_blur    = absint(get_theme_mod('login_bg_blur', 6));
    $bg_opacity = absint(get_theme_mod('login_bg_opacity', 28));
    $bg_blur    = min(30, max(0, $bg_blur));
    $bg_opacity = min(100, max(0, $bg_opacity));
    $bg_opacity_value = number_format($bg_opacity / 100, 2, '.', '');

    echo '<style id="intranet-login-dynamic">
        body.login {
            --login-primary: ' . esc_attr($button_color) . ';
            --login-primary-hover: ' . esc_attr($button_hover) . ';
            --login-surface: ' . esc_attr($form_bg) . ';
            --login-text: ' . esc_attr($text_color) . ';
            --login-bg: ' . esc_attr($page_bg) . ';
            --login-bg-blur: ' . esc_attr($bg_blur) . 'px;
            --login-bg-opacity: ' . esc_attr($bg_opacity_value) . ';
            background-color: ' . esc_attr($page_bg) . ';
        }
        #login { background-color: ' . esc_attr($form_bg) . '; }
        .login-bg__image {
            filter: blur(var(--login-bg-blur));
            opacity: var(--login-bg-opacity);
        }
    </style>';
}
add_action('login_head', 'intranet_login_dynamic_css');

/**
 * Personaliza o logo da tela de login
 */
function intranet_login_logo() {
    $logo_url   = get_theme_mod('login_logo', get_template_directory_uri() . '/assets/images/logo.png');
    $logo_width = get_theme_mod('login_logo_width', '260');
    echo '<style>#login h1 a { background-image: url(' . esc_url($logo_url) . ') !important; background-size: contain !important; width: ' . esc_attr($logo_width) . 'px !important; height: 96px !important; max-width: 100%; }</style>';
}
add_action('login_head', 'intranet_login_logo');

/**
 * Traduz e substitui rótulos da tela de login
 */
function intranet_login_translations($translated, $text, $domain) {
    if ($domain !== 'default') {
        return $translated;
    }

    $screen = function_exists('get_current_screen') ? get_current_screen() : null;
    $is_login_page = (isset($_GET['action']) && $_GET['action'] === 'logout')
        || (isset($_GET['loggedout']) && $_GET['loggedout'] === 'true')
        || (function_exists('get_current_screen') && $screen && isset($screen->id) && $screen->id === 'login')
        || (basename($_SERVER['SCRIPT_FILENAME'] ?? '') === 'wp-login.php');

    if (!$is_login_page) {
        return $translated;
    }

    $label_username = get_theme_mod('login_label_username', '');
    $label_password = get_theme_mod('login_label_password', '');
    $button_text    = get_theme_mod('login_button_text', '');
    $lost_pw_text   = get_theme_mod('login_lost_password_text', '');

    $replacements = array();

    if (!empty($label_username)) {
        $replacements['Username or Email Address'] = $label_username;
        $replacements['Username'] = $label_username;
    }
    if (!empty($label_password)) {
        $replacements['Password'] = $label_password;
    }
    if (!empty($button_text)) {
        $replacements['Log In'] = $button_text;
        $replacements['Log in'] = $button_text;
    }
    if (!empty($lost_pw_text)) {
        $replacements['Lost your password?'] = $lost_pw_text;
    }

    if (isset($replacements[$text])) {
        return $replacements[$text];
    }

    return $translated;
}
add_filter('gettext', 'intranet_login_translations', 10, 3);

/**
 * Mensagem personalizada abaixo do logo de login
 */
function intranet_login_message() {
    $message = get_theme_mod('login_message_text', 'Você está desconectado agora.');
    return '<p class="login-message">' . esc_html($message) . '</p>';
}
add_filter('login_message', 'intranet_login_message');

/**
 * Imagem lateral e layout de duas colunas da tela de login
 */
function intranet_login_brand_markup() {
    $title = esc_js(get_bloginfo('name'));
    $subtitle = esc_js(__('Acesso restrito para servidores.', 'intranet'));
    $side_image_url = esc_url(get_theme_mod('login_side_image', get_template_directory_uri() . '/assets/images/maria-fumaca.jpg'));
    $show_lost_password = (bool) get_theme_mod('login_show_lost_password', false);
    $show_back_home     = (bool) get_theme_mod('login_show_back_home', false);
    $remember_default   = (bool) get_theme_mod('login_remember_checked', true);
    $back_text = get_theme_mod('login_back_text', __('Ir para Intranet', 'intranet'));
    $home_url = esc_url(home_url('/'));

    $script = '<script>document.addEventListener("DOMContentLoaded",function(){'
        . 'var l=document.getElementById("login");if(!l)return;'
        . 'var bg=document.createElement("div");bg.className="login-bg";bg.setAttribute("aria-hidden","true");'
        . 'bg.innerHTML="<div class=\"login-bg__image\" style=\"background-image:url(\'' . $side_image_url . '\')\"></div><div class=\"login-bg__overlay\"></div>";'
        . 'document.body.insertBefore(bg,document.body.firstChild);'
        . 'var h=l.querySelector("h1");'
        . 'var brand=document.createElement("div");brand.className="login-brand";'
        . 'brand.innerHTML="<p class=\"login-brand__title\">' . $title . '</p><p class=\"login-brand__subtitle\">' . $subtitle . '</p>";'
        . 'if(h){h.insertAdjacentElement("afterend",brand);}else{l.insertBefore(brand,l.firstChild);}'
        . ($show_lost_password ? '' : 'var nav=l.querySelector("#nav"); if(nav){nav.style.display="none";}')
        . ($show_back_home
            ? 'var b=l.querySelector("#backtoblog"); if(b){var a=b.querySelector("a"); if(a){a.textContent="\u2190 ' . esc_js($back_text) . '"; a.href="' . $home_url . '";}}'
            : 'var b=l.querySelector("#backtoblog"); if(b){b.style.display="none";}')
        . ($remember_default ? 'var r=l.querySelector("#rememberme"); if(r){r.checked=true;}' : '')
        . '});</script>';
    echo $script;
}
add_action('login_head', 'intranet_login_brand_markup');