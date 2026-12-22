<?php
/**
 * Catálogo de serviços da intranet.
 *
 * Centraliza os serviços oferecidos pelos plugins ativos, permitindo que a
 * home, o hub de serviços e as páginas internas compartilhem a mesma fonte
 * de dados (rótulo, descrição, ícone, cor, shortcode e grupo).
 *
 * @package Intranet3C
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Retorna os serviços padrão do catálogo.
 *
 * @return array<int, array<string, mixed>>
 */
function intranet_default_services_list() {
    return array(
        array(
            'slug'        => 'ramais',
            'label'       => __('Ramais', 'intranet'),
            'description' => __('Consulte os ramais telefônicos por secretaria, setor ou responsável.', 'intranet'),
            'url'         => home_url('/ramais/'),
            'icon'        => 'fas fa-phone-alt',
            'color'       => '#006494',
            'featured'    => true,
            'shortcode'   => 'lista_ramais',
            'group'       => 'comunicacao',
        ),
        array(
            'slug'        => 'documentos',
            'label'       => __('Documentos', 'intranet'),
            'description' => __('Acesse leis, decretos, formulários e arquivos institucionais.', 'intranet'),
            'url'         => home_url('/documentos/'),
            'icon'        => 'fas fa-folder-open',
            'color'       => '#0582ca',
            'featured'    => true,
            'shortcode'   => 'simple_file_list',
            'group'       => 'administrativo',
        ),
        array(
            'slug'        => 'calendario',
            'label'       => __('Calendário', 'intranet'),
            'description' => __('Acompanhe eventos, prazos e agendas da administração municipal.', 'intranet'),
            'url'         => home_url('/calendario/'),
            'icon'        => 'fas fa-calendar-alt',
            'color'       => '#2e7d32',
            'featured'    => true,
            'shortcode'   => 'eventos-completo',
            'group'       => 'administrativo',
        ),
        array(
            'slug'        => 'helpdesk',
            'label'       => __('Helpdesk', 'intranet'),
            'description' => __('Abra e acompanhe chamados de suporte junto à equipe de TI.', 'intranet'),
            'url'         => home_url('/helpdesk/'),
            'icon'        => 'fas fa-headset',
            'color'       => '#e91e63',
            'featured'    => true,
            'shortcode'   => 'ticket_form',
            'group'       => 'comunicacao',
        ),
        array(
            'slug'        => 'assinatura',
            'label'       => __('Assinatura de E-mail', 'intranet'),
            'description' => __('Gere a assinatura institucional padronizada da sua secretaria.', 'intranet'),
            'url'         => home_url('/assinatura/'),
            'icon'        => 'fas fa-envelope-open-text',
            'color'       => '#ff9800',
            'featured'    => true,
            'shortcode'   => 'assinatura_email_form',
            'group'       => 'comunicacao',
        ),
        array(
            'slug'        => 'patrimonios',
            'label'       => __('Patrimônios', 'intranet'),
            'description' => __('Solicite e acompanhe transferências de bens patrimoniais.', 'intranet'),
            'url'         => home_url('/patrimonios/'),
            'icon'        => 'fas fa-clipboard-list',
            'color'       => '#795548',
            'featured'    => true,
            'shortcode'   => 'patrimonio_form',
            'group'       => 'administrativo',
        ),
        array(
            'slug'        => 'transporte',
            'label'       => __('Recarga do Transporte', 'intranet'),
            'description' => __('Confira o calendário de recarga do transporte coletivo.', 'intranet'),
            'url'         => home_url('/transporte/'),
            'icon'        => 'fas fa-bus',
            'color'       => '#3f51b5',
            'featured'    => true,
            'shortcode'   => 'calendario_recarga_completo',
            'group'       => 'municipio',
        ),
        array(
            'slug'        => 'coleta-seletiva',
            'label'       => __('Coleta Seletiva', 'intranet'),
            'description' => __('Consulte horários de coleta urbana, rural, seletiva e ecopontos.', 'intranet'),
            'url'         => home_url('/coleta-seletiva/'),
            'icon'        => 'fas fa-recycle',
            'color'       => '#00897b',
            'featured'    => true,
            'shortcode'   => 'cidadelimpa',
            'group'       => 'municipio',
        ),
        array(
            'slug'        => 'adocao',
            'label'       => __('Adoção de Pets', 'intranet'),
            'description' => __('Conheça os animais disponíveis para adoção responsável.', 'intranet'),
            'url'         => home_url('/adocao/'),
            'icon'        => 'fas fa-dog',
            'color'       => '#9c27b0',
            'featured'    => false,
            'shortcode'   => 'adocao_pets',
            'group'       => 'municipio',
        ),
        array(
            'slug'        => 'autoridades',
            'label'       => __('Autoridades Municipais', 'intranet'),
            'description' => __('Consulte a lista oficial de autoridades, cargos e instituições.', 'intranet'),
            'url'         => home_url('/autoridades/'),
            'icon'        => 'fas fa-landmark',
            'color'       => '#00a6fb',
            'featured'    => false,
            'shortcode'   => 'lista_autoridades_municipais',
            'group'       => 'municipio',
        ),
        array(
            'slug'        => 'telefones',
            'label'       => __('Linhas Telefônicas', 'intranet'),
            'description' => __('Solicite cadastro, atualização ou cancelamento de linhas.', 'intranet'),
            'url'         => home_url('/telefones/'),
            'icon'        => 'fas fa-mobile-alt',
            'color'       => '#00bcd4',
            'featured'    => false,
            'shortcode'   => 'formulario_linha_telefonica',
            'group'       => 'comunicacao',
        ),
    );
}

