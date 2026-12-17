<?php
/**
 * Posts relacionados exibidos ao final de uma notícia.
 *
 * @package Intranet3C
 */

if (!defined('ABSPATH')) {
    exit;
}

$current_id = get_the_ID();
$categories = wp_get_post_categories($current_id);

$related_args = array(
    'post_type'           => 'post',
    'posts_per_page'      => 3,
    'post__not_in'        => array($current_id),
    'ignore_sticky_posts' => true,
);

if (!empty($categories)) {
    $related_args['category__in'] = $categories;
}

$related = new WP_Query($related_args);

if (!$related->have_posts()) {
    return;
}
?>
<section class="related-posts" aria-labelledby="related-posts-title">
    <div class="section-header ds-page-header">
        <div class="ds-page-header__main">
            <p class="section-eyebrow ds-page-header__eyebrow"><?php esc_html_e('Continue lendo', 'intranet'); ?></p>
            <h2 id="related-posts-title" class="ds-h2 ds-page-header__title"><?php esc_html_e('Notícias relacionadas', 'intranet'); ?></h2>
        </div>
    </div>

    <div class="noticias-grid ds-grid ds-grid--3">
        <?php
        while ($related->have_posts()) :
            $related->the_post();
            get_template_part('template-parts/content', 'card');
        endwhile;
        wp_reset_postdata();
        ?>
    </div>
</section>
