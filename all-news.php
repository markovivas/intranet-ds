<?php
/**
 * Template Name: Todas as Notícias
 *
 * @package Intranet3C
 */

get_header();
?>

<main id="main-content" class="intranet-page">
    <header class="page-hero ds-page-header-wrap">
        <div class="ds-container container">
            <div class="page-hero-inner ds-page-header">
                <div class="ds-page-header__main">
                    <p class="page-hero-icon ds-page-header__eyebrow" aria-hidden="true">
                        <i class="far fa-newspaper"></i>
                    </p>
                    <div class="page-hero-copy">
                        <h1 class="ds-h1 ds-page-header__title"><?php esc_html_e('Notícias', 'intranet'); ?></h1>
                        <p class="ds-page-header__description"><?php esc_html_e('Acompanhe as publicações, avisos e novidades da administração municipal.', 'intranet'); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="ds-container container">
        <section class="noticias-modernas">
            <div class="noticias-grid ds-grid ds-grid--2">
                <?php
                $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
                $args = array(
                    'post_type'      => 'post',
                    'posts_per_page' => 12,
                    'paged'          => $paged,
                    'post_status'    => 'publish',
                );
                $query = new WP_Query($args);

                if ($query->have_posts()) :
                    while ($query->have_posts()) : $query->the_post();
                        get_template_part('template-parts/content', 'card');
                    endwhile;
                    wp_reset_postdata();
                else :
                    echo '<div class="intranet-empty ds-empty ds-card"><div class="ds-empty__icon" aria-hidden="true"><i class="far fa-newspaper"></i></div><p class="ds-empty__title">' . esc_html__('Nenhuma notícia encontrada', 'intranet') . '</p><p class="ds-empty__description">' . esc_html__('Ainda não há publicações disponíveis.', 'intranet') . '</p></div>';
                endif;
                ?>
            </div>

            <?php if ($query->have_posts()) : ?>
                <div class="pagination ds-pagination-wrap">
                    <?php
                    echo paginate_links(array( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by WordPress.
                        'total'     => $query->max_num_pages,
                        'mid_size'  => 2,
                        'prev_text' => __('Anterior', 'intranet'),
                        'next_text' => __('Próximo', 'intranet'),
                    ));
                    ?>
                </div>
            <?php endif; ?>
        </section>
    </div>
</main>

<?php get_footer(); ?>
