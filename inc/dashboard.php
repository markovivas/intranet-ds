<?php
/**
 * Componentes do painel do servidor (home).
 *
 * Consulta os dados dos plugins ativos (Helpdesk, Arquivos, Eventos e
 * Aniversariantes) para montar os blocos da página inicial.
 *
 * @package Intranet3C
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Retorna os tickets do usuário atual.
 *
 * @param int $limit Quantidade de tickets (-1 para todos).
 * @return WP_Post[]
 */
function intranet_get_my_tickets($limit = 5) {
    if (!is_user_logged_in() || !post_type_exists('ticket')) {
        return array();
    }

    return get_posts(array(
        'post_type'      => 'ticket',
        'author'         => get_current_user_id(),
        'posts_per_page' => (int) $limit,
        'post_status'    => array('publish', 'private'),
        'orderby'        => 'date',
        'order'          => 'DESC',
    ));
}

/**
 * Conta os tickets do usuário atual por situação.
 *
 * @return array<string, int>
 */
function intranet_get_my_ticket_counts() {
    $counts = array(
        'total'     => 0,
        'aberto'    => 0,
        'andamento' => 0,
        'resolvido' => 0,
    );

    $tickets = intranet_get_my_tickets(-1);

    foreach ($tickets as $ticket) {
        $counts['total']++;

        $terms = wp_get_object_terms($ticket->ID, 'ticket_status', array('fields' => 'slugs'));

        if (is_wp_error($terms) || empty($terms)) {
            continue;
        }

        $status = sanitize_title($terms[0]);

        if ('aberto' === $status) {
            $counts['aberto']++;
        } elseif (false !== strpos($status, 'andamento')) {
            $counts['andamento']++;
        } elseif (false !== strpos($status, 'resolvido')) {
            $counts['resolvido']++;
        }
    }

    return $counts;
}

/**
 * Renderiza o card "Meus chamados".
 *
 * @return void
 */
function intranet_render_my_tickets_card() {
    if (!post_type_exists('ticket') || !is_user_logged_in()) {
        return;
    }

    $tickets = intranet_get_my_tickets(4);
    $counts  = intranet_get_my_ticket_counts();
    ?>
    <section class="intranet-card ds-card tickets-card" aria-labelledby="my-tickets-title">
        <header class="card-header ds-card__header">
            <div class="ds-card__heading">
                <h3 id="my-tickets-title" class="ds-card__title">
                    <i class="fas fa-headset" aria-hidden="true"></i>
                    <?php esc_html_e('Meus chamados', 'intranet'); ?>
                </h3>
            </div>
            <a class="card-link ds-btn ds-btn--ghost ds-btn--sm" href="<?php echo esc_url(intranet_service_url('helpdesk')); ?>">
                <?php esc_html_e('Abrir chamado', 'intranet'); ?>
                <i class="fas fa-arrow-right" aria-hidden="true"></i>
            </a>
        </header>

        <div class="ds-card__body">
        <div class="ticket-stats" aria-label="<?php esc_attr_e('Resumo de chamados', 'intranet'); ?>">
            <div class="ticket-stat">
                <strong><?php echo esc_html($counts['total']); ?></strong>
                <span><?php esc_html_e('Total', 'intranet'); ?></span>
            </div>
            <div class="ticket-stat ticket-stat--open">
                <strong><?php echo esc_html($counts['aberto']); ?></strong>
                <span><?php esc_html_e('Abertos', 'intranet'); ?></span>
            </div>
            <div class="ticket-stat ticket-stat--progress">
                <strong><?php echo esc_html($counts['andamento']); ?></strong>
                <span><?php esc_html_e('Andamento', 'intranet'); ?></span>
            </div>
            <div class="ticket-stat ticket-stat--done">
                <strong><?php echo esc_html($counts['resolvido']); ?></strong>
                <span><?php esc_html_e('Resolvidos', 'intranet'); ?></span>
            </div>
        </div>

        <?php if (empty($tickets)) : ?>
            <div class="card-empty ticket-empty">
                <i class="fas fa-inbox ticket-empty__icon" aria-hidden="true"></i>
                <p class="ticket-empty__text"><?php esc_html_e('Nenhum chamado aberto.', 'intranet'); ?></p>
            </div>
        <?php else : ?>
            <div class="ticket-list-head" aria-hidden="true">
                <span class="ticket-col-code"><?php esc_html_e('Código', 'intranet'); ?></span>
                <span class="ticket-col-title"><?php esc_html_e('Chamado', 'intranet'); ?></span>
                <span class="ticket-col-date"><?php esc_html_e('Data', 'intranet'); ?></span>
                <span class="ticket-col-status"><?php esc_html_e('Status', 'intranet'); ?></span>
            </div>
            <ul class="ticket-list">
                <?php foreach ($tickets as $ticket) :
                    $status_terms = wp_get_object_terms($ticket->ID, 'ticket_status', array('fields' => 'names'));
                    $status_slug  = wp_get_object_terms($ticket->ID, 'ticket_status', array('fields' => 'slugs'));
                    $status_name  = (!is_wp_error($status_terms) && !empty($status_terms)) ? $status_terms[0] : __('Sem status', 'intranet');
                    $status_class = (!is_wp_error($status_slug) && !empty($status_slug)) ? sanitize_title($status_slug[0]) : 'sem-status';
                    $ticket_code  = get_post_meta($ticket->ID, '_sts_ticket_id', true);
                ?>
                    <li>
                        <a class="ticket-item" href="<?php echo esc_url(get_permalink($ticket)); ?>">
                            <span class="ticket-code"><?php echo $ticket_code ? esc_html($ticket_code) : '&mdash;'; ?></span>
                            <span class="ticket-title"><?php echo esc_html(get_the_title($ticket)); ?></span>
                            <span class="ticket-date"><?php echo esc_html(get_the_date('d/m/Y', $ticket)); ?></span>
                            <span class="ticket-status ticket-status--<?php echo esc_attr($status_class); ?>"><?php echo esc_html($status_name); ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
        </div>
    </section>
    <?php
}

