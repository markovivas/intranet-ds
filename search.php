<?php get_header(); ?>

<main id="main-content" class="search-page-container">
    <div class="ds-container container">
        <div class="breadcrumbs ds-breadcrumb-wrap">
            <?php if (function_exists('intranet_breadcrumbs')) intranet_breadcrumbs(); ?>
        </div>

        <section class="search-content">
            <header class="section-header ds-page-header">
                <div class="ds-page-header__main">
                    <p class="ds-page-header__eyebrow"><?php esc_html_e('Busca', 'intranet'); ?></p>
                    <h1 class="ds-h1 ds-page-header__title">
                        <?php
                        /* Translators: %s is the search query */
                        printf(__('Resultados da busca por: %s', 'intranet'), '<span>' . esc_html(get_search_query()) . '</span>');
                        ?>
                    </h1>
                </div>
            </header>

            <?php if (have_posts()) : ?>
                <div class="noticias-grid ds-grid ds-grid--2">
                    <?php
                    while (have_posts()) : the_post();
                        get_template_part('template-parts/content', 'card');
                    endwhile;
                    ?>
                </div>

                <div class="ds-pagination-wrap">
                    <?php the_posts_pagination(array(
                        'mid_size'  => 2,
                        'prev_text' => '<i class="fas fa-chevron-left" aria-hidden="true"></i> ' . __('Anterior', 'intranet'),
                        'next_text' => __('Próximo', 'intranet') . ' <i class="fas fa-chevron-right" aria-hidden="true"></i>',
                    )); ?>
                </div>
            <?php else : ?>
                <div class="no-posts-box intranet-empty ds-empty ds-card">
                    <div class="ds-empty__icon" aria-hidden="true"><i class="fas fa-search"></i></div>
                    <p class="ds-empty__title"><?php esc_html_e('Nenhum resultado encontrado', 'intranet'); ?></p>
                    <p class="ds-empty__description"><?php esc_html_e('Tente buscar por outros termos.', 'intranet'); ?></p>
                    <div class="ds-empty__actions">
                        <?php get_search_form(); ?>
                    </div>
                </div>
            <?php endif; ?>
        </section>
    </div>
</main>

<?php get_footer(); ?>
