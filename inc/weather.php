<?php
/**
 * Integração com Open-Meteo API e Shortcode de Previsão do Tempo para Três Corações.
 *
 * @package Intranet3C
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Mapeia os códigos WMO para ícones do Font Awesome
 */
function intranet_get_open_meteo_icon_class($wmo_code, $is_day = 1) {
    $icon_map = array(
        0  => array('day' => 'fas fa-sun', 'night' => 'fas fa-moon'),
        1  => array('day' => 'fas fa-cloud-sun', 'night' => 'fas fa-cloud-moon'),
        2  => array('day' => 'fas fa-cloud', 'night' => 'fas fa-cloud'),
        3  => array('day' => 'fas fa-cloud', 'night' => 'fas fa-cloud'),
        45 => array('day' => 'fas fa-smog', 'night' => 'fas fa-smog'),
        48 => array('day' => 'fas fa-smog', 'night' => 'fas fa-smog'),
        51 => array('day' => 'fas fa-cloud-rain', 'night' => 'fas fa-cloud-rain'),
        53 => array('day' => 'fas fa-cloud-rain', 'night' => 'fas fa-cloud-rain'),
        55 => array('day' => 'fas fa-cloud-rain', 'night' => 'fas fa-cloud-rain'),
        61 => array('day' => 'fas fa-cloud-showers-heavy', 'night' => 'fas fa-cloud-showers-heavy'),
        63 => array('day' => 'fas fa-cloud-showers-heavy', 'night' => 'fas fa-cloud-showers-heavy'),
        65 => array('day' => 'fas fa-cloud-showers-heavy', 'night' => 'fas fa-cloud-showers-heavy'),
        71 => array('day' => 'fas fa-snowflake', 'night' => 'fas fa-snowflake'),
        73 => array('day' => 'fas fa-snowflake', 'night' => 'fas fa-snowflake'),
        75 => array('day' => 'fas fa-snowflake', 'night' => 'fas fa-snowflake'),
        80 => array('day' => 'fas fa-cloud-showers-heavy', 'night' => 'fas fa-cloud-showers-heavy'),
        81 => array('day' => 'fas fa-cloud-showers-heavy', 'night' => 'fas fa-cloud-showers-heavy'),
        82 => array('day' => 'fas fa-cloud-showers-heavy', 'night' => 'fas fa-cloud-showers-heavy'),
        95 => array('day' => 'fas fa-bolt', 'night' => 'fas fa-bolt'),
        96 => array('day' => 'fas fa-bolt', 'night' => 'fas fa-bolt'),
        99 => array('day' => 'fas fa-bolt', 'night' => 'fas fa-bolt'),
    );

    if (isset($icon_map[$wmo_code])) {
        return $is_day ? $icon_map[$wmo_code]['day'] : $icon_map[$wmo_code]['night'];
    }
    return 'fas fa-cloud-sun';
}

/**
 * Shortcode [temperatura] para exibição da previsão do tempo em Três Corações, MG
 */
