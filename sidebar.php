<?php
/**
 * Barra lateral de fallback com atalhos reais.
 *
 * @package Intranet3C
 */
?>
<aside class="sidebar" aria-label="<?php esc_attr_e('Barra lateral', 'intranet'); ?>">
    <div class="container">
        <?php
        if (is_active_sidebar('sidebar-1')) {
            dynamic_sidebar('sidebar-1');
        } else {
            ?>
            <div class="widget intranet-card ds-card">
                <div class="ds-card__header">
                    <div class="ds-card__heading">
                        <h2 class="ds-card__title"><?php esc_html_e('Links úteis', 'intranet'); ?></h2>
                    </div>
                </div>
                <div class="ds-card__body">
                    <ul class="ds-link-list">
                        <li><a href="<?php echo esc_url(intranet_service_url('helpdesk')); ?>"><?php esc_html_e('Helpdesk', 'intranet'); ?></a></li>
                        <li><a href="<?php echo esc_url(intranet_service_url('documentos')); ?>"><?php esc_html_e('Documentos', 'intranet'); ?></a></li>
                        <li><a href="<?php echo esc_url(intranet_service_url('ramais')); ?>"><?php esc_html_e('Ramais', 'intranet'); ?></a></li>
                        <li><a href="<?php echo esc_url(intranet_service_url('calendario')); ?>"><?php esc_html_e('Calendário', 'intranet'); ?></a></li>
                    </ul>
                </div>
            </div>
            <?php
        }
        ?>
    </div>
</aside>
