<?php get_header(); ?>

<main id="main-content" class="archive-page-container">
    <div class="ds-container container">
        <div class="breadcrumbs ds-breadcrumb-wrap">
            <?php if (function_exists('intranet_breadcrumbs')) intranet_breadcrumbs(); ?>
        </div>

        <section class="archive-content">
            <header class="section-header ds-page-header">
                <div class="ds-page-header__main">
                    <p class="ds-page-header__eyebrow"><?php esc_html_e('Arquivo', 'intranet'); ?></p>
                    <h1 class="ds-h1 ds-page-header__title">
                        <?php
                        if (is_category()) {
                            printf(__('Categoria: %s', 'intranet'), '<span>' . single_cat_title('', false) . '</span>');
                        } elseif (is_tag()) {
                            printf(__('Tag: %s', 'intranet'), '<span>' . single_tag_title('', false) . '</span>');
                        } elseif (is_day()) {
                            printf(__('Arquivo Diário: %s', 'intranet'), '<span>' . get_the_date() . '</span>');
                        } elseif (is_month()) {
                            printf(__('Arquivo Mensal: %s', 'intranet'), '<span>' . get_the_date('F Y') . '</span>');
                        } elseif (is_year()) {
                            printf(__('Arquivo Anual: %s', 'intranet'), '<span>' . get_the_date('Y') . '</span>');
                        } else {
                            _e('Arquivo', 'intranet');
                        }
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
                    <div class="ds-empty__icon" aria-hidden="true"><i class="far fa-newspaper"></i></div>
                    <p class="ds-empty__title"><?php esc_html_e('Nada encontrado', 'intranet'); ?></p>
                    <p class="ds-empty__description"><?php esc_html_e('Nenhum post encontrado nesta seção.', 'intranet'); ?></p>
                </div>
            <?php endif; ?>
        </section>
    </div>
</main>

<?php get_footer(); ?>
