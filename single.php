<?php get_header(); ?>

<main id="main-content" class="single-post-container">
    <div class="ds-container container">
        <!-- Breadcrumbs -->
        <div class="breadcrumbs ds-breadcrumb-wrap">
            <?php if (function_exists('intranet_breadcrumbs')) intranet_breadcrumbs(); ?>
        </div>

        <article id="post-<?php the_ID(); ?>" <?php post_class('post-content ds-card'); ?>>
            <!-- Cabeçalho do Post -->
            <header class="post-header">
                <?php if (has_post_thumbnail()) : ?>
                    <div class="post-featured-image">
                        <?php the_post_thumbnail('full', ['class' => 'featured-img']); ?>
                    </div>
                <?php endif; ?>
                
                <div class="post-meta-wrapper ds-card__body">
                    <div class="post-categories ds-cluster">
                        <?php the_category(', '); ?>
                    </div>
                    <h1 class="post-title ds-h1"><?php the_title(); ?></h1>
                    <div class="post-meta ds-cluster">
                        <div class="author-avatar">
                            <?php echo get_avatar(get_the_author_meta('ID'), 48); ?>
                        </div>
                        <div class="meta-content">
                            <span class="author-name ds-body-sm"><strong><?php the_author(); ?></strong></span>
                            <div class="meta-details ds-cluster ds-text-muted ds-body-sm">
                                <time datetime="<?php echo get_the_date('c'); ?>" class="post-date">
                                    <i class="far fa-calendar-alt" aria-hidden="true"></i> <?php echo get_the_date('d \d\e F \d\e Y'); ?>
                                </time>
                                <span class="reading-time">
                                    <i class="far fa-clock" aria-hidden="true"></i> <?php echo function_exists('estimated_reading_time') ? estimated_reading_time() : ''; ?> min de leitura
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
            
            <!-- Conteúdo do Post -->
            <div class="entry-content ds-card__body ds-prose">
                <?php 
                the_content(); 
                wp_link_pages([
                    'before' => '<div class="page-links">' . __('Páginas:', 'intranet'),
                    'after' => '</div>',
                ]);
                ?>
            </div>
            
            <!-- Rodapé do Post -->
            <footer class="post-footer ds-card__footer ds-card__footer--between">
                <div class="post-tags ds-cluster">
                    <?php the_tags('<span class="tags-label"><i class="fas fa-tags" aria-hidden="true"></i> ' . esc_html__('Tags:', 'intranet') . '</span> ', ', ', ''); ?>
                </div>
                <div class="post-share ds-cluster">
                    <span class="share-label ds-body-sm ds-text-muted"><?php _e('Compartilhar:', 'intranet'); ?></span>
                    <?php
                    $share_url   = rawurlencode(get_permalink());
                    $share_title = rawurlencode(get_the_title());
                    ?>
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $share_url; ?>" class="share-btn facebook ds-btn ds-btn--ghost ds-btn--sm ds-btn--icon" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e('Compartilhar no Facebook', 'intranet'); ?>"><i class="fab fa-facebook-f" aria-hidden="true"></i></a>
                    <a href="https://twitter.com/intent/tweet?url=<?php echo $share_url; ?>&text=<?php echo $share_title; ?>" class="share-btn twitter ds-btn ds-btn--ghost ds-btn--sm ds-btn--icon" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e('Compartilhar no X', 'intranet'); ?>"><i class="fab fa-twitter" aria-hidden="true"></i></a>
                    <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo $share_url; ?>" class="share-btn linkedin ds-btn ds-btn--ghost ds-btn--sm ds-btn--icon" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e('Compartilhar no LinkedIn', 'intranet'); ?>"><i class="fab fa-linkedin-in" aria-hidden="true"></i></a>
                    <a href="https://wa.me/?text=<?php echo $share_title . '%20' . $share_url; ?>" class="share-btn whatsapp ds-btn ds-btn--ghost ds-btn--sm ds-btn--icon" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e('Compartilhar no WhatsApp', 'intranet'); ?>"><i class="fab fa-whatsapp" aria-hidden="true"></i></a>
                </div>
            </footer>
        </article>

        <!-- Autor Box -->
        <div class="author-box ds-card">
            <div class="ds-card__body author-box__inner">
                <div class="author-avatar">
                    <?php echo get_avatar(get_the_author_meta('ID'), 96); ?>
                </div>
                <div class="author-info">
                    <p class="ds-overline"><?php _e('Autor', 'intranet'); ?></p>
                    <h2 class="ds-h3"><?php _e('Sobre', 'intranet'); ?> <?php the_author(); ?></h2>
                    <p class="ds-body-sm ds-text-muted"><?php echo get_the_author_meta('description'); ?></p>
                    <a href="<?php echo get_author_posts_url(get_the_author_meta('ID')); ?>" class="author-link ds-btn ds-btn--ghost ds-btn--sm">
                        <?php _e('Ver todos os posts', 'intranet'); ?> <i class="fas fa-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Posts Relacionados -->
        <?php get_template_part('template-parts/related-posts'); ?>

        <!-- Comentários -->
        <?php if (comments_open() || get_comments_number()) : ?>
            <div class="comments-section ds-card">
                <div class="ds-card__body">
                    <?php comments_template(); ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
    <?php get_sidebar(); ?>
</main>
<?php get_footer(); ?>