/**
 * Retorna os arquivos mais recentes do plugin Simple File List.
 *
 * @param int $limit Quantidade de arquivos.
 * @return array<int, object>
 */
function intranet_get_recent_documents($limit = 4) {
    global $wpdb;

    $table = $wpdb->prefix . 'simple_file_list';
    $exists = $wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s', $table));

    if ($exists !== $table) {
        return array();
    }

    $limit = max(1, (int) $limit);

    // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- table name from $wpdb->prefix.
    return $wpdb->get_results($wpdb->prepare("SELECT * FROM {$table} ORDER BY upload_date DESC LIMIT %d", $limit));
}

/**
 * Renderiza o card "Documentos recentes".
 *
 * @return void
 */
function intranet_render_recent_documents_card() {
    $documents = intranet_get_recent_documents(5);

    if (empty($documents)) {
        return;
    }
    ?>
    <section class="intranet-card ds-card documents-card" aria-labelledby="recent-documents-title">
        <header class="card-header ds-card__header">
            <div class="ds-card__heading">
                <h3 id="recent-documents-title" class="ds-card__title">
                    <i class="fas fa-folder-open" aria-hidden="true"></i>
                    <?php esc_html_e('Documentos recentes', 'intranet'); ?>
                </h3>
            </div>
            <a class="card-link ds-btn ds-btn--ghost ds-btn--sm" href="<?php echo esc_url(intranet_service_url('documentos')); ?>">
                <?php esc_html_e('Ver todos', 'intranet'); ?>
                <i class="fas fa-arrow-right" aria-hidden="true"></i>
            </a>
        </header>

        <div class="ds-card__body">
        <ul class="document-list">
            <?php foreach ($documents as $document) :
                $label = !empty($document->description) ? $document->description : $document->file_name;
                $ext   = strtolower(pathinfo($document->file_name, PATHINFO_EXTENSION));
                $icon  = 'fa-file-alt';

                if (in_array($ext, array('pdf'), true)) {
                    $icon = 'fa-file-pdf';
                } elseif (in_array($ext, array('doc', 'docx'), true)) {
                    $icon = 'fa-file-word';
                } elseif (in_array($ext, array('xls', 'xlsx', 'csv'), true)) {
                    $icon = 'fa-file-excel';
                } elseif (in_array($ext, array('jpg', 'jpeg', 'png', 'webp', 'gif'), true)) {
                    $icon = 'fa-file-image';
                } elseif (in_array($ext, array('zip', 'rar', '7z'), true)) {
                    $icon = 'fa-file-archive';
                }
            ?>
                <li>
                    <a class="document-item" href="<?php echo esc_url($document->file_url); ?>" target="_blank" rel="noopener noreferrer">
                        <span class="document-icon"><i class="fas <?php echo esc_attr($icon); ?>" aria-hidden="true"></i></span>
                        <span class="document-main">
                            <span class="document-title"><?php echo esc_html($label); ?></span>
                            <span class="document-meta">
                                <?php echo esc_html(date_i18n('d/m/Y', strtotime($document->upload_date))); ?>
                                <?php if (!empty($document->category)) : ?>
                                    · <?php echo esc_html($document->category); ?>
                                <?php endif; ?>
                            </span>
                        </span>
                        <i class="fas fa-download document-download" aria-hidden="true"></i>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
        </div>
    </section>
    <?php
}

/**
 * Renderiza os avisos internos (categoria "avisos").
 *
 * @param int $limit Quantidade de avisos.
 * @return void
 */
function intranet_render_avisos($limit = 3) {
    $category = get_category_by_slug('avisos');

    if (!$category) {
        return;
    }

    $query = new WP_Query(array(
        'cat'                 => $category->term_id,
        'posts_per_page'      => (int) $limit,
        'post_status'         => 'publish',
        'ignore_sticky_posts' => true,
    ));

    if (!$query->have_posts()) {
        wp_reset_postdata();
        return;
    }
    ?>
    <section class="intranet-card ds-card notices-card" aria-labelledby="notices-title">
        <header class="card-header ds-card__header">
            <div class="ds-card__heading">
                <h3 id="notices-title" class="ds-card__title">
                    <i class="fas fa-bullhorn" aria-hidden="true"></i>
                    <?php esc_html_e('Avisos internos', 'intranet'); ?>
                </h3>
            </div>
            <a class="card-link ds-btn ds-btn--ghost ds-btn--sm" href="<?php echo esc_url(get_category_link($category)); ?>">
                <?php esc_html_e('Ver todos', 'intranet'); ?>
                <i class="fas fa-arrow-right" aria-hidden="true"></i>
            </a>
        </header>

        <div class="ds-card__body">
        <ul class="notice-list">
            <?php while ($query->have_posts()) : $query->the_post(); ?>
                <li>
                    <a class="notice-item" href="<?php the_permalink(); ?>">
                        <span class="notice-date">
                            <strong><?php echo esc_html(get_the_date('d')); ?></strong>
                            <small><?php echo esc_html(get_the_date('M')); ?></small>
                        </span>
                        <span class="notice-main">
                            <span class="notice-title"><?php the_title(); ?></span>
                            <span class="notice-excerpt"><?php echo esc_html(wp_trim_words(get_the_excerpt(), 16)); ?></span>
                        </span>
                    </a>
                </li>
            <?php endwhile; ?>
        </ul>
        </div>
    </section>
    <?php
    wp_reset_postdata();
}
