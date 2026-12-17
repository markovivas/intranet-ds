<?php get_header(); ?>

<main id="main-content" class="page-404-container">
    <div class="ds-container container">
        <section class="error-404 ds-empty ds-card">
            <p class="error-code ds-overline" aria-hidden="true">404</p>
            <div class="ds-empty__icon" aria-hidden="true"><i class="fas fa-compass"></i></div>
            <h1 class="ds-h1 ds-empty__title"><?php esc_html_e('Página não encontrada', 'intranet'); ?></h1>
            <p class="ds-empty__description"><?php esc_html_e('Desculpe, o conteúdo que você está procurando não existe, foi removido ou seu link está incorreto.', 'intranet'); ?></p>
            <div class="error-search ds-empty__actions">
                <?php get_search_form(); ?>
            </div>
            <p class="error-back-action ds-empty__actions">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="btn-primario ds-btn ds-btn--primary">
                    <i class="fas fa-home" aria-hidden="true"></i> <?php esc_html_e('Voltar para o Início', 'intranet'); ?>
                </a>
            </p>
        </section>
    </div>
</main>

<?php get_footer(); ?>
