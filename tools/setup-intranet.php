<?php
/**
 * Instalador de conteúdo da Intranet.
 *
 * Executa via linha de comando, dentro do container:
 *
 *   docker exec wordpress_app php /var/www/html/wp-content/themes/intranet-3c/tools/setup-intranet.php
 *
 * O script é idempotente: pode ser executado novamente sem duplicar páginas,
 * menus ou categorias. Ele NÃO apaga conteúdo existente fora do que gerencia.
 *
 * @package Intranet3C
 */

if ('cli' !== PHP_SAPI) {
    exit('Este script só pode ser executado via linha de comando.');
}

$wp_load = dirname(__FILE__, 5) . '/wp-load.php';

if (!file_exists($wp_load)) {
    fwrite(STDERR, "Não foi possível localizar o wp-load.php em {$wp_load}\n");
    exit(1);
}

require_once $wp_load;

wp_set_current_user(1);

$report = array();

/**
 * Cria ou atualiza uma página gerenciada pelo instalador.
 *
 * @param string $slug     Slug da página.
 * @param string $title    Título.
 * @param string $content  Conteúdo.
 * @param string $excerpt  Resumo.
 * @param string $template Template de página.
 * @return int ID da página.
 */
function intranet_setup_page($slug, $title, $content, $excerpt = '', $template = '') {
    $existing = get_page_by_path($slug);
    $managed  = $existing ? (bool) get_post_meta($existing->ID, '_intranet_managed', true) : true;

    $data = array(
        'post_title'   => $title,
        'post_name'    => $slug,
        'post_content' => wp_slash($content),
        'post_excerpt' => $excerpt,
        'post_status'  => 'publish',
        'post_type'    => 'page',
    );

    if ($existing instanceof WP_Post) {
        // Só sobrescreve conteúdo de páginas criadas por este instalador.
        if (!$managed && !empty(trim($existing->post_content))) {
            unset($data['post_content']);
        }
        $data['ID'] = $existing->ID;
        $page_id = wp_update_post($data, true);
    } else {
        $page_id = wp_insert_post($data, true);
    }

    if (is_wp_error($page_id)) {
        return 0;
    }

    update_post_meta($page_id, '_intranet_managed', 1);
    update_post_meta($page_id, '_intranet_service_slug', $slug);

    if (!empty($template)) {
        update_post_meta($page_id, '_wp_page_template', $template);
    }

    return (int) $page_id;
}

/* -------------------------------------------------------------------------
 * 1. Configurações gerais
 * ---------------------------------------------------------------------- */

update_option('timezone_string', 'America/Sao_Paulo');
update_option('date_format', 'd/m/Y');
update_option('time_format', 'H:i');
update_option('start_of_week', 0);
update_option('permalink_structure', '/%postname%/');

if (!get_option('blogdescription')) {
    update_option('blogdescription', 'Intranet Municipal de Três Corações');
}

$report[] = 'Configurações gerais e permalinks aplicados.';

/* -------------------------------------------------------------------------
 * 2. Páginas de serviço
 * ---------------------------------------------------------------------- */

