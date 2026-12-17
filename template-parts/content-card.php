<?php
/**
 * Template part para exibição de card de notícia padronizado.
 *
 * @package Intranet3C
 */

if (!defined('ABSPATH')) {
    exit;
}
?>
<article id="post-<?php the_ID(); ?>" <?php post_class('noticia-card ds-card ds-card--interactive'); ?>>
    <?php if (has_post_thumbnail()) : ?>
        <div class="noticia-imagem ds-card__media">
            <a href="<?php the_permalink(); ?>" aria-label="<?php the_title_attribute(); ?>">
                <?php the_post_thumbnail('noticia-thumb'); ?>
            </a>
            <?php
            $categories = get_the_category();
            if (!empty($categories)) : ?>
                <span class="noticia-categoria-badge ds-badge ds-badge--primary">
                    <?php echo esc_html($categories[0]->name); ?>
                </span>
            <?php endif; ?>
        </div>
    <?php endif; ?>
    <div class="noticia-conteudo ds-card__body">
        <div class="noticia-meta ds-card__meta ds-cluster">
            <span class="noticia-data"><i class="far fa-calendar-alt" aria-hidden="true"></i> <?php echo get_the_date(); ?></span>
            <span class="noticia-autor"><i class="far fa-user" aria-hidden="true"></i> <?php the_author(); ?></span>
            <?php if (function_exists('estimated_reading_time')) : ?>
                <span class="noticia-tempo"><i class="far fa-clock" aria-hidden="true"></i> <?php echo estimated_reading_time(); ?> min</span>
            <?php endif; ?>
        </div>
        <h3 class="noticia-titulo ds-card__title ds-h4">
            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
        </h3>
        <div class="noticia-resumo ds-body-sm ds-text-muted">
            <?php echo wp_trim_words(get_the_excerpt(), 20); ?>
        </div>
        <a href="<?php the_permalink(); ?>" class="leia-mais ds-card__cta">
            <span><?php _e('Leia mais', 'intranet'); ?></span> <i class="fas fa-arrow-right" aria-hidden="true"></i>
        </a>
    </div>
</article>
