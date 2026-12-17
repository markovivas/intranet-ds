<?php
/**
 * Funções auxiliares (Breadcrumbs, tempo de leitura, manipuladores de cores).
 *
 * @package Intranet3C
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Exibe trilha de navegação (Breadcrumbs)
 */
function intranet_breadcrumbs() {
    if (is_front_page()) {
        return;
    }

    $home_title = __('Início', 'intranet');

    echo '<nav class="breadcrumbs ds-breadcrumb" aria-label="' . esc_attr__('Navegação estrutural', 'intranet') . '">';
    echo '<span class="ds-breadcrumb__item">';
    echo '<a href="' . esc_url(home_url('/')) . '" class="breadcrumb-home ds-breadcrumb__link"><i class="fas fa-home" aria-hidden="true"></i> ' . esc_html($home_title) . '</a>';
    echo '</span>';

    if (is_single()) {
        $categories = get_the_category();
        if (!empty($categories)) {
            $cat = $categories[0];
            echo '<span class="ds-breadcrumb__item">';
            echo '<a href="' . esc_url(get_category_link($cat->term_id)) . '" class="ds-breadcrumb__link">' . esc_html($cat->name) . '</a>';
            echo '</span>';
        }
        echo '<span class="ds-breadcrumb__item">';
        echo '<span class="breadcrumb-current ds-breadcrumb__current" aria-current="page">' . esc_html(wp_trim_words(get_the_title(), 8)) . '</span>';
        echo '</span>';
    } elseif (is_category()) {
        echo '<span class="ds-breadcrumb__item">';
        echo '<span class="breadcrumb-current ds-breadcrumb__current" aria-current="page">' . esc_html(single_cat_title('', false)) . '</span>';
        echo '</span>';
    } elseif (is_page()) {
        global $post;
        if ($post->post_parent) {
            $ancestors = array_reverse(get_post_ancestors($post->ID));
            foreach ($ancestors as $ancestor) {
                echo '<span class="ds-breadcrumb__item">';
                echo '<a href="' . esc_url(get_permalink($ancestor)) . '" class="ds-breadcrumb__link">' . esc_html(get_the_title($ancestor)) . '</a>';
                echo '</span>';
            }
        }
        echo '<span class="ds-breadcrumb__item">';
        echo '<span class="breadcrumb-current ds-breadcrumb__current" aria-current="page">' . esc_html(get_the_title()) . '</span>';
        echo '</span>';
    } elseif (is_search()) {
        echo '<span class="ds-breadcrumb__item">';
        echo '<span class="breadcrumb-current ds-breadcrumb__current" aria-current="page">' . sprintf(__('Busca: "%s"', 'intranet'), esc_html(get_search_query())) . '</span>';
        echo '</span>';
    } elseif (is_404()) {
        echo '<span class="ds-breadcrumb__item">';
        echo '<span class="breadcrumb-current ds-breadcrumb__current" aria-current="page">' . __('Página Não Encontrada', 'intranet') . '</span>';
        echo '</span>';
    }

    echo '</nav>';
}

/**
 * Tempo estimado de leitura do post
 */
if (!function_exists('estimated_reading_time')) {
    function estimated_reading_time($post_id = null) {
        if (!$post_id) {
            $post_id = get_the_ID();
        }
        $content = get_post_field('post_content', $post_id);
        $word_count = str_word_count(strip_tags($content));
        $reading_time = ceil($word_count / 200);
        return ($reading_time <= 1) ? 1 : $reading_time;
    }
}

/**
 * Função auxiliar para escurecer uma cor hex
 */
if (!function_exists('darken_hex')) {
    function darken_hex($hex, $percent) {
        $hex = ltrim($hex, '#');
        if (strlen($hex) === 3) {
            $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
        }
        $r = max(0, round(hexdec(substr($hex, 0, 2)) * (1 - $percent / 100)));
        $g = max(0, round(hexdec(substr($hex, 2, 2)) * (1 - $percent / 100)));
        $b = max(0, round(hexdec(substr($hex, 4, 2)) * (1 - $percent / 100)));
        return sprintf('#%02x%02x%02x', $r, $g, $b);
    }
}

/**
 * Saudação inteligente e personalizada para o servidor
 */
function intranet_get_user_greeting() {
    $timezone = function_exists('wp_timezone') ? wp_timezone() : new DateTimeZone('America/Sao_Paulo');
    $now = new DateTime('now', $timezone);
    $hour = (int) $now->format('G');

    if ($hour >= 5 && $hour < 12) {
        $greeting = __('Bom dia', 'intranet');
    } elseif ($hour >= 12 && $hour < 18) {
        $greeting = __('Boa tarde', 'intranet');
    } else {
        $greeting = __('Boa noite', 'intranet');
    }

    if (is_user_logged_in()) {
        $user = wp_get_current_user();
        $name = !empty($user->first_name) ? $user->first_name : $user->display_name;
        return sprintf(__('%s, %s!', 'intranet'), $greeting, esc_html($name));
    }

    return sprintf(__('%s!', 'intranet'), $greeting);
}

/**
 * Retorna a data atual formatada por extenso em português
 */
function intranet_get_current_formatted_date() {
    $timezone = function_exists('wp_timezone') ? wp_timezone() : new DateTimeZone('America/Sao_Paulo');
    $now = new DateTime('now', $timezone);

    $dias = array(
        'Sunday'    => 'Domingo',
        'Monday'    => 'Segunda-feira',
        'Tuesday'   => 'Terça-feira',
        'Wednesday' => 'Quarta-feira',
        'Thursday'  => 'Quinta-feira',
        'Friday'    => 'Sexta-feira',
        'Saturday'  => 'Sábado',
    );
    $meses = array(
        1 => 'janeiro', 2 => 'fevereiro', 3 => 'março', 4 => 'abril',
        5 => 'maio', 6 => 'junho', 7 => 'julho', 8 => 'agosto',
        9 => 'setembro', 10 => 'outubro', 11 => 'novembro', 12 => 'dezembro'
    );

    $dia_semana = $dias[$now->format('l')] ?? $now->format('l');
    $dia = $now->format('d');
    $mes = $meses[(int)$now->format('n')] ?? $now->format('F');
    $ano = $now->format('Y');

    return sprintf('%s, %s de %s de %s', $dia_semana, $dia, $mes, $ano);
}
