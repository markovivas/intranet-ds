<?php
/**
 * Cabeçalho de página (hero) do Design System.
 *
 * Args:
 * - title (string)             Título principal. Obrigatório na prática.
 * - description (string)       Descrição curta.
 * - description_html (bool)    Se true, imprime description como HTML seguro (wp_kses_post). Default false.
 * - eyebrow (string)           Texto pequeno acima do título.
 * - icon (string)              Classe de ícone (ex.: "fas fa-th-large"). Renderiza como bloco de ícone.
 * - meta (string)              Linha de meta/apoio abaixo da descrição (texto).
 * - variant (string)           "default" | "simple" | "plain". Default "default".
 * - tag (string)               Tag do wrapper. Default "header".
 * - container (bool)           Se envolve em .ds-container. Default true.
 * - class (string)             Classes extras no wrapper.
 * - attrs (string)             Atributos extras no wrapper (escapados pelo chamador).
 * - content_after (string)     HTML extra dentro do container, após o header (ex.: subcategorias).
 *
 * Para páginas (is_page/singular page), quando chamado sem args explícitos de
 * icon/description/eyebrow, o componente lê os overrides por-página (meta).
 *
 * @package Intranet3C
 */

if (!defined('ABSPATH')) {
    exit;
}

$args = wp_parse_args($args ?? array(), array(
    'title'            => '',
    'description'      => '',
    'description_html' => false,
    'eyebrow'          => '',
    'icon'             => '',
    'meta'             => '',
    'variant'          => 'default',
    'tag'              => 'header',
    'container'        => true,
    'class'            => '',
    'attrs'            => '',
    'content_after'    => '',
    'post_id'          => 0,
));

$post_id = (int) $args['post_id'];
if (!$post_id && is_singular('page')) {
    $post_id = get_queried_object_id();
}

// Overrides por página (meta) — meta da página tem prioridade sobre defaults.
$meta_icon        = $post_id ? get_post_meta($post_id, '_intranet_hero_icon', true) : '';
$meta_eyebrow     = $post_id ? get_post_meta($post_id, '_intranet_hero_eyebrow', true) : '';
$meta_description = $post_id ? get_post_meta($post_id, '_intranet_hero_description', true) : '';
$meta_variant     = $post_id ? get_post_meta($post_id, '_intranet_hero_variant', true) : '';
$meta_hide        = $post_id ? get_post_meta($post_id, '_intranet_hero_hide', true) : '';

if ($post_id && $meta_hide === '1' && empty($args['force_show'])) {
    return;
}

if (is_string($meta_icon) && $meta_icon !== '') {
    $args['icon'] = $meta_icon;
}
if (is_string($meta_eyebrow) && $meta_eyebrow !== '') {
    $args['eyebrow'] = $meta_eyebrow;
}
if (is_string($meta_description) && $meta_description !== '') {
    $args['description'] = $meta_description;
}
if (is_string($meta_variant) && $meta_variant !== '') {
    $args['variant'] = $meta_variant;
}

$title       = (string) $args['title'];
$description = (string) $args['description'];
$eyebrow     = (string) $args['eyebrow'];
$icon        = (string) $args['icon'];
$meta_line   = (string) $args['meta'];
$variant     = sanitize_key((string) $args['variant']);
$tag         = tag_escape((string) $args['tag']);
if ($tag === '') {
    $tag = 'header';
}

$allowed_variants = array('default', 'simple', 'plain', 'compact');
if (!in_array($variant, $allowed_variants, true)) {
    $variant = 'default';
}

$classes = array('ds-page-hero', 'ds-page-hero--' . $variant);
if ($icon !== '') {
    $classes[] = 'ds-page-hero--has-icon';
}
if (!empty($args['class'])) {
    $classes[] = (string) $args['class'];
}

$wrapper_class = implode(' ', array_map('sanitize_html_class', preg_split('/\s+/', implode(' ', $classes))));
$attrs         = trim((string) $args['attrs']);
?>
<<?php echo $tag; ?> class="<?php echo esc_attr($wrapper_class); ?>"<?php echo $attrs ? ' ' . $attrs : ''; ?>>
    <?php if (!empty($args['container'])) : ?>
    <div class="ds-container container">
    <?php endif; ?>
        <div class="ds-page-hero__inner">
            <?php if ($icon !== '') : ?>
                <div class="ds-page-hero__icon" aria-hidden="true">
                    <i class="<?php echo esc_attr($icon); ?>"></i>
                </div>
            <?php endif; ?>

            <div class="ds-page-hero__body">
                <?php if ($eyebrow !== '') : ?>
                    <p class="ds-page-hero__eyebrow"><?php echo esc_html($eyebrow); ?></p>
                <?php endif; ?>

                <?php if ($title !== '') : ?>
                    <h1 class="ds-page-hero__title ds-h1"><?php echo esc_html($title); ?></h1>
                <?php endif; ?>

                <?php if ($description !== '') : ?>
                    <?php if (!empty($args['description_html'])) : ?>
                        <div class="ds-page-hero__description"><?php echo wp_kses_post($description); ?></div>
                    <?php else : ?>
                        <p class="ds-page-hero__description"><?php echo esc_html($description); ?></p>
                    <?php endif; ?>
                <?php endif; ?>

                <?php if ($meta_line !== '') : ?>
                    <p class="ds-page-hero__meta"><?php echo esc_html($meta_line); ?></p>
                <?php endif; ?>
            </div>
        </div>
        <?php
        if (!empty($args['content_after'])) {
            echo wp_kses_post((string) $args['content_after']);
        }
        ?>
    <?php if (!empty($args['container'])) : ?>
    </div>
    <?php endif; ?>
</<?php echo $tag; ?>>
