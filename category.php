<?php get_header(); ?>

<main id="main-content">
    <div class="ds-container container">
        <?php if (have_posts()) : ?>
            <?php
            $cat_id        = get_queried_object_id();
            $cat_desc      = category_description();
            $cat_count     = sprintf(__('%d %s', 'intranet'), (int) $wp_query->found_posts, _n('artigo', 'artigos', (int) $wp_query->found_posts, 'intranet'));
            $subcats_links = wp_list_categories(array(
                'child_of'   => $cat_id,
                'hide_empty' => true,
                'title_li'   => '',
                'echo'       => false,
                'style'      => 'list',
                'depth'      => 1,
            ));
            $subcats_html = '';
            if (is_string($subcats_links) && trim(wp_strip_all_tags($subcats_links)) !== '') {
                $subcats_html  = '<div class="category-subcategories ds-card">';
                $subcats_html .= '<div class="ds-card__body ds-cluster">';
                $subcats_html .= '<span class="subcats-label ds-body-sm"><strong>' . esc_html__('Subcategorias:', 'intranet') . '</strong></span>';
                $subcats_html .= $subcats_links;
                $subcats_html .= '</div></div>';
            }

            get_template_part('template-parts/page-hero', null, array(
                'eyebrow'          => __('Categoria', 'intranet'),
                'title'            => single_cat_title('', false),
                'description'      => $cat_desc,
                'description_html' => !empty($cat_desc),
                'meta'             => $cat_count,
                'variant'          => 'plain',
                'tag'              => 'section',
                'container'        => false,
                'class'            => 'category-header',
                'content_after'    => $subcats_html,
            ));
            ?>

            <div class="archive-layout">
                <section class="posts-grid-section">
                    <div class="noticias-grid ds-grid ds-grid--2">
                        <?php while (have_posts()) : the_post();
                            get_template_part('template-parts/content', 'card');
                        endwhile; ?>
                    </div>

                    <div class="ds-pagination-wrap">
                        <?php the_posts_pagination(array(
                            'mid_size'  => 2,
                            'prev_text' => '<i class="fas fa-chevron-left" aria-hidden="true"></i> ' . __('Anterior', 'intranet'),
                            'next_text' => __('Próximo', 'intranet') . ' <i class="fas fa-chevron-right" aria-hidden="true"></i>',
                        )); ?>
                    </div>
                </section>

                <?php get_sidebar(); ?>
            </div>

        <?php else : ?>
            <?php
            get_template_part('template-parts/page-hero', null, array(
                'eyebrow'     => __('Categoria', 'intranet'),
                'title'       => single_cat_title('', false),
                'description' => __('Nenhum artigo encontrado nesta categoria.', 'intranet'),
                'variant'     => 'plain',
                'tag'         => 'section',
                'container'   => false,
                'class'       => 'category-header',
            ));
            ?>
        <?php endif; ?>
    </div>
</main>

<?php get_footer(); ?>