$pages = array(
    'servicos' => array(
        'title'    => 'Central de Serviços',
        'content'  => '[intranet_servicos]',
        'excerpt'  => 'Reúna em um só lugar os serviços, sistemas e canais de atendimento da intranet.',
    ),
    'ramais' => array(
        'title'    => 'Ramais',
        'content'  => '[lista_ramais]',
        'excerpt'  => 'Consulte os ramais telefônicos por secretaria, setor ou responsável.',
    ),
    'documentos' => array(
        'title'    => 'Documentos',
        'content'  => '[simple_file_list]',
        'excerpt'  => 'Acesse leis, decretos, formulários e arquivos institucionais.',
    ),
    'calendario' => array(
        'title'    => 'Calendário',
        'content'  => '[eventos-completo]',
        'excerpt'  => 'Acompanhe eventos, prazos e agendas da administração municipal.',
    ),
    'helpdesk' => array(
        'title'    => 'Helpdesk',
        'content'  => "[ticket_form]\n\n[my_tickets]",
        'excerpt'  => 'Abra e acompanhe chamados de suporte junto à equipe de TI.',
    ),
    'assinatura' => array(
        'title'    => 'Assinatura de E-mail',
        'content'  => '[assinatura_email_form]',
        'excerpt'  => 'Gere a assinatura institucional padronizada da sua secretaria.',
    ),
    'telefones' => array(
        'title'    => 'Linhas Telefônicas',
        'content'  => '[formulario_linha_telefonica]',
        'excerpt'  => 'Solicite cadastro, atualização, transferência ou cancelamento de linhas.',
    ),
    'patrimonios' => array(
        'title'    => 'Patrimônios',
        'content'  => "[patrimonio_form]\n\n[patrimonio_requests]",
        'excerpt'  => 'Solicite e acompanhe transferências de bens patrimoniais.',
    ),
    'adocao' => array(
        'title'    => 'Adoção de Pets',
        'content'  => '[adocao_pets]',
        'excerpt'  => 'Conheça os animais disponíveis para adoção responsável.',
    ),
    'autoridades' => array(
        'title'    => 'Autoridades Municipais',
        'content'  => '[lista_autoridades_municipais]',
        'excerpt'  => 'Consulte a lista oficial de autoridades, cargos e instituições.',
    ),
    'transporte' => array(
        'title'    => 'Recarga do Transporte',
        'content'  => '[calendario_recarga_completo]',
        'excerpt'  => 'Confira o calendário de recarga do transporte coletivo.',
    ),
    'coleta-seletiva' => array(
        'title'    => 'Coleta Seletiva',
        'content'  => '[cidadelimpa]',
        'excerpt'  => 'Consulte horários de coleta urbana, rural, seletiva e ecopontos.',
    ),
    'noticias' => array(
        'title'    => 'Notícias',
        'content'  => '',
        'excerpt'  => 'Acompanhe as publicações e comunicados internos da administração.',
        'template' => 'all-news.php',
    ),
);

$page_ids = array();

foreach ($pages as $slug => $page) {
    $page_ids[$slug] = intranet_setup_page(
        $slug,
        $page['title'],
        $page['content'],
        $page['excerpt'],
        isset($page['template']) ? $page['template'] : ''
    );
}

$report[] = sprintf('%d páginas de serviço criadas/atualizadas.', count($page_ids));

/* -------------------------------------------------------------------------
 * 3. Categoria de avisos + post de boas-vindas
 * ---------------------------------------------------------------------- */

$avisos = term_exists('avisos', 'category');

if (!$avisos) {
    $avisos = wp_insert_term('Avisos', 'category', array('slug' => 'avisos'));
}

$avisos_id = is_array($avisos) ? (int) $avisos['term_id'] : (int) $avisos;

$welcome = get_page_by_path('bem-vindo-a-nova-intranet', OBJECT, 'post');

if (!$welcome) {
    $welcome_content = '<p>Seja bem-vindo(a) à nova intranet da Prefeitura Municipal de Três Corações. Este é o ponto único de acesso aos serviços internos, documentos, calendário, ramais e canais de atendimento.</p>'
        . '<p>Use o menu <strong>Serviços</strong> ou a busca rápida (<kbd>Ctrl</kbd> + <kbd>K</kbd>) para encontrar o que precisa. Em caso de dúvidas de TI, abra um chamado na página do <strong>Helpdesk</strong>.</p>'
        . '<p>Este ambiente é de acesso restrito aos servidores municipais.</p>';

    $welcome_id = wp_insert_post(array(
        'post_title'    => 'Bem-vindo à nova Intranet',
        'post_name'     => 'bem-vindo-a-nova-intranet',
        'post_content'  => wp_slash($welcome_content),
        'post_excerpt'  => 'Conheça a nova central de serviços da intranet municipal e saiba por onde começar.',
        'post_status'   => 'publish',
        'post_type'     => 'post',
        'post_category' => array($avisos_id),
        'post_author'   => 1,
    ), true);

    if (!is_wp_error($welcome_id)) {
        update_post_meta($welcome_id, '_intranet_managed', 1);
        $report[] = 'Post de boas-vindas criado na categoria Avisos.';
    }
} else {
    $report[] = 'Post de boas-vindas já existente.';
}

