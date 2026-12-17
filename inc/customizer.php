<?php
/**
 * Configurações e seções do Personalizador (Customizer).
 *
 * @package Intranet3C
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Sanitiza o JSON dos atalhos rápidos
 */
function intranet_sanitize_atalhos_json($value) {
    $decoded = json_decode($value, true);
    if (!is_array($decoded)) {
        return json_encode(intranet_atalhos_defaults());
    }
    $sanitized = array();
    foreach ($decoded as $item) {
        if (!is_array($item)) {
            continue;
        }
        $label = isset($item['label']) ? sanitize_text_field($item['label']) : '';
        $sanitized[] = array(
            'label' => $label,
            'url'   => isset($item['url']) ? esc_url_raw($item['url']) : '',
            'icon'  => isset($item['icon']) ? sanitize_text_field($item['icon']) : '',
            'color' => isset($item['color']) ? sanitize_hex_color($item['color']) : '#006494',
        );
    }
    if (empty($sanitized)) {
        return json_encode(intranet_atalhos_defaults());
    }
    return json_encode($sanitized);
}

/**
 * Sanitiza o JSON dos serviços da Central de Serviços
 */
function intranet_sanitize_services_json($value) {
    $decoded = json_decode($value, true);
    if (!is_array($decoded)) {
        return json_encode(intranet_default_services_list());
    }
    $sanitized = array();
    foreach ($decoded as $item) {
        if (!is_array($item)) {
            continue;
        }
        $label = isset($item['label']) ? sanitize_text_field($item['label']) : '';
        if (empty($label)) {
            continue;
        }
        $slug = !empty($item['slug']) ? sanitize_title($item['slug']) : sanitize_title($label);
        $sanitized[] = array(
            'slug'        => $slug,
            'label'       => $label,
            'description' => isset($item['description']) ? sanitize_textarea_field($item['description']) : '',
            'url'         => isset($item['url']) ? esc_url_raw($item['url']) : '',
            'icon'        => isset($item['icon']) ? sanitize_text_field($item['icon']) : 'fas fa-th-large',
            'color'       => isset($item['color']) ? sanitize_hex_color($item['color']) : '#006494',
            'featured'    => isset($item['featured']) ? (bool) $item['featured'] : true,
            'group'       => isset($item['group']) ? sanitize_text_field($item['group']) : 'geral',
        );
    }
    if (empty($sanitized)) {
        return json_encode(intranet_default_services_list());
    }
    return json_encode($sanitized);
}

/**
 * Sanitiza checkboxes booleanos
 */
function intranet_sanitize_checkbox($checked) {
    return (isset($checked) && true === (bool) $checked);
}

/**
 * Classes personalizadas de controle para o Customizer
 */
add_action('customize_register', function() {
    if (class_exists('WP_Customize_Control')) {

        if (!class_exists('Intranet_Atalhos_Repeater_Control')) {
            class Intranet_Atalhos_Repeater_Control extends WP_Customize_Control {
                public $type = 'atalhos_repeater';

                public function enqueue() {
                    wp_enqueue_script('jquery-ui-sortable');
                    wp_enqueue_script(
                        'intranet-customizer-atalhos',
                        get_template_directory_uri() . '/assets/js/customizer-atalhos.js',
                        array('jquery', 'jquery-ui-sortable'),
                        wp_get_theme()->get('Version'),
                        true
                    );
                    wp_localize_script('intranet-customizer-atalhos', 'intranetAtalhos', array(
                        'icons'    => function_exists('intranet_fa_icons_list') ? intranet_fa_icons_list() : array(),
                        'defaults' => function_exists('intranet_atalhos_defaults') ? intranet_atalhos_defaults() : array(),
                    ));
                    wp_enqueue_style(
                        'intranet-customizer-atalhos',
                        get_template_directory_uri() . '/assets/css/customizer-atalhos.css',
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
                    <div class="atalhos-repeater">
                        <ul class="atalhos-repeater-list"></ul>
                        <button type="button" class="button atalhos-add-item">+ Adicionar Atalho</button>
                    </div>
                    <textarea class="atalhos-repeater-value" <?php $this->link(); ?> hidden></textarea>
                    <?php
                }
            }
        }

        if (!class_exists('Intranet_Services_Repeater_Control')) {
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
                        'defaults' => function_exists('intranet_default_services_list') ? intranet_default_services_list() : array(),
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
                        <button type="button" class="button button-primary services-add-item">
                            <span class="dashicons dashicons-plus-alt2"></span> Adicionar Novo Serviço
                        </button>
                    </div>
                    <textarea class="services-repeater-value" <?php $this->link(); ?> hidden></textarea>
                    <?php
                }
            }
        }

    }
}, 5);

