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

/**
 * Personaliza o profile.php para assinantes.
 * Assinantes podem atualizar apenas: Data de Nascimento, Foto de Perfil e Secretaria.
 */
function intranet_is_restricted_profile_user() {
    return is_user_logged_in() && !current_user_can('manage_options');
}

function intranet_profile_admin_enqueue($hook) {
    if ($hook !== 'profile.php') {
        return;
    }

    // Estilo personalizado apenas para assinantes (não administradores).
    if (!intranet_is_restricted_profile_user()) {
        return;
    }

    wp_enqueue_style(
        'ds-tokens-profile',
        get_template_directory_uri() . '/design-system/design-tokens.css',
        array(),
        '1.2.3'
    );

    $css = get_template_directory() . '/assets/css/admin-profile.css';
    if (file_exists($css)) {
        wp_enqueue_style(
            'intranet-admin-profile',
            get_template_directory_uri() . '/assets/css/admin-profile.css',
            array('ds-tokens-profile'),
            (string) filemtime($css)
        );
    }
}
add_action('admin_enqueue_scripts', 'intranet_profile_admin_enqueue');

function intranet_profile_admin_body_class($classes) {
    global $pagenow;
    if ($pagenow === 'profile.php' && intranet_is_restricted_profile_user()) {
        $classes .= ' intranet-profile-restricted';
    }
    return $classes;
}
add_filter('admin_body_class', 'intranet_profile_admin_body_class');

function intranet_profile_restricted_head() {
    global $pagenow;
    if ($pagenow !== 'profile.php' || !intranet_is_restricted_profile_user()) {
        return;
    }
    ?>
    <style id="intranet-profile-restricted-css">
        /* Assinante: exibe apenas Data de Nascimento, Foto de Perfil e Secretaria */
        body.intranet-profile-restricted #your-profile > h2,
        body.intranet-profile-restricted #your-profile > h3,
        body.intranet-profile-restricted #your-profile > p:not(.submit),
        body.intranet-profile-restricted #your-profile > table.form-table,
        body.intranet-profile-restricted #your-profile .user-profile-picture,
        body.intranet-profile-restricted #your-profile .user-profile-picture-section-wrap,
        body.intranet-profile-restricted #your-profile .application-passwords,
        body.intranet-profile-restricted #your-profile #application-passwords-section,
        body.intranet-profile-restricted #your-profile .user-pass1-wrap,
        body.intranet-profile-restricted #your-profile .user-pass2-wrap,
        body.intranet-profile-restricted #your-profile .reset-pass-submit,
        body.intranet-profile-restricted #your-profile .pw-weak,
        body.intranet-profile-restricted #your-profile #password,
        body.intranet-profile-restricted #your-profile .user-sessions-wrap {
            display: none !important;
        }

        /* Reexibe apenas os blocos dos 3 campos permitidos (visual fica no admin-profile.css) */
        body.intranet-profile-restricted #your-profile h3:has(+ table.form-table #data_nascimento),
        body.intranet-profile-restricted #your-profile h3:has(+ table.form-table #secretaria),
        body.intranet-profile-restricted #your-profile h3:has(+ table.form-table #custom_avatar) {
            display: block !important;
        }

        body.intranet-profile-restricted #your-profile table.form-table:has(#data_nascimento),
        body.intranet-profile-restricted #your-profile table.form-table:has(#secretaria),
        body.intranet-profile-restricted #your-profile table.form-table:has(#custom_avatar) {
            display: table !important;
            width: 100%;
        }
    </style>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        var form = document.getElementById('your-profile');
        if (!form) return;

        ['data_nascimento', 'secretaria', 'custom_avatar'].forEach(function (id) {
            var el = document.getElementById(id);
            if (!el) return;
            var table = el.closest('table.form-table');
            if (table) {
                table.style.setProperty('display', 'table', 'important');
                var prev = table.previousElementSibling;
                if (prev && (prev.tagName === 'H2' || prev.tagName === 'H3')) {
                    prev.style.setProperty('display', 'block', 'important');
                }
            }
        });

        // Evita envio de campos sensíveis caso algum plugin/markup os reintroduza.
        var allowed = {
            data_nascimento: 1, secretaria: 1, custom_avatar: 1,
            action: 1, user_id: 1, nonce: 1, _wpnonce: 1, _wp_http_referer: 1,
            from: 1, checkuser_id: 1, admin_bar_front: 1, submit: 1,
            wp_http_referer: 1
        };
        form.addEventListener('submit', function () {
            Array.prototype.forEach.call(form.querySelectorAll('input, select, textarea'), function (field) {
                if (!field.name) return;
                if (allowed[field.name]) return;
                if (field.type === 'hidden' && field.name.indexOf('_wpnonce') !== -1) return;
                field.disabled = true;
            });
        });
    });
    </script>
    <?php
}
add_action('admin_head-profile.php', 'intranet_profile_restricted_head');

/**
 * Botão "Voltar para a Intranet" no topo do perfil (assinantes).
 */
