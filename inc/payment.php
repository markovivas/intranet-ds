<?php
/**
 * Configurações, sanitização e renderização do banner [proximo_pagamento].
 *
 * @package Intranet3C
 */

if (!defined('ABSPATH')) {
    exit;
}

function intranet_next_payment_defaults() {
    return array(
        'payment_date'        => '2026-08-06',
        'payment_title'       => 'PRÓXIMO PAGAMENTO',
        'payment_info_text'   => 'Pagamento / adiantamento dos servidores municipais',
        'payment_icon'        => 'dashicons-calendar-alt',
        'payment_image'       => '',
        'payment_image_width' => 260,
        'message_title'       => '',
        'message_text'        => 'Fique atento à Intranet para saber dos próximos pagamentos e adiantamentos.',
        'message_icon'        => 'dashicons-money-alt',
        'bg_start'            => '#0b5fa5',
        'bg_end'              => '#0a2f6b',
        'accent_color'        => '#ffcb3d',
        'text_color'          => '#ffffff',
        'secondary_color'     => '#a9d6ff',
        'message_color'       => '#ffffff',
        'border_radius'       => 24,
        'shadow_blur'         => 32,
        'min_height'          => 220,
    );
}

function intranet_next_payment_theme_mod_keys() {
    return array(
        'payment_date',
        'payment_title',
        'payment_info_text',
        'payment_icon',
        'payment_image',
        'payment_image_width',
        'message_title',
        'message_text',
        'message_icon',
        'bg_start',
        'bg_end',
        'accent_color',
        'text_color',
        'secondary_color',
        'message_color',
        'border_radius',
        'shadow_blur',
        'min_height',
    );
}

function intranet_get_next_payment_settings() {
    $defaults = intranet_next_payment_defaults();
    $legacy_settings = get_option('intranet_next_payment_settings', array());
    $settings = array();

    foreach (intranet_next_payment_theme_mod_keys() as $key) {
        $fallback = $legacy_settings[$key] ?? $defaults[$key];
        $settings[$key] = get_theme_mod('intranet_next_payment_' . $key, $fallback);
    }

    return wp_parse_args($settings, $defaults);
}

function intranet_sanitize_next_payment_settings($input) {
    $defaults = intranet_next_payment_defaults();
    $output = array();

    $output['payment_date'] = sanitize_text_field($input['payment_date'] ?? $defaults['payment_date']);
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $output['payment_date'])) {
        $output['payment_date'] = $defaults['payment_date'];
    }

    $output['payment_title'] = sanitize_text_field($input['payment_title'] ?? $defaults['payment_title']);
    $output['payment_info_text'] = sanitize_text_field($input['payment_info_text'] ?? $defaults['payment_info_text']);
    $output['payment_icon'] = sanitize_html_class($input['payment_icon'] ?? $defaults['payment_icon']);
    $output['payment_image'] = esc_url_raw($input['payment_image'] ?? $defaults['payment_image']);
    $output['payment_image_width'] = max(120, min(420, absint($input['payment_image_width'] ?? $defaults['payment_image_width'])));
    $output['message_title'] = sanitize_text_field($input['message_title'] ?? $defaults['message_title']);
    $output['message_text'] = sanitize_textarea_field($input['message_text'] ?? $defaults['message_text']);
    $output['message_icon'] = sanitize_html_class($input['message_icon'] ?? $defaults['message_icon']);

    foreach (array('bg_start', 'bg_end', 'accent_color', 'text_color', 'secondary_color', 'message_color') as $color_key) {
        $output[$color_key] = sanitize_hex_color($input[$color_key] ?? $defaults[$color_key]) ?: $defaults[$color_key];
    }

    $output['border_radius'] = max(8, min(48, absint($input['border_radius'] ?? $defaults['border_radius'])));
    $output['shadow_blur'] = max(0, min(80, absint($input['shadow_blur'] ?? $defaults['shadow_blur'])));
    $output['min_height'] = max(160, min(420, absint($input['min_height'] ?? $defaults['min_height'])));

    return $output;
}

function intranet_register_next_payment_setting() {
    register_setting(
        'intranet_next_payment_group',
        'intranet_next_payment_settings',
        'intranet_sanitize_next_payment_settings'
    );
}
add_action('admin_init', 'intranet_register_next_payment_setting');

function intranet_sanitize_next_payment_date($value) {
    $value = sanitize_text_field($value);
    return preg_match('/^\d{4}-\d{2}-\d{2}$/', $value) ? $value : intranet_next_payment_defaults()['payment_date'];
}