function intranet_previsao_tempo_shortcode() {
    $latitude  = '-21.79';
    $longitude = '-45.25';
    $timezone  = 'America/Sao_Paulo';

    // Permite que administradores forcem a atualização do cache via ?refresh_weather=1
    if (isset($_GET['refresh_weather']) && current_user_can('manage_options')) {
        delete_transient('intranet_weather_data');
    }

    // Tenta obter do cache (Transients API por 30 minutos)
    $weather_data = get_transient('intranet_weather_data');

    if (false === $weather_data) {
        $api_url = "https://api.open-meteo.com/v1/forecast?latitude={$latitude}&longitude={$longitude}&current_weather=true&daily=weathercode,temperature_2m_max,temperature_2m_min&timezone={$timezone}&forecast_days=5";

        $response = wp_remote_get($api_url, array(
            'timeout'   => 8,
            'sslverify' => false,
        ));

        if (is_wp_error($response) || wp_remote_retrieve_response_code($response) !== 200) {
            ob_start();
            ?>
            <section class="previsao-tempo-moderna ds-card" aria-labelledby="weather-title">
                <div class="tempo-header">
            <div class="tempo-header__main">
                <p class="tempo-header__eyebrow">
                    <i class="fas fa-cloud-sun" aria-hidden="true"></i>
                    <span><?php esc_html_e('Previsão do tempo', 'intranet'); ?></span>
                </p>
                <h3 id="weather-title" class="tempo-header__title"><?php esc_html_e('Tempo em Três Corações', 'intranet'); ?></h3>
                <p class="tempo-header__subtitle"><?php esc_html_e('Previsão meteorológica para o nosso município.', 'intranet'); ?></p>
            </div>
            <span class="tempo-localizacao-badge">
                <i class="fas fa-map-marker-alt" aria-hidden="true"></i> <?php esc_html_e('Três Corações, MG', 'intranet'); ?>
            </span>
        </div>
        <div class="tempo-container tempo-aviso ds-alert ds-alert--warning" role="status">
                    <i class="fas fa-cloud-sun ds-alert__icon" aria-hidden="true"></i>
                    <div class="tempo-aviso-conteudo ds-alert__content">
                            <h4 class="ds-alert__title"><?php esc_html_e('Previsão temporariamente indisponível', 'intranet'); ?></h4>
                            <p><?php esc_html_e('Não foi possível carregar os dados meteorológicos no momento. Tente novamente em instantes.', 'intranet'); ?></p>
                        </div>
                    </div>
                </div>
            </section>
            <?php
            return ob_get_clean();
        }

        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body);

        if (!isset($data->current_weather)) {
            ob_start();
            ?>
            <section class="previsao-tempo-moderna ds-card" aria-labelledby="weather-title">
                <div class="tempo-header">
            <div class="tempo-header__main">
                <p class="tempo-header__eyebrow">
                    <i class="fas fa-cloud-sun" aria-hidden="true"></i>
                    <span><?php esc_html_e('Previsão do tempo', 'intranet'); ?></span>
                </p>
                <h3 id="weather-title" class="tempo-header__title"><?php esc_html_e('Tempo em Três Corações', 'intranet'); ?></h3>
                <p class="tempo-header__subtitle"><?php esc_html_e('Previsão meteorológica para o nosso município.', 'intranet'); ?></p>
            </div>
            <span class="tempo-localizacao-badge">
                <i class="fas fa-map-marker-alt" aria-hidden="true"></i> <?php esc_html_e('Três Corações, MG', 'intranet'); ?>
            </span>
        </div>
        <div class="tempo-container tempo-aviso ds-alert ds-alert--warning" role="status">
                    <i class="fas fa-cloud-sun ds-alert__icon" aria-hidden="true"></i>
                    <div class="tempo-aviso-conteudo ds-alert__content">
                            <h4 class="ds-alert__title"><?php esc_html_e('Previsão temporariamente indisponível', 'intranet'); ?></h4>
                            <p><?php esc_html_e('Não foi possível carregar os dados meteorológicos no momento.', 'intranet'); ?></p>
                        </div>
                    </div>
                </div>
            </section>
            <?php
            return ob_get_clean();
        }

        $weather_data = $data;
        set_transient('intranet_weather_data', $weather_data, 1800);
    }

    $current = $weather_data->current_weather ?? null;
    $daily   = $weather_data->daily ?? null;

    if (!$current || !$daily) {
        return '<!-- Dados do tempo inválidos recebidos da API. -->';
    }

    $temp_atual = round($current->temperature);
    $temp_max   = round($daily->temperature_2m_max[0]);
    $temp_min   = round($daily->temperature_2m_min[0]);
    $icon_class_atual = intranet_get_open_meteo_icon_class($current->weathercode, $current->is_day);

    $wmo_descriptions = array(
        0  => 'Céu limpo', 1 => 'Quase limpo', 2 => 'Parcialmente nublado', 3 => 'Nublado',
        45 => 'Nevoeiro', 48 => 'Nevoeiro',
        51 => 'Garoa leve', 53 => 'Garoa', 55 => 'Garoa forte',
        61 => 'Chuva fraca', 63 => 'Chuva', 65 => 'Chuva forte',
        80 => 'Pancadas de chuva', 81 => 'Pancadas de chuva', 82 => 'Pancadas de chuva',
        71 => 'Neve', 73 => 'Neve', 75 => 'Neve',
        95 => 'Trovoada', 96 => 'Trovoada', 99 => 'Trovoada'
    );
    $condicao = $wmo_descriptions[$current->weathercode] ?? 'Tempo instável';
    $dias_semana = array('Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb');

    ob_start();
    ?>
    <section class="previsao-tempo-moderna ds-card" aria-labelledby="weather-title">
        <div class="tempo-header">
            <div class="tempo-header__main">
                <p class="tempo-header__eyebrow">
                    <i class="fas fa-cloud-sun" aria-hidden="true"></i>
                    <span><?php esc_html_e('Previsão do tempo', 'intranet'); ?></span>
                </p>
                <h3 id="weather-title" class="tempo-header__title"><?php esc_html_e('Tempo em Três Corações', 'intranet'); ?></h3>
                <p class="tempo-header__subtitle"><?php esc_html_e('Previsão meteorológica e condições do tempo para hoje e os próximos dias.', 'intranet'); ?></p>
            </div>
            <span class="tempo-localizacao-badge">
                <i class="fas fa-map-marker-alt" aria-hidden="true"></i> <?php esc_html_e('Três Corações, MG', 'intranet'); ?>
            </span>
        </div>
        <div class="tempo-container ds-card__body">
            <div class="tempo-atual">
                <div class="tempo-icon-wrapper">
                    <i class="<?php echo esc_attr($icon_class_atual); ?> tempo-icon-grande"></i>
                </div>
                <div class="tempo-atual-info">
                    <div class="temperatura-grande"><?php echo esc_html($temp_atual); ?><span>°C</span></div>
                    <div class="tempo-atual-detalhes">
                        <div class="condicao-texto"><?php echo esc_html($condicao); ?></div>
                        <div class="min-max">
                            <span class="badge-temp badge-max" title="<?php esc_attr_e('Máxima', 'intranet'); ?>">
                                <i class="fas fa-arrow-up"></i> <?php echo esc_html($temp_max); ?>°
                            </span>
                            <span class="badge-temp badge-min" title="<?php esc_attr_e('Mínima', 'intranet'); ?>">
                                <i class="fas fa-arrow-down"></i> <?php echo esc_html($temp_min); ?>°
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tempo-divider"></div>

            <div class="tempo-forecast">
                <?php for ($i = 1; $i < 5; $i++) : ?>
                    <?php if (isset($daily->time[$i])): 
                        $dia_code = date('w', strtotime($daily->time[$i]));
                        $f_icon = intranet_get_open_meteo_icon_class($daily->weathercode[$i]);
                        $f_max = round($daily->temperature_2m_max[$i]);
                        $f_min = round($daily->temperature_2m_min[$i]);
                    ?>
                        <div class="forecast-dia">
                            <span class="dia-semana"><?php echo esc_html($dias_semana[$dia_code]); ?></span>
                            <div class="forecast-icon">
                                <i class="<?php echo esc_attr($f_icon); ?>"></i>
                            </div>
                            <div class="temp-forecast">
                                <span class="temp-max"><?php echo esc_html($f_max); ?>°</span>
                                <span class="temp-sep">/</span>
                                <span class="temp-min"><?php echo esc_html($f_min); ?>°</span>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endfor; ?>
            </div>
        </div>
    </section>
    <?php
    return ob_get_clean();
}
add_shortcode('temperatura', 'intranet_previsao_tempo_shortcode');
