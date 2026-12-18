<?php
/**
 * Rodapé institucional.
 *
 * @package Intranet3C
 */

$privacy_page = get_page_by_path('politica-de-privacidade');
?>

<footer class="footer-moderno ds-footer ds-footer--accent">
    <div class="ds-container container">
        <div class="footer-grid ds-footer__inner">
            <div class="footer-col footer-brand ds-footer__brand">
                <span class="ds-footer__logo-wrap">
                    <img class="ds-footer__logo" src="<?php echo esc_url(get_template_directory_uri() . '/design-system/logodti_negativa.png'); ?>" width="3508" height="956" alt="">
                </span>
                <div class="ds-footer__identity">
                    <p class="ds-footer__title"><?php bloginfo('name'); ?></p>
                    <p class="ds-footer__meta"><?php esc_html_e('DTI — Departamento de Tecnologia da Informação', 'intranet'); ?></p>
                </div>
            </div>

            <div class="footer-col ds-footer__links-group">
                <h4 class="ds-overline"><?php esc_html_e('Navegação', 'intranet'); ?></h4>
                <ul class="ds-footer__links-list">
                    <li><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Início', 'intranet'); ?></a></li>
                    <li><a href="<?php echo esc_url(intranet_service_url('servicos')); ?>"><?php esc_html_e('Central de Serviços', 'intranet'); ?></a></li>
                    <li><a href="<?php echo esc_url(intranet_news_url()); ?>"><?php esc_html_e('Notícias', 'intranet'); ?></a></li>
                    <li><a href="<?php echo esc_url(intranet_service_url('calendario')); ?>"><?php esc_html_e('Calendário', 'intranet'); ?></a></li>
                </ul>
            </div>

            <div class="footer-col ds-footer__links-group">
                <h4 class="ds-overline"><?php esc_html_e('Serviços', 'intranet'); ?></h4>
                <ul class="ds-footer__links-list">
                    <li><a href="<?php echo esc_url(intranet_service_url('ramais')); ?>"><?php esc_html_e('Ramais', 'intranet'); ?></a></li>
                    <li><a href="<?php echo esc_url(intranet_service_url('documentos')); ?>"><?php esc_html_e('Documentos', 'intranet'); ?></a></li>
                    <li><a href="<?php echo esc_url(intranet_service_url('helpdesk')); ?>"><?php esc_html_e('Helpdesk', 'intranet'); ?></a></li>
                    <li><a href="<?php echo esc_url(intranet_service_url('assinatura')); ?>"><?php esc_html_e('Assinatura de E-mail', 'intranet'); ?></a></li>
                </ul>
            </div>

            <div class="footer-col ds-footer__links-group">
                <h4 class="ds-overline"><?php esc_html_e('Suporte', 'intranet'); ?></h4>
                <ul class="ds-footer__links-list">
                    <li><a href="<?php echo esc_url(intranet_service_url('helpdesk')); ?>"><?php esc_html_e('Abrir chamado', 'intranet'); ?></a></li>
                    <li><a href="<?php echo esc_url(intranet_service_url('telefones')); ?>"><?php esc_html_e('Linhas Telefônicas', 'intranet'); ?></a></li>
                    <li><a href="<?php echo esc_url(admin_url('profile.php')); ?>"><?php esc_html_e('Meu Perfil', 'intranet'); ?></a></li>
                    <?php if ($privacy_page instanceof WP_Post && 'publish' === $privacy_page->post_status) : ?>
                        <li><a href="<?php echo esc_url(get_permalink($privacy_page)); ?>"><?php esc_html_e('Política de Privacidade', 'intranet'); ?></a></li>
                    <?php endif; ?>
                </ul>

                <?php if (is_active_sidebar('sidebar-footer')) : ?>
                    <div class="footer-widgets">
                        <?php dynamic_sidebar('sidebar-footer'); ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