/**
 * Retorna o catálogo de serviços (com suporte a personalizações salvas no Customizer).
 *
 * @return array<string, array<string, mixed>>
 */
function intranet_services() {
    static $services = null;

    if ($services !== null) {
        return $services;
    }

    $custom_data = get_theme_mod('services_data');
    if (!empty($custom_data)) {
        $decoded = json_decode($custom_data, true);
        if (is_array($decoded) && !empty($decoded)) {
            $services = array();
            foreach ($decoded as $item) {
                if (empty($item['label'])) {
                    continue;
                }
                $slug = !empty($item['slug']) ? sanitize_title($item['slug']) : sanitize_title($item['label']);
                $services[$slug] = array(
                    'slug'        => $slug,
                    'label'       => $item['label'],
                    'description' => isset($item['description']) ? $item['description'] : '',
                    'url'         => !empty($item['url']) ? $item['url'] : home_url('/' . $slug . '/'),
                    'icon'        => !empty($item['icon']) ? $item['icon'] : 'fas fa-th-large',
                    'color'       => !empty($item['color']) ? $item['color'] : '#006494',
                    'featured'    => isset($item['featured']) ? (bool) $item['featured'] : true,
                    'group'       => isset($item['group']) ? $item['group'] : 'geral',
                    'shortcode'   => isset($item['shortcode']) ? $item['shortcode'] : '',
                );
            }
            if (!empty($services)) {
                return apply_filters('intranet_services', $services);
            }
        }
    }

    $raw_list = intranet_default_services_list();
    $services = array();
    foreach ($raw_list as $item) {
        $services[$item['slug']] = $item;
    }

    return apply_filters('intranet_services', $services);
}

/**
 * Retorna os dados de um serviço pelo slug.
 *
 * @param string $slug Slug do serviço.
 * @return array<string, mixed>|null
 */
function intranet_get_service($slug) {
    $services = intranet_services();

    return isset($services[$slug]) ? $services[$slug] : null;
}

/**
 * Verifica se a página de um serviço existe e está publicada.
 *
 * @param string $slug Slug do serviço.
 * @return bool
 */
function intranet_service_page_exists($slug) {
    $page = get_page_by_path($slug);

    return ($page instanceof WP_Post && 'publish' === $page->post_status);
}

/**
 * Verifica se um serviço pode ser exibido (página publicada, link direto ou plugin ativo).
 *
 * @param string $slug Slug do serviço.
 * @return bool
 */
function intranet_service_is_available($slug) {
    $service = intranet_get_service($slug);

    if (!$service) {
        return false;
    }

    // Se o serviço tem uma URL direta informada pelo administrador, está sempre disponível
    if (!empty($service['url'])) {
        return true;
    }

    if (!intranet_service_page_exists($slug)) {
        return false;
    }

    if (!empty($service['shortcode']) && !shortcode_exists($service['shortcode'])) {
        return false;
    }

    return true;
}

/**
 * Retorna a URL de um serviço.
 *
 * @param string $slug Slug do serviço.
 * @return string
 */
function intranet_service_url($slug) {
    $service = intranet_get_service($slug);
    if ($service && !empty($service['url'])) {
        return esc_url($service['url']);
    }

    $page = get_page_by_path($slug);

    if ($page instanceof WP_Post && 'publish' === $page->post_status) {
        return get_permalink($page);
    }

    return home_url('/' . sanitize_title($slug) . '/');
}

