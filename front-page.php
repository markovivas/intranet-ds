<?php
/**
 * Página inicial — painel do servidor.
 *
 * @package Intranet3C
 */

get_header();

$hero_title = get_theme_mod('hero_title', 'Bem-vindo à Intranet');
$hero_description = get_theme_mod(
    'hero_description',
    'Um espaço pensado para você, servidor público de Três Corações, com acesso rápido a informações, documentos e serviços essenciais.'
);

$hero_btn1_text = get_theme_mod('hero_btn_text', __('Acessar serviços', 'intranet'));
$hero_btn1_url  = get_theme_mod('hero_btn_url', '#servicos');
$hero_btn1_icon = get_theme_mod('hero_btn_icon', 'fas fa-th-large');

$hero_btn2_text = get_theme_mod('hero_btn_sec_text', __('Abrir chamado', 'intranet'));
$hero_btn2_url  = get_theme_mod('hero_btn_sec_url', intranet_service_url('helpdesk'));
$hero_btn2_icon = get_theme_mod('hero_btn_sec_icon', 'fas fa-headset');

$show_hero        = get_theme_mod('home_show_hero', true);
$show_atalhos     = get_theme_mod('home_show_atalhos', true);
$show_servicos    = get_theme_mod('home_show_servicos', true);
$show_payment     = get_theme_mod('home_show_payment', true);
$show_news        = get_theme_mod('home_show_news', true);
$show_metrics     = get_theme_mod('home_show_metrics', true);
$show_notices     = get_theme_mod('home_show_notices', true);
$show_recarga     = get_theme_mod('home_show_recarga', true);
$show_weather     = get_theme_mod('home_show_weather', true);
$show_birthdays   = get_theme_mod('home_show_birthdays', true);
?>