/* -------------------------------------------------------------------------
 * 4. Menu principal
 * ---------------------------------------------------------------------- */

$menu_name = 'Menu Principal';
$menu      = wp_get_nav_menu_object($menu_name);

if ($menu) {
    $menu_id = (int) $menu->term_id;

    // Remove apenas os itens do menu que este instalador gerencia.
    $items = wp_get_nav_menu_items($menu_id);

    if ($items) {
        foreach ($items as $item) {
            if (get_post_meta($item->ID, '_intranet_managed', true)) {
                wp_delete_post($item->ID, true);
            }
        }
    }
} else {
    $menu_id = wp_create_nav_menu($menu_name);
}

if (!is_wp_error($menu_id) && $menu_id) {
    $menu_item_ids = array();
    $position      = 0;

    $add_item = function ($args, $parent = 0) use ($menu_id, &$position) {
        $defaults = array(
            'menu-item-status'    => 'publish',
            'menu-item-parent-id' => $parent,
            'menu-item-position'  => ++$position,
        );

        $item_id = wp_update_nav_menu_item($menu_id, 0, array_merge($defaults, $args));

        if (!is_wp_error($item_id)) {
            update_post_meta($item_id, '_intranet_managed', 1);
            return (int) $item_id;
        }

        return 0;
    };

    $menu_item_ids['inicio'] = $add_item(array(
        'menu-item-title'  => 'Início',
        'menu-item-url'    => home_url('/'),
        'menu-item-type'   => 'custom',
    ));

    $menu_item_ids['servicos'] = $add_item(array(
        'menu-item-title'     => 'Serviços',
        'menu-item-object'    => 'page',
        'menu-item-object-id' => $page_ids['servicos'],
        'menu-item-type'      => 'post_type',
    ));

    $menu_item_ids['noticias'] = $add_item(array(
        'menu-item-title'     => 'Notícias',
        'menu-item-object'    => 'page',
        'menu-item-object-id' => $page_ids['noticias'],
        'menu-item-type'      => 'post_type',
    ));

    $menu_item_ids['calendario'] = $add_item(array(
        'menu-item-title'     => 'Calendário',
        'menu-item-object'    => 'page',
        'menu-item-object-id' => $page_ids['calendario'],
        'menu-item-type'      => 'post_type',
    ));

    $menu_item_ids['documentos'] = $add_item(array(
        'menu-item-title'     => 'Documentos',
        'menu-item-object'    => 'page',
        'menu-item-object-id' => $page_ids['documentos'],
        'menu-item-type'      => 'post_type',
    ));

    $menu_item_ids['helpdesk'] = $add_item(array(
        'menu-item-title'     => 'Helpdesk',
        'menu-item-object'    => 'page',
        'menu-item-object-id' => $page_ids['helpdesk'],
        'menu-item-type'      => 'post_type',
    ));

    $submenu = array('ramais', 'documentos', 'calendario', 'helpdesk', 'assinatura', 'telefones', 'patrimonios', 'adocao', 'autoridades', 'transporte', 'coleta-seletiva');

    foreach ($submenu as $slug) {
        if (empty($page_ids[$slug])) {
            continue;
        }

        $add_item(array(
            'menu-item-title'     => $pages[$slug]['title'],
            'menu-item-object'    => 'page',
            'menu-item-object-id' => $page_ids[$slug],
            'menu-item-type'      => 'post_type',
        ), $menu_item_ids['servicos']);
    }

    $locations = get_theme_mod('nav_menu_locations', array());

    if (!is_array($locations)) {
        $locations = array();
    }

    $locations['menu-principal'] = (int) $menu_id;
    set_theme_mod('nav_menu_locations', $locations);

    $report[] = 'Menu principal criado com ' . ($position) . ' itens.';
}