function intranet_profile_back_home_button() {
    global $pagenow;
    if ($pagenow !== 'profile.php' || !intranet_is_restricted_profile_user()) {
        return;
    }
    ?>
    <div class="intranet-back-home-wrap intranet-profile-topbar">
        <a class="intranet-back-home-btn" href="<?php echo esc_url(home_url('/')); ?>">
            <span class="dashicons dashicons-arrow-left-alt2" aria-hidden="true"></span>
            <?php esc_html_e('Voltar para a Intranet', 'intranet'); ?>
        </a>
        <a class="intranet-profile-logout-link" href="<?php echo esc_url(wp_logout_url(home_url('/'))); ?>">
            <span class="dashicons dashicons-exit" aria-hidden="true"></span>
            <?php esc_html_e('Sair', 'intranet'); ?>
        </a>
    </div>
    <div class="intranet-back-home-wrap">
        <p class="intranet-profile-only-notice">
            <?php esc_html_e('Atualize aqui sua data de nascimento, foto de perfil e secretaria.', 'intranet'); ?>
        </p>
    </div>
    <?php
}
add_action('admin_notices', 'intranet_profile_back_home_button');

/**
 * Bloqueia no servidor alterações de campos não permitidos para assinantes.
 */
function intranet_lock_profile_post_for_non_admins() {
    if (!intranet_is_restricted_profile_user()) {
        return;
    }

    global $pagenow;
    if ($pagenow !== 'profile.php') {
        return;
    }

    if (strtoupper($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        return;
    }

    $blocked = array(
        'email', 'first_name', 'last_name', 'nickname', 'display_name', 'url',
        'description', 'pass1', 'pass2', 'pass1-text', 'role',
        'admin_color', 'rich_editing', 'syntax_highlighting', 'comment_shortcuts',
        'admin_bar_front', 'locale', 'aim', 'yim', 'jabber',
    );

    foreach ($blocked as $key) {
        unset($_POST[$key]);
        unset($_REQUEST[$key]);
    }
}
add_action('admin_init', 'intranet_lock_profile_post_for_non_admins', 1);

/**
 * Garante no servidor que dados sensíveis não mudem para não-admins.
 */
function intranet_restrict_profile_fields_for_subscribers($errors, $update, $user) {
    if (!$update || !intranet_is_restricted_profile_user()) {
        return;
    }

    $current = get_userdata($user->ID);
    if (!$current) {
        return;
    }

    $user->user_email   = $current->user_email;
    $user->user_url     = $current->user_url;
    $user->display_name = $current->display_name;
    $user->nickname     = $current->nickname;
    $user->first_name   = $current->first_name;
    $user->last_name    = $current->last_name;
    $user->description  = $current->description;
    $user->user_pass    = $current->user_pass;

    // Remove erros de campos ocultos que o assinante não edita neste perfil.
    if (is_wp_error($errors)) {
        foreach (array('nickname', 'empty_email', 'invalid_email', 'email_exists', 'pass', 'user_login', 'first_name', 'last_name') as $code) {
            $errors->remove($code);
        }
    }
}
add_action('user_profile_update_errors', 'intranet_restrict_profile_fields_for_subscribers', 10, 3);

/**
 * Permite que assinantes enviem a foto de perfil pelo uploader do WordPress.
 * Sem isso, o media uploader/async-upload bloqueia com "Sem permissão para enviar arquivos".
 */
function intranet_allow_subscriber_profile_uploads($allcaps, $caps, $args, $user) {
    if (empty($user) || empty($user->ID) || empty($user->roles) || !in_array('subscriber', (array) $user->roles, true)) {
        return $allcaps;
    }

    // Mantém o escopo no admin (profile.php / async-upload / admin-ajax).
    if (!is_admin()) {
        return $allcaps;
    }

    $allcaps['upload_files'] = true;
    return $allcaps;
}
add_filter('user_has_cap', 'intranet_allow_subscriber_profile_uploads', 10, 4);

/**
 * Limita a biblioteca de mídia do assinante aos próprios uploads.
 */
function intranet_limit_media_modal_to_own_uploads($query_args) {
    $user = wp_get_current_user();
    if (!$user || !in_array('subscriber', (array) $user->roles, true) || current_user_can('manage_options')) {
        return $query_args;
    }

    $query_args['author'] = (int) $user->ID;
    return $query_args;
}
add_filter('ajax_query_attachments_args', 'intranet_limit_media_modal_to_own_uploads');

/**
 * Fallback: restringe consultas de anexos no admin aos próprios arquivos do assinante.
 */
function intranet_limit_media_to_own_uploads($query) {
    if (!is_admin() || !is_user_logged_in() || current_user_can('manage_options')) {
        return;
    }

    $user = wp_get_current_user();
    if (!$user || !in_array('subscriber', (array) $user->roles, true)) {
        return;
    }

    $post_type = $query->get('post_type');
    $is_attachment_query = ($post_type === 'attachment')
        || (is_array($post_type) && in_array('attachment', $post_type, true));

    if ($is_attachment_query) {
        $query->set('author', (int) $user->ID);
    }
}
add_action('pre_get_posts', 'intranet_limit_media_to_own_uploads');