function intranet_sanitize_next_payment_number($value, $min, $max, $default) {
    $value = absint($value);
    if ($value < $min || $value > $max) {
        return $default;
    }
    return $value;
}

function intranet_next_payment_display_date($date_string) {
    $timezone = function_exists('wp_timezone') ? wp_timezone() : new DateTimeZone('America/Sao_Paulo');

    try {
        $date = new DateTimeImmutable($date_string, $timezone);
    } catch (Exception $e) {
        $date = new DateTimeImmutable('2026-08-06', $timezone);
    }

    $months = array(
        1 => 'JANEIRO',
        2 => 'FEVEREIRO',
        3 => 'MARÇO',
        4 => 'ABRIL',
        5 => 'MAIO',
        6 => 'JUNHO',
        7 => 'JULHO',
        8 => 'AGOSTO',
        9 => 'SETEMBRO',
        10 => 'OUTUBRO',
        11 => 'NOVEMBRO',
        12 => 'DEZEMBRO',
    );
    $weekdays = array(
        'Sunday'    => 'DOMINGO',
        'Monday'    => 'SEGUNDA-FEIRA',
        'Tuesday'   => 'TERÇA-FEIRA',
        'Wednesday' => 'QUARTA-FEIRA',
        'Thursday'  => 'QUINTA-FEIRA',
        'Friday'    => 'SEXTA-FEIRA',
        'Saturday'  => 'SÁBADO',
    );

    $month_index = (int) $date->format('n');
    $weekday_key = $date->format('l');

    return array(
        'day'     => $date->format('d'),
        'month'   => $months[$month_index] ?? strtoupper($date->format('F')),
        'weekday' => $weekdays[$weekday_key] ?? strtoupper($weekday_key),
    );
}

function intranet_render_next_payment_banner() {
    $settings = intranet_get_next_payment_settings();
    $date     = intranet_next_payment_display_date($settings['payment_date']);

    $title       = !empty($settings['payment_title']) ? $settings['payment_title'] : __('Próximo Pagamento', 'intranet');
    $description = !empty($settings['payment_info_text']) ? $settings['payment_info_text'] : __('Consulte as datas programadas para pagamentos e adiantamentos da folha.', 'intranet');
    $message     = !empty($settings['message_text']) ? $settings['message_text'] : __('Fique atento à Intranet para saber dos próximos pagamentos e adiantamentos.', 'intranet');
    $date_label  = trim($date['day'] . ' de ' . $date['month'] . ', ' . $date['weekday']);

    ob_start();
    ?>
    <section class="pay-schedule" aria-labelledby="payment-title">
        <div class="pay-schedule__surface">
            <div class="pay-schedule__content">
                <p class="pay-schedule__eyebrow">
                    <span class="pay-schedule__eyebrow-dot" aria-hidden="true"></span>
                    <span><?php esc_html_e('Folha de pagamento', 'intranet'); ?></span>
                </p>

                <h3 id="payment-title" class="pay-schedule__title"><?php echo esc_html($title); ?></h3>

                <p class="pay-schedule__description"><?php echo esc_html($description); ?></p>

                <div class="pay-schedule__note" role="note">
                    <span class="pay-schedule__note-icon" aria-hidden="true">
                        <i class="fas fa-circle-info"></i>
                    </span>
                    <p><?php echo esc_html($message); ?></p>
                </div>
            </div>

            <div class="pay-schedule__date" aria-label="<?php echo esc_attr(sprintf(__('Próximo pagamento: %s', 'intranet'), $date_label)); ?>">
                <p class="pay-schedule__date-label">
                    <i class="far fa-calendar" aria-hidden="true"></i>
                    <span><?php esc_html_e('Data programada', 'intranet'); ?></span>
                </p>

                <div class="pay-schedule__display">
                    <span class="pay-schedule__day"><?php echo esc_html($date['day']); ?></span>
                    <div class="pay-schedule__meta">
                        <span class="pay-schedule__month"><?php echo esc_html($date['month']); ?></span>
                        <span class="pay-schedule__weekday"><?php echo esc_html($date['weekday']); ?></span>
                    </div>
                </div>

                <div class="pay-schedule__footer">
                    <span class="pay-schedule__tag">
                        <i class="fas fa-wallet" aria-hidden="true"></i>
                        <span><?php esc_html_e('Pagamento / adiantamento', 'intranet'); ?></span>
                    </span>
                </div>
            </div>
        </div>
    </section>
    <?php
    return ob_get_clean();
}

function intranet_next_payment_shortcode() {
    return intranet_render_next_payment_banner();
}
add_shortcode('proximo_pagamento', 'intranet_next_payment_shortcode');
