<?php
/**
 * Rodapé institucional.
 *
 * @package Intranet3C
 */

$privacy_page = get_page_by_path('politica-de-privacidade');
$official_url = get_theme_mod('footer_official_url', 'https://www.trescoracoes.mg.gov.br/');
$footer_notice = get_theme_mod('footer_notice_text', __('Ambiente interno de acesso restrito.', 'intranet'));
$footer_copyright = get_theme_mod('footer_copyright_text', '');
?>

<footer class="footer-moderno ds-footer ds-footer--accent">
    <div class="ds-container container">
        <div class="footer-grid ds-footer__inner">
            <div class="footer-col footer-brand ds-footer__brand">
                <div class="ds-footer__identity">
                    <p class="ds-footer__title"><?php bloginfo('name'); ?></p>
                    <p class="footer-description ds-footer__meta">
                        <?php
                        $description = get_bloginfo('description');
                        echo esc_html($description ? $description : __('Intranet interna da Prefeitura Municipal de Três Corações.', 'intranet'));
                        ?>
                    </p>
                    <a class="footer-official ds-footer__meta" href="<?php echo esc_url($official_url); ?>" target="_blank" rel="noopener noreferrer">
                        <i class="fas fa-globe" aria-hidden="true"></i>
                        <?php esc_html_e('Portal oficial da Prefeitura', 'intranet'); ?>
                    </a>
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

        <div class="footer-bottom ds-footer__bottom">
            <p>
                <?php if (!empty($footer_copyright)) : ?>
                    <?php echo esc_html($footer_copyright); ?>
                <?php else : ?>
                    &copy; <?php echo esc_html(date_i18n('Y')); ?> <?php bloginfo('name'); ?>.
                    <?php esc_html_e('Todos os direitos reservados.', 'intranet'); ?>
                <?php endif; ?>
            </p>
            <?php if (!empty($footer_notice)) : ?>
                <p class="footer-bottom-meta ds-footer__meta">
                    <i class="fas fa-lock" aria-hidden="true"></i>
                    <?php echo esc_html($footer_notice); ?>
                </p>
            <?php endif; ?>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