/**
 * Retorna a página de notícias configurada (ou a página com o slug noticias).
 *
 * @return string
 */
function intranet_news_url() {
    $page_for_posts = (int) get_option('page_for_posts');

    if ($page_for_posts) {
        return get_permalink($page_for_posts);
    }

    $page = get_page_by_path('noticias');

    if ($page instanceof WP_Post) {
        return get_permalink($page);
    }

    return home_url('/noticias/');
}

/**
 * Renderiza o grid de serviços (hub).
 *
 * @param array<string, mixed> $args Opções de exibição.
 * @return void
 */
function intranet_render_services_grid($args = array()) {
    $defaults = array(
        'featured_only' => (bool) get_theme_mod('services_hub_featured_only', true),
        'group'         => '',
        'limit'         => (int) get_theme_mod('services_hub_limit', 0),
        'show_header'   => false,
        'title'         => get_theme_mod('services_hub_title', __('Central de Serviços', 'intranet')),
        'subtitle'      => get_theme_mod('services_hub_subtitle', __('Tudo o que você precisa para o dia a dia, em um só lugar.', 'intranet')),
        'show_btn'      => (bool) get_theme_mod('services_hub_show_btn', true),
        'btn_text'      => get_theme_mod('services_hub_btn_text', __('Ver todos os serviços', 'intranet')),
        'btn_url'       => get_theme_mod('services_hub_btn_url', ''),
    );
    $args = wp_parse_args($args, $defaults);

    $items = array();

    foreach (intranet_services() as $slug => $service) {
        if (!intranet_service_is_available($slug)) {
            continue;
        }

        if ($args['featured_only'] && empty($service['featured'])) {
            continue;
        }

        if (!empty($args['group']) && $args['group'] !== $service['group']) {
            continue;
        }

        $items[] = array_merge($service, array('slug' => $slug));

        if ($args['limit'] > 0 && count($items) >= (int) $args['limit']) {
            break;
        }
    }

    if (empty($items)) {
        return;
    }

    $ver_tudo_url = !empty($args['btn_url']) ? $args['btn_url'] : intranet_service_url('servicos');
    ?>
    <section class="services-hub" aria-labelledby="services-hub-title">
        <?php if ($args['show_header']) : ?>
            <div class="section-header services-hub-header ds-page-header">
                <div class="ds-page-header__main">
                    <h3 id="services-hub-title" class="ds-page-header__title"><?php echo esc_html($args['title']); ?></h3>
                    <p class="section-subtitle ds-page-header__description"><?php echo esc_html($args['subtitle']); ?></p>
                </div>
                <?php if (!empty($args['show_btn'])) : ?>
                    <div class="ds-page-header__actions">
                        <a class="ver-tudo ds-btn ds-btn--ghost ds-btn--sm" href="<?php echo esc_url($ver_tudo_url); ?>">
                            <?php echo esc_html($args['btn_text']); ?>
                            <i class="fas fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="services-grid ds-grid">
            <?php foreach ($items as $item) :
                $item_url  = !empty($item['url']) ? $item['url'] : intranet_service_url($item['slug']);
                $home_host = wp_parse_url(home_url(), PHP_URL_HOST);
                $url_host  = wp_parse_url($item_url, PHP_URL_HOST);
                $is_ext    = (!empty($url_host) && $url_host !== $home_host);
                $target    = $is_ext ? ' target="_blank" rel="noopener noreferrer"' : '';
            ?>
                <a class="service-card ds-card ds-card--interactive" href="<?php echo esc_url($item_url); ?>"<?php echo $target; ?>
                   style="--service-color: <?php echo esc_attr($item['color']); ?>">
                    <span class="service-icon ds-card__icon" aria-hidden="true">
                        <i class="<?php echo esc_attr($item['icon']); ?>"></i>
                    </span>
                    <span class="service-copy ds-card__body">
                        <span class="service-title ds-card__title"><?php echo esc_html($item['label']); ?></span>
                        <span class="service-description ds-card__description"><?php echo esc_html($item['description']); ?></span>
                    </span>
                </a>
            <?php endforeach; ?>
        </div>
    </section>
    <?php
}

/**
 * Renderiza a navegação horizontal entre serviços nas páginas internas.
 *
 * @param string $current_slug Slug do serviço atual.
 * @return void
 */
