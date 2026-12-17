<?php
/**
 * Fallback de listagem de conteúdo.
 *
 * @package Intranet3C
 */

get_header();
?>

<main id="main-content" class="intranet-page">
    <header class="page-hero page-hero--simple ds-page-header-wrap">
        <div class="ds-container container">
            <div class="page-hero-copy ds-page-header">
                <div class="ds-page-header__main">
                    <p class="ds-page-header__eyebrow"><?php esc_html_e('Publicações', 'intranet'); ?></p>
                    <h1 class="ds-h1 ds-page-header__title"><?php esc_html_e('Notícias', 'intranet'); ?></h1>
                    <p class="ds-page-header__description"><?php esc_html_e('Acompanhe as publicações e comunicados internos da administração.', 'intranet'); ?></p>
                </div>
            </div>
        </div>
    </header>

    <div class="ds-container container">
        <div class="archive-layout">
            <section class="posts-grid-section">
                <?php if (have_posts()) : ?>
                    <div class="noticias-grid ds-grid ds-grid--2">
                        <?php while (have_posts()) : the_post(); ?>
                            <?php get_template_part('template-parts/content', 'card'); ?>
                        <?php endwhile; ?>
                    </div>

                    <div class="ds-pagination-wrap">
                        <?php the_posts_pagination(array(
                            'mid_size'  => 2,
                            'prev_text' => '<i class="fas fa-chevron-left" aria-hidden="true"></i> ' . __('Anterior', 'intranet'),
                            'next_text' => __('Próximo', 'intranet') . ' <i class="fas fa-chevron-right" aria-hidden="true"></i>',
                        )); ?>
                    </div>
                <?php else : ?>
                    <div class="intranet-empty ds-empty ds-card">
                        <div class="ds-empty__icon" aria-hidden="true"><i class="far fa-newspaper"></i></div>
                        <p class="ds-empty__title"><?php esc_html_e('Nenhuma publicação encontrada', 'intranet'); ?></p>
                        <p class="ds-empty__description"><?php esc_html_e('Quando houver publicações, elas aparecerão aqui.', 'intranet'); ?></p>
                    </div>
                <?php endif; ?>
            </section>

            <?php get_sidebar(); ?>
        </div>
    </div>
</main>

<?php get_footer(); ?>