/* -------------------------------------------------------------------------
 * 5. Atalhos da home
 * ---------------------------------------------------------------------- */

$atalhos = array();
$featured = array('ramais', 'documentos', 'calendario', 'helpdesk', 'assinatura', 'patrimonios', 'transporte', 'coleta-seletiva');

foreach ($featured as $slug) {
    $service = intranet_get_service($slug);

    if (!$service) {
        continue;
    }

    if (!intranet_service_page_exists($slug)) {
        continue;
    }

    $atalhos[] = array(
        'label' => $service['label'],
        'url'   => intranet_service_url($slug),
        'icon'  => $service['icon'],
        'color' => $service['color'],
    );
}

$atalhos[] = array(
    'label' => 'Contracheque',
    'url'   => 'https://servicos.cloud.el.com.br/mg-trescoracoes-pm/portal/',
    'icon'  => 'fa-solid fa-circle-dollar-to-slot',
    'color' => '#FF9800',
);

$atalhos[] = array(
    'label' => 'WebMail',
    'url'   => 'https://webmail.trescoracoes.mg.gov.br',
    'icon'  => 'fas fa-envelope',
    'color' => '#FF5722',
);

$atalhos[] = array(
    'label' => 'Site Oficial',
    'url'   => 'https://www.trescoracoes.mg.gov.br/',
    'icon'  => 'fa-solid fa-globe',
    'color' => '#3F51B5',
);

set_theme_mod('atalhos_data', wp_json_encode($atalhos));
$report[] = sprintf('%d atalhos configurados na home.', count($atalhos));

/* -------------------------------------------------------------------------
 * 6. Usuário temporário de teste
 * ---------------------------------------------------------------------- */

$test_user  = 'intranet.teste';
$test_pass  = 'Teste@Intranet2026';
$test_email = 'intranet.teste@trescoracoes.mg.gov.br';

$user = get_user_by('login', $test_user);

if ($user) {
    wp_set_password($test_pass, $user->ID);
    $user->set_role('administrator');
    $report[] = 'Usuário de teste já existia: senha redefinida.';
} else {
    $user_id = wp_create_user($test_user, $test_pass, $test_email);

    if (!is_wp_error($user_id)) {
        $new_user = new WP_User($user_id);
        $new_user->set_role('administrator');
        update_user_meta($user_id, 'first_name', 'Teste');
        update_user_meta($user_id, 'last_name', 'Intranet');
        $report[] = 'Usuário de teste criado.';
    } else {
        $report[] = 'ERRO ao criar usuário de teste: ' . $user_id->get_error_message();
    }
}

/* -------------------------------------------------------------------------
 * 7. Regras de permalink
 * ---------------------------------------------------------------------- */

flush_rewrite_rules(true);

$report[] = 'Regras de permalink atualizadas.';

/* -------------------------------------------------------------------------
 * Relatório
 * ---------------------------------------------------------------------- */

echo "\n=== INSTALAÇÃO DA INTRANET ===\n\n";

foreach ($report as $line) {
    echo '- ' . $line . "\n";
}

echo "\nPáginas:\n";

foreach ($page_ids as $slug => $id) {
    if ($id) {
        echo sprintf("  /%s/  ->  %s\n", $slug, get_permalink($id));
    }
}

echo "\nAcesso de teste:\n";
echo "  URL:   " . wp_login_url() . "\n";
echo "  Login: {$test_user}\n";
echo "  Senha: {$test_pass}\n\n";
