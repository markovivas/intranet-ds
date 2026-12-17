<?php
/**
 * Intranet Institucional - Design System
 *
 * Tema WordPress para intranet corporativa, baseado em Design System próprio.
 *
 * @package IntranetDS
 * @author  Marco Antonio Vivas
 * @link    https://marcovivas.com/
 */

if (!defined('ABSPATH')) {
    exit;
}

// 1. Configurações essenciais, suporte a temas, menus, sidebars e scripts/estilos
require_once get_template_directory() . '/inc/setup.php';

// 2. Funções utilitárias (Breadcrumbs, tempo de leitura, helpers de cores)
require_once get_template_directory() . '/inc/helpers.php';

// 3. Módulo de Atalhos Rápidos
require_once get_template_directory() . '/inc/atalhos.php';

// 4. Módulo de Previsão do Tempo (Open-Meteo API com cache Transients)
require_once get_template_directory() . '/inc/weather.php';

// 5. Módulo do Banner de Próximo Pagamento
require_once get_template_directory() . '/inc/payment.php';

// 6. Custom Post Type e Meta Boxes: Métricas Importantes
require_once get_template_directory() . '/inc/cpt-metricas.php';

// 7. Controle de acesso, segurança, tela de login personalizada e perfil do servidor
require_once get_template_directory() . '/inc/auth-profile.php';

// 8. Configurações e controles do Personalizador (Customizer)
require_once get_template_directory() . '/inc/customizer.php';

// 9. Catálogo de serviços integrado aos plugins
require_once get_template_directory() . '/inc/services.php';

// 10. Componentes do painel do servidor (tickets, documentos, avisos)
require_once get_template_directory() . '/inc/dashboard.php';

// 11. Personalização do cabeçalho (hero) de páginas
require_once get_template_directory() . '/inc/page-hero.php';
