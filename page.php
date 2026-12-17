<?php
/**
 * Template padrão de páginas internas.
 *
 * @package Intranet3C
 */

get_header();

while (have_posts()) : the_post();

    $page_id      = get_the_ID();
    $page_slug    = get_post_field('post_name', $page_id);
    $service      = intranet_get_service($page_slug);
    $description  = '';

    if ('servicos' === $page_slug && empty($service)) {
        $service = array(
            'icon'        => 'fas fa-th-large',
            'color'       => '#006494',
            'description' => __('Todos os serviços da intranet reunidos em um só lugar.', 'intranet'),
        );
    }

    if (has_excerpt()) {
        $description = get_the_excerpt();
    } elseif (!empty($service['description'])) {
        $description = $service['description'];
    }
    ?>

    <main id="main-content" class="intranet-page">
        <header class="page-hero ds-page-header-wrap">
            <div class="ds-container container">
                <div class="page-hero-inner ds-page-header">
                    <div class="ds-page-header__main">
                        <?php if (!empty($service['icon'])) : ?>
                            <p class="page-hero-icon ds-page-header__eyebrow" aria-hidden="true">
                                <i class="<?php echo esc_attr($service['icon']); ?>"></i>
                            </p>
                        <?php endif; ?>
                        <div class="page-hero-copy">
                            <h1 class="ds-h1 ds-page-header__title"><?php the_title(); ?></h1>
                            <?php if (!empty($description)) : ?>
                                <p class="ds-page-header__description"><?php echo esc_html($description); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <div class="ds-container container">
            <article id="post-<?php the_ID(); ?>" <?php post_class('page-content surface-content ds-card'); ?>>
                <div class="entry-content ds-card__body ds-prose">
                    <?php
                    the_content();

                    wp_link_pages(array(
                        'before' => '<div class="page-links">' . __('Páginas:', 'intranet'),
                        'after'  => '</div>',
                    ));
                    ?>
                </div>
            </article>
        </div>
    </main>

<?php endwhile; ?>

<?php get_footer(); ?>