<main id="main-content" class="intranet-home">
    <div class="ds-container container home-container">

        <?php if ($show_hero) : ?>
        <section class="ds-hero" aria-labelledby="ds-hero-title">
            <div class="ds-hero__inner">
                <div class="ds-hero__main">
                    <p class="ds-hero__eyebrow">
                        <span class="ds-hero__eyebrow-line" aria-hidden="true"></span>
                        <span><?php esc_html_e('Intranet Institucional', 'intranet'); ?></span>
                    </p>

                    <h1 id="ds-hero-title" class="ds-hero__title">
                        <?php
                        if (is_user_logged_in()) {
                            $current_user = wp_get_current_user();
                            $first_name = !empty($current_user->first_name) ? $current_user->first_name : $current_user->display_name;
                            $first_name = trim((string) $first_name);
                            if ($first_name !== '') {
                                $first_name = mb_strtoupper(mb_substr($first_name, 0, 1, 'UTF-8'), 'UTF-8') . mb_strtolower(mb_substr($first_name, 1, null, 'UTF-8'), 'UTF-8');
                            }
                            $timezone = function_exists('wp_timezone') ? wp_timezone() : new DateTimeZone('America/Sao_Paulo');
                            $hour = (int) (new DateTime('now', $timezone))->format('G');
                            if ($hour >= 5 && $hour < 12) {
                                $greeting = __('Bom dia', 'intranet');
                            } elseif ($hour >= 12 && $hour < 18) {
                                $greeting = __('Boa tarde', 'intranet');
                            } else {
                                $greeting = __('Boa noite', 'intranet');
                            }
                            ?>
                            <span class="ds-hero__greeting"><?php echo esc_html($greeting); ?>,</span>
                            <span class="ds-hero__name"><?php echo esc_html($first_name); ?>.</span>
                        <?php } else { ?>
                            <span class="ds-hero__greeting"><?php echo esc_html($hero_title); ?></span>
                        <?php } ?>
                    </h1>

                    <p class="ds-hero__lead"><?php echo esc_html($hero_description); ?></p>

                    <div class="ds-hero__actions">
                        <?php if (!empty($hero_btn1_text)) : ?>
                            <a href="<?php echo esc_url($hero_btn1_url); ?>" class="ds-btn ds-btn--primary ds-hero__cta">
                                <?php if (!empty($hero_btn1_icon)) : ?>
                                    <i class="<?php echo esc_attr($hero_btn1_icon); ?>" aria-hidden="true"></i>
                                <?php endif; ?>
                                <span><?php echo esc_html($hero_btn1_text); ?></span>
                            </a>
                        <?php endif; ?>

                        <?php if (!empty($hero_btn2_text)) : ?>
                            <a href="<?php echo esc_url($hero_btn2_url); ?>" class="ds-hero__secondary">
                                <?php if (!empty($hero_btn2_icon)) : ?>
                                    <i class="<?php echo esc_attr($hero_btn2_icon); ?>" aria-hidden="true"></i>
                                <?php endif; ?>
                                <span><?php echo esc_html($hero_btn2_text); ?></span>
                                <i class="fas fa-arrow-right ds-hero__secondary-arrow" aria-hidden="true"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="ds-hero__panel">
                    <div class="ds-hero__panel-head">
                        <span class="ds-hero__panel-label"><?php esc_html_e('Acesso rápido', 'intranet'); ?></span>
                        <span class="ds-hero__panel-rule" aria-hidden="true"></span>
                    </div>

                    <nav class="ds-hero__services" aria-label="<?php esc_attr_e('Acessos rápidos', 'intranet'); ?>">
                        <?php
                        $hero_links = array(
                            array(
                                'slug'        => 'ramais',
                                'icon'        => 'fas fa-phone-alt',
                                'label'       => __('Ramais', 'intranet'),
                                'description' => __('Contatos e setores', 'intranet'),
                            ),
                            array(
                                'slug'        => 'documentos',
                                'icon'        => 'fas fa-folder-open',
                                'label'       => __('Documentos', 'intranet'),
                                'description' => __('Arquivos e formulários', 'intranet'),
                            ),
                            array(
                                'slug'        => 'calendario',
                                'icon'        => 'fas fa-calendar-alt',
                                'label'       => __('Calendário', 'intranet'),
                                'description' => __('Agenda e eventos', 'intranet'),
                            ),
                        );
                        foreach ($hero_links as $link) :
                            if (!intranet_service_is_available($link['slug'])) {
                                continue;
                            }
                        ?>
                            <a class="ds-hero__service" href="<?php echo esc_url(intranet_service_url($link['slug'])); ?>">
                                <span class="ds-hero__service-icon" aria-hidden="true">
                                    <i class="<?php echo esc_attr($link['icon']); ?>"></i>
                                </span>
                                <span class="ds-hero__service-text">
                                    <span class="ds-hero__service-name"><?php echo esc_html($link['label']); ?></span>
                                    <span class="ds-hero__service-desc"><?php echo esc_html($link['description']); ?></span>
                                </span>
                                <span class="ds-hero__service-arrow" aria-hidden="true">
                                    <i class="fas fa-arrow-right"></i>
                                </span>
                            </a>
                        <?php endforeach; ?>
                    </nav>
                </div>
            </div>
        </section>
        <?php endif; ?>

        <?php
        if ($show_atalhos && function_exists('intranet_render_atalhos_destaque')) {
            intranet_render_atalhos_destaque();
        }
        ?>

        <?php if ($show_servicos) : ?>
        <div id="servicos">
            <?php
            intranet_render_services_grid(array(
                'featured_only' => true,
                'show_header'   => true,
                'limit'         => 8,
            ));
            ?>
        </div>
        <?php endif; ?>

        <?php if ($show_payment && shortcode_exists('proximo_pagamento')) : ?>
            <div class="home-payment">
                <?php echo do_shortcode('[proximo_pagamento]'); ?>
            </div>
        <?php endif; ?>

        <div class="home-grid">
            <div class="home-main">

                <?php if ($show_news) : ?>
                <section class="noticias-modernas" aria-labelledby="latest-news-title">
                    <div class="section-header">
                        <div>
                            <h3 id="latest-news-title"><?php esc_html_e('Últimas notícias', 'intranet'); ?></h3>
                            <p class="section-subtitle"><?php esc_html_e('Acompanhe os comunicados, novidades e publicações oficiais da prefeitura.', 'intranet'); ?></p>
                        </div>
                        <a href="<?php echo esc_url(intranet_news_url()); ?>" class="ver-tudo ds-btn ds-btn--ghost ds-btn--sm">
                            <?php esc_html_e('Ver tudo', 'intranet'); ?>
                            <i class="fas fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>

                    <div class="noticias-grid noticias-grid--home">
                        <?php
                        $avisos_category    = get_category_by_slug('avisos');
                        $excluded_categories = $avisos_category ? array($avisos_category->term_id) : array();

                        $news_query = new WP_Query(array(
                            'post_type'           => 'post',
                            'posts_per_page'      => 4,
                            'post_status'         => 'publish',
                            'ignore_sticky_posts' => true,
                            'category__not_in'    => $excluded_categories,
                        ));

                        if ($news_query->have_posts()) :
                            while ($news_query->have_posts()) : $news_query->the_post();
                                get_template_part('template-parts/content', 'card');
                            endwhile;
                            wp_reset_postdata();
                        else :
                            ?>
                            <div class="intranet-empty">
                                <i class="far fa-newspaper" aria-hidden="true"></i>
                                <p><?php esc_html_e('Nenhuma notícia publicada até o momento.', 'intranet'); ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                </section>
                <?php endif; ?>

                <?php
                if ($show_metrics) :
                    $metrics_query = new WP_Query(array(
                        'post_type'      => 'metrica',
                        'posts_per_page' => 3,
                        'post_status'    => 'publish',
                        'orderby'        => 'date',
                        'order'          => 'DESC',
                    ));

                    if ($metrics_query->have_posts()) :
                    ?>
                        <section class="estatisticas-modernas" aria-labelledby="metrics-title">
                            <div class="section-header">
                                <div>
                                    <h3 id="metrics-title"><?php esc_html_e('Métricas importantes', 'intranet'); ?></h3>
                                    <p class="section-subtitle"><?php esc_html_e('Indicadores gerais e dados das atividades municipais.', 'intranet'); ?></p>
                                </div>
                            </div>

                            <div class="stats-grid">
                                <?php while ($metrics_query->have_posts()) : $metrics_query->the_post();
                                    $valor   = get_post_meta(get_the_ID(), '_metrica_valor', true);
                                    $periodo = get_post_meta(get_the_ID(), '_metrica_periodo', true);
                                    $icone   = get_post_meta(get_the_ID(), '_metrica_icone', true);
                                ?>
                                    <div class="stats-card">
                                        <div class="stats-icon-wrapper"><i class="<?php echo esc_attr($icone ?: 'fas fa-chart-bar'); ?>" aria-hidden="true"></i></div>
                                        <h4><?php the_title(); ?></h4>
                                        <div class="stats-value"><?php echo esc_html($valor); ?></div>
                                        <div class="stats-period"><?php echo esc_html($periodo); ?></div>
                                    </div>
                                <?php endwhile; wp_reset_postdata(); ?>
                            </div>
                        </section>
                    <?php
                    endif;
                endif;
                ?>

                <?php
                if ($show_notices) {
                    intranet_render_avisos(3);
                }
                ?>

            </div>

            <aside class="home-side" aria-label="<?php esc_attr_e('Painel rápido', 'intranet'); ?>">

                <?php if (shortcode_exists('mostra-calendario-widget')) : ?>
                    <section class="intranet-card ds-card calendar-card" aria-labelledby="calendar-widget-title">
                        <header class="card-header ds-card__header">
                            <div class="ds-card__heading">
                                <h3 id="calendar-widget-title" class="ds-card__title">
                                    <i class="far fa-calendar-alt" aria-hidden="true"></i>
                                    <?php esc_html_e('Calendário', 'intranet'); ?>
                                </h3>
                            </div>
                            <a class="card-link ds-btn ds-btn--ghost ds-btn--sm" href="<?php echo esc_url(intranet_service_url('calendario')); ?>">
                                <?php esc_html_e('Abrir', 'intranet'); ?>
                                <i class="fas fa-arrow-right" aria-hidden="true"></i>
                            </a>
                        </header>
                        <div class="calendar-widget-body ds-card__body">
                            <?php echo do_shortcode('[mostra-calendario-widget]'); ?>
                        </div>
                    </section>
                <?php endif; ?>

                <?php if (shortcode_exists('mostra-prox-eventos')) : ?>
                    <section class="intranet-card ds-card home-events-card" aria-labelledby="home-events-title">
                        <header class="card-header ds-card__header">
                            <div class="ds-card__heading">
                                <h3 id="home-events-title" class="ds-card__title">
                                    <i class="far fa-calendar-check" aria-hidden="true"></i>
                                    <?php esc_html_e('Próximos eventos', 'intranet'); ?>
                                </h3>
                            </div>
                            <a class="card-link ds-btn ds-btn--ghost ds-btn--sm" href="<?php echo esc_url(intranet_service_url('calendario')); ?>">
                                <?php esc_html_e('Ver todos', 'intranet'); ?>
                                <i class="fas fa-arrow-right" aria-hidden="true"></i>
                            </a>
                        </header>
                        <div class="ds-card__body home-events-body">
                            <?php echo do_shortcode('[mostra-prox-eventos limit="4"]'); ?>
                        </div>
                    </section>
                <?php endif; ?>

                <?php intranet_render_my_tickets_card(); ?>

                <?php intranet_render_recent_documents_card(); ?>

            </aside>
        </div>

        <?php if ($show_recarga && (shortcode_exists('calendario_recarga_home') || class_exists('Calendario_Recarga_Transporte'))) : ?>
            <div class="home-recarga">
                <?php
                if (shortcode_exists('calendario_recarga_home')) {
                    echo do_shortcode('[calendario_recarga_home]');
                } elseif (class_exists('Calendario_Recarga_Transporte')) {
                    echo Calendario_Recarga_Transporte::init()->render_home_section();
                }
                ?>
            </div>
        <?php endif; ?>

        <?php if ($show_weather && shortcode_exists('temperatura')) : ?>
            <div class="home-weather-full">
                <?php echo do_shortcode('[temperatura]'); ?>
            </div>
        <?php endif; ?>

        <?php
        if ($show_birthdays && shortcode_exists('aniversariantes_do_dia')) :
            $birthdays = trim(do_shortcode('[aniversariantes_do_dia]'));
            if (!empty($birthdays)) :
        ?>
            <div class="home-birthdays-wrap">
                <section class="aniversariantes-home-full" aria-labelledby="birthdays-full-title">
                    <div class="birthdays-full-card surface-content">
                        <div class="section-header">
                            <div>
                                <h3 id="birthdays-full-title"><?php esc_html_e('Aniversariantes do dia', 'intranet'); ?></h3>
                                <p class="section-subtitle"><?php esc_html_e('Parabéns aos servidores municipais que comemoram seu aniversário hoje!', 'intranet'); ?></p>
                            </div>
                        </div>
                        <?php echo $birthdays; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    </div>
                </section>
            </div>
        <?php
            endif;
        endif;
        ?>
    </div>
</main>

<?php get_footer(); ?>