/**
 * Registra seções e controles no Customizer
 */
function intranet_customize_register($wp_customize) {

    // ============================================
    // 1. Seção: Seções da Página Inicial (Ativar / Desativar)
    // ============================================
    $wp_customize->add_section('intranet_sections_toggle_section', array(
        'title'       => __('Visibilidade das Seções da Home', 'intranet'),
        'priority'    => 25,
        'description' => __('Ative ou desative facilmente qualquer bloco da página inicial.', 'intranet'),
    ));

    $sections_toggles = array(
        'home_show_hero'        => __('Exibir Hero Principal (Boas-vindas)', 'intranet'),
        'home_show_atalhos'     => __('Exibir Atalhos Rápidos em Destaque', 'intranet'),
        'home_show_servicos'    => __('Exibir Central de Serviços', 'intranet'),
        'home_show_payment'     => __('Exibir Banner do Próximo Pagamento', 'intranet'),
        'home_show_news'        => __('Exibir Últimas Notícias', 'intranet'),
        'home_show_metrics'     => __('Exibir Métricas Importantes', 'intranet'),
        'home_show_notices'     => __('Exibir Avisos Internos', 'intranet'),
        'home_show_recarga'     => __('Exibir Recarga do Transporte Coletivo', 'intranet'),
        'home_show_weather'     => __('Exibir Previsão do Tempo', 'intranet'),
        'home_show_birthdays'   => __('Exibir Aniversariantes do Dia', 'intranet'),
    );

    foreach ($sections_toggles as $key => $label) {
        $wp_customize->add_setting($key, array(
            'default'           => true,
            'sanitize_callback' => 'intranet_sanitize_checkbox',
        ));
        $wp_customize->add_control($key, array(
            'label'   => $label,
            'section' => 'intranet_sections_toggle_section',
            'type'    => 'checkbox',
        ));
    }

    // ============================================
    // 2. Seção: Atalhos em Destaque (Cards)
    // ============================================
    $wp_customize->add_section('intranet_atalhos_section', array(
        'title'       => __('Atalhos em Destaque (Cards)', 'intranet'),
        'priority'    => 30,
        'description' => __('Adicione, remova, edite e reordene os cartões de atalho exibidos entre o Hero e a Central de Serviços.', 'intranet'),
    ));

    $wp_customize->add_setting('atalhos_data', array(
        'default'           => json_encode(intranet_atalhos_defaults()),
        'sanitize_callback' => 'intranet_sanitize_atalhos_json',
        'transport'         => 'refresh',
    ));

    if (class_exists('Intranet_Atalhos_Repeater_Control')) {
        $wp_customize->add_control(new Intranet_Atalhos_Repeater_Control($wp_customize, 'atalhos_data', array(
            'label'       => __('Cartões de Atalho', 'intranet'),
            'description' => __('Arraste para reordenar. Defina o nome, URL de destino, classe de ícone Font Awesome e cor de destaque.', 'intranet'),
            'section'     => 'intranet_atalhos_section',
        )));
    }

    // ============================================
    // 3. Seção: Hero Principal
    // ============================================
    $wp_customize->add_section('intranet_hero_section', array(
        'title'       => __('Hero Principal (Boas-vindas)', 'intranet'),
        'priority'    => 35,
        'description' => __('Personalize o título, descrição, botões de ação e cores do banner principal.', 'intranet'),
    ));

    // Título e Descrição
    $wp_customize->add_setting('hero_title', array(
        'default'           => __('Bem-vindo à Intranet', 'intranet'),
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('hero_title', array(
        'label'   => __('Título (quando deslogado)', 'intranet'),
        'section' => 'intranet_hero_section',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('hero_description', array(
        'default'           => __('Um espaço pensado para você, servidor público de Três Corações, com acesso rápido a informações, documentos e serviços essenciais.', 'intranet'),
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('hero_description', array(
        'label'   => __('Descrição', 'intranet'),
        'section' => 'intranet_hero_section',
        'type'    => 'textarea',
    ));

    // Botão Primário
    $wp_customize->add_setting('hero_btn_text', array(
        'default'           => __('Acessar serviços', 'intranet'),
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('hero_btn_text', array(
        'label'   => __('Botão Primário: Texto', 'intranet'),
        'section' => 'intranet_hero_section',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('hero_btn_url', array(
        'default'           => '#servicos',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('hero_btn_url', array(
        'label'   => __('Botão Primário: Link', 'intranet'),
        'section' => 'intranet_hero_section',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('hero_btn_icon', array(
        'default'           => 'fas fa-th-large',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('hero_btn_icon', array(
        'label'       => __('Botão Primário: Ícone (Font Awesome)', 'intranet'),
        'section'     => 'intranet_hero_section',
        'type'        => 'text',
    ));

    // Botão Secundário
    $wp_customize->add_setting('hero_btn_sec_text', array(
        'default'           => __('Abrir chamado', 'intranet'),
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('hero_btn_sec_text', array(
        'label'   => __('Botão Secundário: Texto', 'intranet'),
        'section' => 'intranet_hero_section',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('hero_btn_sec_url', array(
        'default'           => '/helpdesk',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('hero_btn_sec_url', array(
        'label'   => __('Botão Secundário: Link', 'intranet'),
        'section' => 'intranet_hero_section',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('hero_btn_sec_icon', array(
        'default'           => 'fas fa-headset',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('hero_btn_sec_icon', array(
        'label'       => __('Botão Secundário: Ícone (Font Awesome)', 'intranet'),
        'section'     => 'intranet_hero_section',
        'type'        => 'text',
    ));

    // Cores do Degradê do Hero
    $wp_customize->add_setting('hero_gradient_start', array(
        'default'           => '#006494',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'hero_gradient_start', array(
        'label'   => __('Cor Inicial do Degradê', 'intranet'),
        'section' => 'intranet_hero_section',
    )));

    $wp_customize->add_setting('hero_gradient_end', array(
        'default'           => '#003554',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'hero_gradient_end', array(
        'label'   => __('Cor Final do Degradê', 'intranet'),
        'section' => 'intranet_hero_section',
    )));

    // Cores do Botão Primário
    $wp_customize->add_setting('hero_btn_bg_color', array(
        'default'           => '#ffffff',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'hero_btn_bg_color', array(
        'label'   => __('Cor de Fundo do Botão Primário', 'intranet'),
        'section' => 'intranet_hero_section',
    )));

    $wp_customize->add_setting('hero_btn_text_color', array(
        'default'           => '#006494',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'hero_btn_text_color', array(
        'label'   => __('Cor do Texto do Botão Primário', 'intranet'),
        'section' => 'intranet_hero_section',
    )));

    $wp_customize->add_setting('hero_btn_hover_bg_color', array(
        'default'           => '#ffffff',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'hero_btn_hover_bg_color', array(
        'label'   => __('Cor de Fundo no Hover', 'intranet'),
        'section' => 'intranet_hero_section',
    )));

    $wp_customize->add_setting('hero_btn_hover_text_color', array(
        'default'           => '#003554',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'hero_btn_hover_text_color', array(
        'label'   => __('Cor do Texto no Hover', 'intranet'),
        'section' => 'intranet_hero_section',
    )));

    // ============================================
    // 4. Seção: Central de Serviços
    // ============================================
    $wp_customize->add_section('intranet_services_section', array(
        'title'       => __('Central de Serviços', 'intranet'),
        'priority'    => 38,
        'description' => __('Configure os textos, botões e quais serviços aparecem em destaque na página inicial.', 'intranet'),
    ));

    // Título da Seção
    $wp_customize->add_setting('services_hub_title', array(
        'default'           => __('Central de Serviços', 'intranet'),
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('services_hub_title', array(
        'label'   => __('Título da Seção', 'intranet'),
        'section' => 'intranet_services_section',
        'type'    => 'text',
    ));

    // Subtítulo da Seção
    $wp_customize->add_setting('services_hub_subtitle', array(
        'default'           => __('Tudo o que você precisa para o dia a dia, em um só lugar.', 'intranet'),
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('services_hub_subtitle', array(
        'label'   => __('Subtítulo Descritivo', 'intranet'),
        'section' => 'intranet_services_section',
        'type'    => 'textarea',
    ));

    // Exibir Botão "Ver todos os serviços"
    $wp_customize->add_setting('services_hub_show_btn', array(
        'default'           => true,
        'sanitize_callback' => 'intranet_sanitize_checkbox',
    ));
    $wp_customize->add_control('services_hub_show_btn', array(
        'label'   => __('Exibir botão "Ver todos os serviços"', 'intranet'),
        'section' => 'intranet_services_section',
        'type'    => 'checkbox',
    ));

    // Texto do Botão "Ver todos os serviços"
    $wp_customize->add_setting('services_hub_btn_text', array(
        'default'           => __('Ver todos os serviços', 'intranet'),
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('services_hub_btn_text', array(
        'label'   => __('Texto do Botão "Ver todos"', 'intranet'),
        'section' => 'intranet_services_section',
        'type'    => 'text',
    ));

    // Link Personalizado do Botão
    $wp_customize->add_setting('services_hub_btn_url', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('services_hub_btn_url', array(
        'label'       => __('Link Personalizado do Botão (opcional)', 'intranet'),
        'description' => __('Deixe vazio para redirecionar automaticamente para a página da Central de Serviços.', 'intranet'),
        'section'     => 'intranet_services_section',
        'type'        => 'url',
    ));

    // Modo de Exibição
    $wp_customize->add_setting('services_hub_featured_only', array(
        'default'           => true,
        'sanitize_callback' => 'intranet_sanitize_checkbox',
    ));
    $wp_customize->add_control('services_hub_featured_only', array(
        'label'       => __('Filtrar apenas os Serviços em Destaque', 'intranet'),
        'description' => __('Quando desmarcado, todos os serviços ativos da intranet serão exibidos na grade.', 'intranet'),
        'section'     => 'intranet_services_section',
        'type'        => 'checkbox',
    ));

    // Limite Máximo de Itens
    $wp_customize->add_setting('services_hub_limit', array(
        'default'           => 0,
        'sanitize_callback' => 'absint',
    ));
    $wp_customize->add_control('services_hub_limit', array(
        'label'       => __('Limite Máximo de Cartões na Home (0 = todos)', 'intranet'),
        'description' => __('Defina um número fixo (ex: 6 ou 8) ou 0 para exibir todos os selecionados.', 'intranet'),
        'section'     => 'intranet_services_section',
        'type'        => 'number',
        'input_attrs' => array('min' => 0, 'max' => 30, 'step' => 1),
    ));

    // Gerenciador Completo de Serviços (Editar, Adicionar, Excluir e Reordenar)
    $wp_customize->add_setting('services_data', array(
        'default'           => json_encode(intranet_default_services_list()),
        'sanitize_callback' => 'intranet_sanitize_services_json',
        'transport'         => 'refresh',
    ));

    if (class_exists('Intranet_Services_Repeater_Control')) {
        $wp_customize->add_control(new Intranet_Services_Repeater_Control($wp_customize, 'services_data', array(
            'label'       => __('Gerenciar Serviços (Editar, Adicionar, Excluir e Reordenar)', 'intranet'),
            'description' => __('Personalize completamente os cartões da Central de Serviços. Arraste para reordenar, altere título, descrição, link, ícone Font Awesome, cor e marque os destaques.', 'intranet'),
            'section'     => 'intranet_services_section',
        )));
    }

    // ============================================
    // 5. Seção: Próximo Pagamento
    // ============================================
    $next_payment_defaults = intranet_next_payment_defaults();

    $wp_customize->add_section('intranet_next_payment_section', array(
        'title'       => __('Banner: Próximo Pagamento', 'intranet'),
        'priority'    => 40,
        'description' => __('Configura as informações, data e estilo do banner de pagamento na página inicial.', 'intranet'),
    ));

    $wp_customize->add_setting('intranet_next_payment_payment_date', array(
        'default'           => $next_payment_defaults['payment_date'],
        'sanitize_callback' => 'intranet_sanitize_next_payment_date',
    ));
    $wp_customize->add_control('intranet_next_payment_payment_date', array(
        'label'   => __('Data do Pagamento', 'intranet'),
        'section' => 'intranet_next_payment_section',
        'type'    => 'date',
    ));

    $wp_customize->add_setting('intranet_next_payment_payment_title', array(
        'default'           => $next_payment_defaults['payment_title'],
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('intranet_next_payment_payment_title', array(
        'label'   => __('Texto do Bloco / Imagem (Fallback)', 'intranet'),
        'section' => 'intranet_next_payment_section',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('intranet_next_payment_payment_image', array(
        'default'           => $next_payment_defaults['payment_image'],
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'intranet_next_payment_payment_image', array(
        'label'       => __('Imagem PNG Personalizada (opcional)', 'intranet'),
        'description' => __('PNG com fundo transparente para substituir o texto do bloco esquerdo.', 'intranet'),
        'section'     => 'intranet_next_payment_section',
    )));

    $wp_customize->add_setting('intranet_next_payment_payment_image_width', array(
        'default'           => $next_payment_defaults['payment_image_width'],
        'sanitize_callback' => function ($value) use ($next_payment_defaults) {
            return intranet_sanitize_next_payment_number($value, 120, 420, $next_payment_defaults['payment_image_width']);
        },
    ));
    $wp_customize->add_control('intranet_next_payment_payment_image_width', array(
        'label'       => __('Largura Máxima da Imagem (px)', 'intranet'),
        'section'     => 'intranet_next_payment_section',
        'type'        => 'number',
        'input_attrs' => array('min' => 120, 'max' => 420, 'step' => 10),
    ));

    $wp_customize->add_setting('intranet_next_payment_message_text', array(
        'default'           => $next_payment_defaults['message_text'],
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('intranet_next_payment_message_text', array(
        'label'   => __('Texto da Mensagem Informativa', 'intranet'),
        'section' => 'intranet_next_payment_section',
        'type'    => 'textarea',
    ));

    // Cores do Banner de Pagamento
    $wp_customize->add_setting('intranet_next_payment_bg_start', array(
        'default'           => $next_payment_defaults['bg_start'],
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'intranet_next_payment_bg_start', array(
        'label'   => __('Cor Inicial do Banner', 'intranet'),
        'section' => 'intranet_next_payment_section',
    )));

    $wp_customize->add_setting('intranet_next_payment_bg_end', array(
        'default'           => $next_payment_defaults['bg_end'],
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'intranet_next_payment_bg_end', array(
        'label'   => __('Cor Final do Banner', 'intranet'),
        'section' => 'intranet_next_payment_section',
    )));

    $wp_customize->add_setting('intranet_next_payment_accent_color', array(
        'default'           => $next_payment_defaults['accent_color'],
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'intranet_next_payment_accent_color', array(
        'label'   => __('Cor de Destaque (Badge da Semana)', 'intranet'),
        'section' => 'intranet_next_payment_section',
    )));

    // ============================================
    // 5. Seção: Cores e Identidade Visual
    // ============================================
    $wp_customize->add_section('intranet_colors_section', array(
        'title'       => __('Cores e Identidade Visual', 'intranet'),
        'priority'    => 45,
        'description' => __('Personalize a paleta de cores institucional que rege o tema.', 'intranet'),
    ));

    $wp_customize->add_setting('color_primary', array(
        'default'           => '#006494',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'color_primary', array(
        'label'       => __('Azul Principal (--azul-principal)', 'intranet'),
        'description' => __('Cor padrão dos botões, ícones principais e links.', 'intranet'),
        'section'     => 'intranet_colors_section',
    )));

    $wp_customize->add_setting('color_dark', array(
        'default'           => '#003554',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'color_dark', array(
        'label'       => __('Azul Escuro Corporativo (--azul-escuro)', 'intranet'),
        'description' => __('Cor predominante em títulos, hero e cabeçalhos.', 'intranet'),
        'section'     => 'intranet_colors_section',
    )));

    $wp_customize->add_setting('color_accent', array(
        'default'           => '#0582ca',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'color_accent', array(
        'label'       => __('Azul Claro Destaque (--azul-claro)', 'intranet'),
        'description' => __('Utilizado em elementos de foco e estados ativos.', 'intranet'),
        'section'     => 'intranet_colors_section',
    )));

    $wp_customize->add_setting('color_bright', array(
        'default'           => '#00a6fb',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'color_bright', array(
        'label'       => __('Azul Brilhante (--azul-brilhante)', 'intranet'),
        'description' => __('Cor viva para gradientes e badges de destaque.', 'intranet'),
        'section'     => 'intranet_colors_section',
    )));

    // ============================================
    // 6. Seção: Tela de Login
    // ============================================
    $wp_customize->add_section('intranet_login_section', array(
        'title'    => __('Tela de Login', 'intranet'),
        'priority' => 50,
    ));

    $wp_customize->add_setting('login_logo', array(
        'default'           => get_template_directory_uri() . '/assets/images/logo.png',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'login_logo', array(
        'label'   => __('Logo da Tela de Login', 'intranet'),
        'section' => 'intranet_login_section',
    )));

    $wp_customize->add_setting('login_side_image', array(
        'default'           => get_template_directory_uri() . '/assets/images/maria-fumaca.jpg',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'login_side_image', array(
        'label'   => __('Imagem de fundo do login', 'intranet'),
        'section' => 'intranet_login_section',
    )));

    $wp_customize->add_setting('login_bg_blur', array(
        'default'           => 6,
        'sanitize_callback' => 'absint',
    ));
    $wp_customize->add_control('login_bg_blur', array(
        'label'       => __('Desfoque da imagem de fundo (px)', 'intranet'),
        'section'     => 'intranet_login_section',
        'type'        => 'range',
        'input_attrs' => array('min' => 0, 'max' => 30, 'step' => 1),
    ));

    $wp_customize->add_setting('login_bg_opacity', array(
        'default'           => 28,
        'sanitize_callback' => 'absint',
    ));
    $wp_customize->add_control('login_bg_opacity', array(
        'label'       => __('Opacidade da imagem de fundo (%)', 'intranet'),
        'section'     => 'intranet_login_section',
        'type'        => 'range',
        'input_attrs' => array('min' => 0, 'max' => 100, 'step' => 1),
    ));

    $wp_customize->add_setting('login_label_username', array(
        'default'           => __('Digite sua matrícula', 'intranet'),
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('login_label_username', array(
        'label'   => __('Rótulo do Campo Usuário', 'intranet'),
        'section' => 'intranet_login_section',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('login_label_password', array(
        'default'           => __('Senha é a data de nascimento (somente números)', 'intranet'),
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('login_label_password', array(
        'label'   => __('Rótulo do Campo Senha', 'intranet'),
        'section' => 'intranet_login_section',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('login_message_text', array(
        'default'           => __('Você está desconectado agora.', 'intranet'),
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('login_message_text', array(
        'label'   => __('Mensagem Acima do Formulário', 'intranet'),
        'section' => 'intranet_login_section',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('login_button_text', array(
        'default'           => __('Acessar', 'intranet'),
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('login_button_text', array(
        'label'   => __('Texto do Botão de Envio', 'intranet'),
        'section' => 'intranet_login_section',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('login_button_color', array(
        'default'           => '#006494',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'login_button_color', array(
        'label'   => __('Cor do Botão', 'intranet'),
        'section' => 'intranet_login_section',
    )));

    $wp_customize->add_setting('login_form_bg', array(
        'default'           => '#ffffff',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'login_form_bg', array(
        'label'   => __('Cor de Fundo do Formulário', 'intranet'),
        'section' => 'intranet_login_section',
    )));

    $wp_customize->add_setting('login_text_color', array(
        'default'           => '#212529',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'login_text_color', array(
        'label'   => __('Cor do Texto', 'intranet'),
        'section' => 'intranet_login_section',
    )));

    $wp_customize->add_setting('login_page_bg', array(
        'default'           => '#f0f2f5',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'login_page_bg', array(
        'label'   => __('Cor de Fundo da Página', 'intranet'),
        'section' => 'intranet_login_section',
    )));

    $wp_customize->add_setting('login_show_lost_password', array(
        'default'           => false,
        'sanitize_callback' => 'intranet_sanitize_checkbox',
    ));
    $wp_customize->add_control('login_show_lost_password', array(
        'label'   => __('Exibir link "Perdeu a senha?"', 'intranet'),
        'section' => 'intranet_login_section',
        'type'    => 'checkbox',
    ));

    $wp_customize->add_setting('login_lost_password_text', array(
        'default'           => __('Perdeu a senha?', 'intranet'),
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('login_lost_password_text', array(
        'label'   => __('Texto "Perdeu a senha?"', 'intranet'),
        'section' => 'intranet_login_section',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('login_show_back_home', array(
        'default'           => false,
        'sanitize_callback' => 'intranet_sanitize_checkbox',
    ));
    $wp_customize->add_control('login_show_back_home', array(
        'label'   => __('Exibir link "Voltar para a Intranet"', 'intranet'),
        'section' => 'intranet_login_section',
        'type'    => 'checkbox',
    ));

    $wp_customize->add_setting('login_back_text', array(
        'default'           => __('Ir para Intranet', 'intranet'),
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('login_back_text', array(
        'label'       => __('Texto do link "Voltar"', 'intranet'),
        'section'     => 'intranet_login_section',
        'type'        => 'text',
    ));

    $wp_customize->add_setting('login_remember_checked', array(
        'default'           => true,
        'sanitize_callback' => 'intranet_sanitize_checkbox',
    ));
    $wp_customize->add_control('login_remember_checked', array(
        'label'   => __('Marcar "Lembrar-me" por padrão', 'intranet'),
        'section' => 'intranet_login_section',
        'type'    => 'checkbox',
    ));

    $wp_customize->add_setting('login_logo_width', array(
        'default'           => '260',
        'sanitize_callback' => 'absint',
    ));
    $wp_customize->add_control('login_logo_width', array(
        'label'       => __('Largura do Logo (px)', 'intranet'),
        'description' => __('Largura em pixels. Altura ajustada automaticamente.', 'intranet'),
        'section'     => 'intranet_login_section',
        'type'        => 'number',
        'input_attrs' => array('min' => 60, 'max' => 500, 'step' => 10),
    ));

    // ============================================
    // 7. Seção: Rodapé Institucional
    // ============================================
    $wp_customize->add_section('intranet_footer_section', array(
        'title'       => __('Rodapé Institucional', 'intranet'),
        'priority'    => 55,
        'description' => __('Configurações de links e textos do rodapé.', 'intranet'),
    ));

    $wp_customize->add_setting('footer_official_url', array(
        'default'           => 'https://www.trescoracoes.mg.gov.br/',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('footer_official_url', array(
        'label'   => __('Link do Portal Oficial', 'intranet'),
        'section' => 'intranet_footer_section',
        'type'    => 'url',
    ));

    $wp_customize->add_setting('footer_notice_text', array(
        'default'           => __('Ambiente interno de acesso restrito.', 'intranet'),
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('footer_notice_text', array(
        'label'   => __('Texto do Aviso Restrito', 'intranet'),
        'section' => 'intranet_footer_section',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('footer_copyright_text', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('footer_copyright_text', array(
        'label'       => __('Texto de Copyright Customizado (opcional)', 'intranet'),
        'description' => __('Deixe vazio para usar o padrão automático com ano e nome do site.', 'intranet'),
        'section'     => 'intranet_footer_section',
        'type'        => 'text',
    ));
}
add_action('customize_register', 'intranet_customize_register');

/**
 * Injetar CSS dinâmico das cores globais e do Hero no head
 */
function intranet_hero_dynamic_css() {
    $gradient_start = get_theme_mod('hero_gradient_start', '#006494');
    $gradient_end   = get_theme_mod('hero_gradient_end', '#003554');
    $btn_bg         = get_theme_mod('hero_btn_bg_color', '#ffffff');
    $btn_text       = get_theme_mod('hero_btn_text_color', '#006494');
    $btn_hover_bg   = get_theme_mod('hero_btn_hover_bg_color', '#ffffff');
    $btn_hover_text = get_theme_mod('hero_btn_hover_text_color', '#003554');

    $color_primary  = get_theme_mod('color_primary', '#006494');
    $color_dark     = get_theme_mod('color_dark', '#003554');
    $color_accent   = get_theme_mod('color_accent', '#0582ca');
    $color_bright   = get_theme_mod('color_bright', '#00a6fb');

    echo '<style id="intranet-customizer-dynamic">
        :root {
            --azul-principal: ' . esc_attr($color_primary) . ';
            --azul-escuro: ' . esc_attr($color_dark) . ';
            --azul-claro: ' . esc_attr($color_accent) . ';
            --azul-brilhante: ' . esc_attr($color_bright) . ';
        }
        .hero-moderno {
            background: linear-gradient(135deg, ' . esc_attr($gradient_start) . ', ' . esc_attr($gradient_end) . ') !important;
        }
        body:not(.alto-contraste) .hero-moderno .btn-primario {
            background-color: ' . esc_attr($btn_bg) . ' !important;
            color: ' . esc_attr($btn_text) . ' !important;
        }
        body:not(.alto-contraste) .hero-moderno .btn-primario i {
            color: ' . esc_attr($btn_text) . ' !important;
        }
        body:not(.alto-contraste) .hero-moderno .btn-primario:hover {
            background-color: ' . esc_attr($btn_hover_bg) . ' !important;
            color: ' . esc_attr($btn_hover_text) . ' !important;
        }
        body:not(.alto-contraste) .hero-moderno .btn-primario:hover i {
            color: ' . esc_attr($btn_hover_text) . ' !important;
        }
    </style>';
}
add_action('wp_head', 'intranet_hero_dynamic_css');
