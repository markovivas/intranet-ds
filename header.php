<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="color-scheme" content="light only">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
  <a class="skip-link sr-only ds-sr-only" href="#main-content"><?php esc_html_e('Pular para o conteúdo principal', 'intranet'); ?></a>

  <!-- Barra Superior de Acessibilidade -->
  <div class="top-bar-acessibilidade">
    <div class="ds-container container top-bar-inner">
      <div class="top-bar-date">
        <i class="far fa-calendar-alt" aria-hidden="true"></i>
        <?php echo esc_html(intranet_get_current_formatted_date()); ?>
      </div>
      <div class="acessibilidade-botoes" style="margin-left: auto;">
        <button type="button" id="toggle-contrast" class="btn-acessibilidade ds-btn ds-btn--ghost ds-btn--sm" aria-pressed="false" title="<?php esc_attr_e('Alternar modo de alto contraste', 'intranet'); ?>">
          <i class="fas fa-adjust" aria-hidden="true"></i>
          <span><?php esc_html_e('Alto Contraste', 'intranet'); ?></span>
        </button>
        <div class="font-resizers ds-btn-group ds-btn-group--joined" role="group" aria-label="<?php esc_attr_e('Ajustar tamanho da fonte', 'intranet'); ?>">
          <button type="button" id="font-decrease" class="btn-font-resizer ds-btn ds-btn--ghost ds-btn--sm" title="<?php esc_attr_e('Diminuir tamanho da fonte', 'intranet'); ?>">A-</button>
          <button type="button" id="font-reset" class="btn-font-resizer ds-btn ds-btn--ghost ds-btn--sm" title="<?php esc_attr_e('Tamanho de fonte padrão', 'intranet'); ?>">A</button>
          <button type="button" id="font-increase" class="btn-font-resizer ds-btn ds-btn--ghost ds-btn--sm" title="<?php esc_attr_e('Aumentar tamanho da fonte', 'intranet'); ?>">A+</button>
        </div>
      </div>
    </div>
  </div>

  <header class="header-moderno">
    <div class="ds-container container header-container">
      <div class="logo-container">
        <a href="<?php echo esc_url(home_url('/')); ?>">
          <?php if (file_exists(get_template_directory() . '/assets/images/logo.png')): ?>
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo.png" alt="<?php echo esc_attr(get_bloginfo('name')); ?>">
          <?php else: ?>
            <span class="ds-h3 site-title-text"><?php bloginfo('name'); ?></span>
          <?php endif; ?>
        </a>
      </div>
      
      <nav id="site-navigation" class="nav-principal ds-nav" aria-label="<?php esc_attr_e('Navegação principal', 'intranet'); ?>">
        <?php
          wp_nav_menu(array(
            'theme_location' => 'menu-principal',
            'container'      => false,
            'items_wrap'     => '<ul id="primary-menu" class="menu-items ds-nav__list">%3$s</ul>'
          ));
        ?>
      </nav>

      <button class="menu-toggle ds-btn ds-btn--ghost ds-btn--icon" aria-controls="mobile-drawer" aria-expanded="false" aria-label="<?php esc_attr_e('Abrir menu de navegação', 'intranet'); ?>">
        <i class="fas fa-bars" aria-hidden="true"></i>
      </button>
      
      <div class="user-menu">
        <?php if (is_user_logged_in()) :
          $current_user = wp_get_current_user();
          $avatar_url = get_user_meta($current_user->ID, 'custom_avatar', true);
          if (empty($avatar_url)) {
            $avatar_url = get_user_meta($current_user->ID, 'intranet_profile_photo', true);
          }
          if (empty($avatar_url)) {
            $avatar_url = get_avatar_url($current_user->ID, array('size' => 64));
          }
          $first_name = !empty($current_user->first_name) ? $current_user->first_name : $current_user->display_name;
        ?>
          <a href="<?php echo esc_url(admin_url('profile.php')); ?>" class="user-profile-link" title="<?php esc_attr_e('Meu Perfil', 'intranet'); ?>" aria-label="<?php esc_attr_e('Meu Perfil', 'intranet'); ?>">
            <span class="user-avatar" style="background-image: url('<?php echo esc_url($avatar_url); ?>')">
              <span class="status-indicator" title="<?php esc_attr_e('Conectado', 'intranet'); ?>"></span>
            </span>
          </a>
        <?php else : ?>
          <a href="<?php echo esc_url(wp_login_url()); ?>" class="user-profile-link ds-btn ds-btn--primary ds-btn--sm" title="<?php esc_attr_e('Acessar Intranet', 'intranet'); ?>" aria-label="<?php esc_attr_e('Acessar Intranet', 'intranet'); ?>">
            <span class="user-avatar" style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/avatar-default.png')"></span>
          </a>
        <?php endif; ?>
      </div>
    </div>
  </header>

  <!-- Busca rápida (Ctrl/Cmd+K) -->
  <div id="spotlight-search-modal" class="spotlight-modal" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e('Busca rápida', 'intranet'); ?>" aria-hidden="true">
    <div class="spotlight-dialog">
      <div class="spotlight-header">
        <form class="spotlight-form" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
          <i class="fas fa-search" aria-hidden="true"></i>
          <input type="search" id="spotlight-search-input" class="spotlight-input" name="s" placeholder="<?php esc_attr_e('Buscar notícias, serviços e documentos...', 'intranet'); ?>" autocomplete="off" aria-label="<?php esc_attr_e('Buscar na intranet', 'intranet'); ?>">
          <button type="submit" class="ds-btn ds-btn--primary ds-btn--sm"><?php esc_html_e('Buscar', 'intranet'); ?></button>
        </form>
        <button type="button" id="close-spotlight-search" class="spotlight-close" aria-label="<?php esc_attr_e('Fechar busca', 'intranet'); ?>">
          <i class="fas fa-times" aria-hidden="true"></i>
        </button>
      </div>
      <div class="spotlight-quick-links">
        <button type="button" class="spotlight-pill" data-search-term="serviços"><?php esc_html_e('Serviços', 'intranet'); ?></button>
        <button type="button" class="spotlight-pill" data-search-term="documentos"><?php esc_html_e('Documentos', 'intranet'); ?></button>
        <button type="button" class="spotlight-pill" data-search-term="ramais"><?php esc_html_e('Ramais', 'intranet'); ?></button>
        <button type="button" class="spotlight-pill" data-search-term="calendário"><?php esc_html_e('Calendário', 'intranet'); ?></button>
      </div>
      <div id="spotlight-search-results" class="spotlight-results" hidden></div>
      <div class="spotlight-footer">
        <span><kbd>Enter</kbd> <?php esc_html_e('para buscar', 'intranet'); ?></span>
        <span><kbd>Esc</kbd> <?php esc_html_e('para fechar', 'intranet'); ?></span>
      </div>
    </div>
  </div>

  <!-- Drawer Mobile Off-Canvas -->
  <div id="drawer-backdrop" class="drawer-backdrop" aria-hidden="true"></div>
  <aside id="mobile-drawer" class="mobile-drawer" aria-label="<?php esc_attr_e('Navegação Mobile', 'intranet'); ?>" aria-hidden="true">
    <div class="drawer-header">
      <span class="drawer-title"><?php esc_html_e('Navegação da Intranet', 'intranet'); ?></span>
      <button type="button" id="close-mobile-drawer" class="drawer-close ds-btn ds-btn--ghost ds-btn--icon" aria-label="<?php esc_attr_e('Fechar menu', 'intranet'); ?>">
        <i class="fas fa-times" aria-hidden="true"></i>
      </button>
    </div>
    <div class="drawer-body">
      <?php if (is_user_logged_in()) :
        $drawer_user = wp_get_current_user();
        $drawer_avatar = get_user_meta($drawer_user->ID, 'custom_avatar', true);
        if (empty($drawer_avatar)) {
          $drawer_avatar = get_user_meta($drawer_user->ID, 'intranet_profile_photo', true);
        }
        if (empty($drawer_avatar)) {
          $drawer_avatar = get_avatar_url($drawer_user->ID, array('size' => 80));
        }
      ?>
        <div class="drawer-user-card">
          <span class="user-avatar" style="background-image: url('<?php echo esc_url($drawer_avatar); ?>')"></span>
          <div class="drawer-user-info">
            <strong><?php echo esc_html($drawer_user->display_name); ?></strong>
            <small><?php echo esc_html($drawer_user->user_email); ?></small>
          </div>
        </div>
      <?php endif; ?>

      <nav class="drawer-nav" aria-label="<?php esc_attr_e('Menu principal mobile', 'intranet'); ?>">
        <h4 class="drawer-section-title ds-overline"><?php esc_html_e('Menu Principal', 'intranet'); ?></h4>
        <?php
          wp_nav_menu(array(
            'theme_location' => 'menu-principal',
            'container'      => false,
            'items_wrap'     => '<ul class="drawer-menu-items">%3$s</ul>'
          ));
        ?>
      </nav>

      <div class="drawer-shortcuts">
        <h4 class="drawer-section-title ds-overline"><?php esc_html_e('Serviços Mais Acessados', 'intranet'); ?></h4>
        <ul class="drawer-shortcuts-list">
          <li><a href="<?php echo esc_url(site_url('/ramais')); ?>"><i class="fas fa-phone-alt" aria-hidden="true"></i> <?php esc_html_e('Ramais', 'intranet'); ?></a></li>
          <li><a href="<?php echo esc_url(site_url('/calendario')); ?>"><i class="fas fa-calendar-alt" aria-hidden="true"></i> <?php esc_html_e('Calendário', 'intranet'); ?></a></li>
          <li><a href="<?php echo esc_url(site_url('/documentos')); ?>"><i class="fas fa-file-alt" aria-hidden="true"></i> <?php esc_html_e('Documentos', 'intranet'); ?></a></li>
          <li><a href="<?php echo esc_url(site_url('/assinatura')); ?>"><i class="fas fa-envelope" aria-hidden="true"></i> <?php esc_html_e('Assinatura de Email', 'intranet'); ?></a></li>
          <li><a href="<?php echo esc_url(admin_url('profile.php')); ?>"><i class="fas fa-user-circle" aria-hidden="true"></i> <?php esc_html_e('Meu Perfil', 'intranet'); ?></a></li>
        </ul>
      </div>
    </div>
  </aside>
