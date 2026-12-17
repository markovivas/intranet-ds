<?php
/**
 * Custom Post Type e Meta Boxes: Métricas Importantes.
 *
 * @package Intranet3C
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Registra o Custom Post Type 'metrica'
 */
function intranet_cpt_metricas() {
    $labels = array(
        'name'               => _x('Métricas', 'post type general name', 'intranet'),
        'singular_name'      => _x('Métrica', 'post type singular name', 'intranet'),
        'menu_name'          => _x('Métricas', 'admin menu', 'intranet'),
        'name_admin_bar'     => _x('Métrica', 'add new on admin bar', 'intranet'),
        'add_new'            => _x('Adicionar Nova', 'metrica', 'intranet'),
        'add_new_item'       => __('Adicionar Nova Métrica', 'intranet'),
        'new_item'           => __('Nova Métrica', 'intranet'),
        'edit_item'          => __('Editar Métrica', 'intranet'),
        'view_item'          => __('Ver Métrica', 'intranet'),
        'all_items'          => __('Todas as Métricas', 'intranet'),
        'search_items'       => __('Buscar Métricas', 'intranet'),
        'parent_item_colon'  => __('Métrica Pai:', 'intranet'),
        'not_found'          => __('Nenhuma métrica encontrada.', 'intranet'),
        'not_found_in_trash' => __('Nenhuma métrica encontrada na lixeira.', 'intranet')
    );

    $args = array(
        'labels'             => $labels,
        'public'             => false,
        'publicly_queryable' => false,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array('slug' => 'metrica'),
        'capability_type'    => 'post',
        'has_archive'        => false,
        'hierarchical'       => false,
        'menu_position'      => 20,
        'menu_icon'          => 'dashicons-chart-line',
        'supports'           => array('title'),
    );

    register_post_type('metrica', $args);
}
add_action('init', 'intranet_cpt_metricas');

/**
 * Meta Boxes para Métricas
 */
function intranet_metricas_meta_boxes() {
    add_meta_box(
        'intranet_metrica_details',
        __('Detalhes da Métrica', 'intranet'),
        'intranet_metrica_details_callback',
        'metrica',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'intranet_metricas_meta_boxes');

/**
 * Renderização dos campos da Meta Box
 */
function intranet_metrica_details_callback($post) {
    wp_nonce_field('intranet_save_metrica_details', 'intranet_metrica_nonce');
    $valor   = get_post_meta($post->ID, '_metrica_valor', true);
    $periodo = get_post_meta($post->ID, '_metrica_periodo', true);
    $icone   = get_post_meta($post->ID, '_metrica_icone', true);
    ?>
    <p>
        <label for="metrica_valor"><strong><?php _e('Valor (Ex: 22 toneladas, 487, 5):', 'intranet'); ?></strong></label><br>
        <input type="text" id="metrica_valor" name="metrica_valor" value="<?php echo esc_attr($valor); ?>" style="width:100%; max-width:400px; padding:6px 10px; margin-top:4px;">
    </p>
    <p>
        <label for="metrica_periodo"><strong><?php _e('Período/Descrição (Ex: em julho, neste mês):', 'intranet'); ?></strong></label><br>
        <input type="text" id="metrica_periodo" name="metrica_periodo" value="<?php echo esc_attr($periodo); ?>" style="width:100%; max-width:400px; padding:6px 10px; margin-top:4px;">
    </p>
    <p>
        <label for="metrica_icone"><strong><?php _e('Ícone (Classe do Font Awesome, Ex: fas fa-users):', 'intranet'); ?></strong></label><br>
        <input type="text" id="metrica_icone" name="metrica_icone" value="<?php echo esc_attr($icone); ?>" style="width:100%; max-width:400px; padding:6px 10px; margin-top:4px;">
    </p>
    <?php
}

/**
 * Salvar dados da Meta Box
 */
function intranet_save_metrica_details($post_id) {
    if (!isset($_POST['intranet_metrica_nonce']) || !wp_verify_nonce($_POST['intranet_metrica_nonce'], 'intranet_save_metrica_details')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    update_post_meta($post_id, '_metrica_valor', sanitize_text_field($_POST['metrica_valor'] ?? ''));
    update_post_meta($post_id, '_metrica_periodo', sanitize_text_field($_POST['metrica_periodo'] ?? ''));
    update_post_meta($post_id, '_metrica_icone', sanitize_text_field($_POST['metrica_icone'] ?? 'fas fa-chart-bar'));
}
add_action('save_post_metrica', 'intranet_save_metrica_details');
