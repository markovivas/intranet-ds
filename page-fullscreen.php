<?php
/**
 * Template Name: Full Screen
 * Description: Página em tela cheia, com o cabeçalho do tema e sem rodapé.
 *
 * @package Intranet3C
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<main id="main-content" class="fullscreen-content">
    <div class="ds-container container">
        <?php
        while (have_posts()) :
            the_post();
            ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class('surface-content ds-card'); ?>>
                <div class="entry-content ds-card__body ds-prose">
                    <?php the_content(); ?>
                </div>
            </article>
        <?php endwhile; ?>
    </div>
</main>

<?php wp_footer(); ?>
</body>
</html>