function intranet_render_service_tabs($current_slug = '') {
    $items = array();

    foreach (intranet_services() as $slug => $service) {
        if (intranet_service_is_available($slug)) {
            $items[] = array_merge($service, array('slug' => $slug));
        }
    }

    if (count($items) < 2) {
        return;
    }
    ?>
    <nav class="service-tabs ds-tabs" aria-label="<?php esc_attr_e('Navegação entre serviços', 'intranet'); ?>">
        <div class="ds-tabs__list" data-tabs role="tablist">
            <a class="service-tab ds-tabs__tab<?php echo empty($current_slug) ? ' is-active' : ''; ?>"
               href="<?php echo esc_url(intranet_service_url('servicos')); ?>"
               role="tab"
               aria-selected="<?php echo empty($current_slug) ? 'true' : 'false'; ?>"
               <?php echo empty($current_slug) ? 'aria-current="page"' : ''; ?>>
                <i class="<?php echo esc_attr('fas fa-th-large'); ?>" aria-hidden="true"></i>
                <span><?php esc_html_e('Todos', 'intranet'); ?></span>
            </a>
            <?php foreach ($items as $item) : ?>
                <a class="service-tab ds-tabs__tab<?php echo $current_slug === $item['slug'] ? ' is-active' : ''; ?>"
                   href="<?php echo esc_url(intranet_service_url($item['slug'])); ?>"
                   role="tab"
                   aria-selected="<?php echo $current_slug === $item['slug'] ? 'true' : 'false'; ?>"
                   <?php echo $current_slug === $item['slug'] ? 'aria-current="page"' : ''; ?>>
                    <i class="<?php echo esc_attr($item['icon']); ?>" aria-hidden="true"></i>
                    <span><?php echo esc_html($item['label']); ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </nav>
    <?php
}

/**
 * Shortcode [intranet_servicos] para o hub e páginas internas.
 *
 * @param array<string, string> $atts Atributos do shortcode.
 * @return string
 */
function intranet_services_shortcode($atts) {
    $atts = shortcode_atts(array(
        'grupo'     => '',
        'destaques' => 'nao',
        'limite'    => 0,
    ), $atts, 'intranet_servicos');

    ob_start();
    intranet_render_services_grid(array(
        'featured_only' => in_array(strtolower($atts['destaques']), array('sim', '1', 'true'), true),
        'group'         => sanitize_key($atts['grupo']),
        'limit'         => absint($atts['limite']),
    ));
    return ob_get_clean();
}
add_shortcode('intranet_servicos', 'intranet_services_shortcode');

/**
 * Controle customizado do repetidor de serviços para o Customizer.
 */
if (class_exists('WP_Customize_Control')) {

class Intranet_Services_Repeater_Control extends WP_Customize_Control {
    public $type = 'services_repeater';

    public function enqueue() {
        wp_enqueue_script('jquery-ui-sortable');
        wp_enqueue_script(
            'intranet-customizer-services',
            get_template_directory_uri() . '/assets/js/customizer-services.js',
            array('jquery', 'jquery-ui-sortable'),
            wp_get_theme()->get('Version'),
            true
        );
        wp_localize_script('intranet-customizer-services', 'intranetServicesData', array(
            'icons'    => function_exists('intranet_fa_icons_list') ? intranet_fa_icons_list() : array(),
            'defaults' => intranet_default_services_list(),
        ));
        wp_enqueue_style(
            'intranet-customizer-services',
            get_template_directory_uri() . '/assets/css/customizer-services.css',
            array(),
            wp_get_theme()->get('Version')
        );
    }

    public function render_content() {
        ?>
        <label>
            <span class="customize-control-title"><?php echo esc_html($this->label); ?></span>
            <?php if (!empty($this->description)) : ?>
                <span class="description customize-control-description"><?php echo esc_html($this->description); ?></span>
            <?php endif; ?>
        </label>
        <div class="services-repeater">
            <ul class="services-repeater-list"></ul>
            <div class="services-repeater-toolbar">
                <button type="button" class="button button-primary services-add-item">
                    <span class="dashicons dashicons-plus-alt2"></span> Adicionar Novo Serviço
                </button>
                <button type="button" class="button services-sort-alpha" title="Ordenar serviços em ordem alfabética (A–Z) pelo título">
                    <span class="dashicons dashicons-sort"></span> Ordenar A–Z
                </button>
            </div>
        </div>
        <textarea class="services-repeater-value" <?php $this->link(); ?> hidden></textarea>
        <?php
    }
}

}
