<?php get_header(); ?>

<main id="main-content">
    <div class="ds-container container">
        <?php if (have_posts()) : ?>
            <section class="category-header ds-page-header-wrap">
                <div class="category-info ds-page-header">
                    <div class="ds-page-header__main">
                        <p class="ds-page-header__eyebrow"><?php esc_html_e('Categoria', 'intranet'); ?></p>
                        <h1 class="ds-h1 ds-page-header__title"><?php single_cat_title(); ?></h1>
                        <?php if (category_description()) : ?>
                            <div class="category-description ds-page-header__description"><?php echo category_description(); ?></div>
                        <?php endif; ?>
                        <p class="category-count ds-body-sm ds-text-muted"><?php printf(__('%d %s', 'intranet'), $wp_query->found_posts, _n('artigo', 'artigos', $wp_query->found_posts, 'intranet')); ?></p>
                    </div>
                </div>
                <?php
                $cat_id = get_queried_object_id();
                $subcategories = wp_list_categories(array(
                    'child_of' => $cat_id,
                    'hide_empty' => true,
                    'title_li' => '',
                    'echo' => false,
                    'style' => 'none',
                    'separator' => '',
                ));
                if (!empty(trim($subcategories))) : ?>
                    <div class="category-subcategories ds-card">
                        <div class="ds-card__body ds-cluster">
                            <span class="subcats-label ds-body-sm"><strong><?php _e('Subcategorias:', 'intranet'); ?></strong></span>
                            <?php wp_list_categories(array(
                                'child_of' => $cat_id,
                                'hide_empty' => true,
                                'title_li' => '',
                                'style' => 'list',
                                'depth' => 1,
                            )); ?>
                        </div>
                    </div>
                <?php endif; ?>
            </section>

            <div class="archive-layout">
                <section class="posts-grid-section">
                    <div class="noticias-grid ds-grid ds-grid--2">
                        <?php while (have_posts()) : the_post();
                            get_template_part('template-parts/content', 'card');
                        endwhile; ?>
                    </div>

                    <div class="ds-pagination-wrap">
                        <?php the_posts_pagination(array(
                            'mid_size' => 2,
                            'prev_text' => '<i class="fas fa-chevron-left" aria-hidden="true"></i> ' . __('Anterior', 'intranet'),
                            'next_text' => __('Próximo', 'intranet') . ' <i class="fas fa-chevron-right" aria-hidden="true"></i>',
                        )); ?>
                    </div>
                </section>

                <?php get_sidebar(); ?>
            </div>

        <?php else : ?>
            <section class="category-header ds-page-header-wrap">
                <div class="ds-page-header">
                    <div class="ds-page-header__main">
                        <p class="ds-page-header__eyebrow"><?php esc_html_e('Categoria', 'intranet'); ?></p>
                        <h1 class="ds-h1 ds-page-header__title"><?php single_cat_title(); ?></h1>
                        <p class="no-posts ds-page-header__description"><?php _e('Nenhum artigo encontrado nesta categoria.', 'intranet'); ?></p>
                    </div>
                </div>
            </section>
        <?php endif; ?>
    </div>
</main>

<?php get_footer(); ?>
