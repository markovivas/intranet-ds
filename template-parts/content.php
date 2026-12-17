<article id="post-<?php the_ID(); ?>" <?php post_class('ds-card'); ?>>
    <div class="ds-card__body">
        <h2 class="ds-h3 ds-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
        <div class="post-meta ds-body-sm ds-text-muted">
            <span><?php _e('Publicado em:', 'intranet'); ?> <?php echo get_the_date(); ?></span>
        </div>
        <?php if (has_post_thumbnail()) : ?>
            <div class="post-thumbnail">
                <?php the_post_thumbnail('noticia-thumb'); ?>
            </div>
        <?php endif; ?>
        <div class="entry-summary ds-body">
            <?php the_excerpt(); ?>
        </div>
    </div>
</article>
