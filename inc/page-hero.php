<?php
/**
 * Personalização do cabeçalho (hero) de páginas.
 *
 * Permite personalizar por página: ícone, eyebrow, descrição, variante e ocultação.
 *
 * @package IntranetDS
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Campos suportados pelo hero de página.
 */
function intranet_page_hero_fields() {
    return array(
        '_intranet_hero_icon' => array(
            'label'       => __('Ícone (Font Awesome)', 'intranet'),
            'description' => __('Classe do ícone, ex.: fas fa-th-large. Deixe vazio para usar o padrão.', 'intranet'),
            'type'        => 'text',
        ),
        '_intranet_hero_eyebrow' => array(
            'label'       => __('Eyebrow (texto acima do título)', 'intranet'),
            'description' => __('Texto curto exibido acima do título. Opcional.', 'intranet'),
            'type'        => 'text',
        ),
        '_intranet_hero_description' => array(
            'label'       => __('Descrição do cabeçalho', 'intranet'),
            'description' => __('Substitui o resumo/descrição padrão da página.', 'intranet'),
            'type'        => 'textarea',
        ),
        '_intranet_hero_variant' => array(
            'label'       => __('Variante do cabeçalho', 'intranet'),
            'description' => __('Aparência visual do hero.', 'intranet'),
            'type'        => 'select',
            'options'     => array(
                ''        => __('Padrão', 'intranet'),
                'simple'  => __('Simples (título menor)', 'intranet'),
                'compact' => __('Compacto (menos espaçamento)', 'intranet'),
                'plain'   => __('Plano (sem faixa de fundo)', 'intranet'),
            ),
        ),
        '_intranet_hero_hide' => array(
            'label'       => __('Ocultar cabeçalho', 'intranet'),
            'description' => __('Oculta o hero desta página.', 'intranet'),
            'type'        => 'checkbox',
        ),
    );
}

/**
 * Registra meta fields (REST/editor) para personalização do hero por página.
 */
function intranet_register_page_hero_meta() {
    $fields = intranet_page_hero_fields();

    foreach ($fields as $key => $field) {
        $type = $field['type'] === 'checkbox' ? 'boolean' : 'string';

        register_post_meta('page', $key, array(
            'type'              => $type,
            'single'            => true,
            'show_in_rest'      => true,
            'sanitize_callback' => function ($value) use ($field) {
                if ($field['type'] === 'checkbox') {
                    return $value ? '1' : '';
                }
                if ($field['type'] === 'select') {
                    $allowed = array_keys($field['options']);
                    return in_array($value, $allowed, true) ? $value : '';
                }
                if ($field['type'] === 'textarea') {
                    return sanitize_textarea_field($value);
                }
                return sanitize_text_field($value);
            },
            'auth_callback'     => function () {
                return current_user_can('edit_pages');
            },
        ));
    }
}
add_action('init', 'intranet_register_page_hero_meta');

/**
 * Registra meta box do hero.
 */
function intranet_page_hero_meta_box() {
    add_meta_box(
        'intranet-page-hero',
        __('Cabeçalho da página (Hero)', 'intranet'),
        'intranet_page_hero_meta_box_render',
        'page',
        'side',
        'default'
    );
}
add_action('add_meta_boxes', 'intranet_page_hero_meta_box');

/**
 * URL do catálogo completo de ícones Font Awesome (free) para o picker.
 */
function intranet_page_hero_icon_catalog_url() {
    return get_template_directory_uri() . '/assets/js/fa-icons.json';
}

/**
 * Renderiza o meta box.
 */
function intranet_page_hero_meta_box_render($post) {
    wp_nonce_field('intranet_page_hero_save', 'intranet_page_hero_nonce');

    $fields = intranet_page_hero_fields();

    echo '<p class="description" style="margin-bottom:10px;">' . esc_html__('Personalize o cabeçalho (hero) desta página. Campos vazios usam o padrão do tema.', 'intranet') . '</p>';

    foreach ($fields as $key => $field) {
        $value = get_post_meta($post->ID, $key, true);
        $id    = esc_attr($key);
        $name  = esc_attr($key);

        echo '<div style="margin-bottom:12px;">';
        echo '<label for="' . $id . '" style="display:block;font-weight:600;margin-bottom:4px;">' . esc_html($field['label']) . '</label>';

        if ($key === '_intranet_hero_icon') {
            $current     = esc_attr((string) $value);
            $catalog_url = esc_url(intranet_page_hero_icon_catalog_url());
            echo '<div class="intranet-icon-picker" data-target="' . $id . '" data-catalog-url="' . $catalog_url . '">';
            echo '  <div style="display:flex;gap:8px;align-items:center;margin-bottom:8px;">';
            echo '    <span class="intranet-icon-picker__preview" style="width:36px;height:36px;display:inline-grid;place-items:center;border:1px solid #ccd0d4;border-radius:6px;background:#f6f7f7;font-size:16px;flex:0 0 auto;">';
            if (!empty($value)) {
                echo '<i class="' . esc_attr((string) $value) . '" aria-hidden="true"></i>';
            } else {
                echo '<span style="color:#999;">—</span>';
            }
            echo '    </span>';
            echo '    <input type="text" id="' . $id . '" name="' . $name . '" value="' . $current . '" style="width:100%;" placeholder="fas fa-th-large" autocomplete="off" />';
            echo '  </div>';
            echo '  <div style="display:flex;gap:6px;align-items:center;margin-bottom:8px;flex-wrap:wrap;">';
            echo '    <button type="button" class="button intranet-icon-picker__toggle">' . esc_html__('Escolher ícone', 'intranet') . '</button>';
            echo '    <button type="button" class="button intranet-icon-picker__clear">' . esc_html__('Limpar', 'intranet') . '</button>';
            echo '    <span class="intranet-icon-picker__count description" style="margin-left:auto;"></span>';
            echo '  </div>';
            echo '  <div class="intranet-icon-picker__panel" style="display:none;border:1px solid #ccd0d4;border-radius:6px;padding:8px;background:#fff;">';
            echo '    <input type="search" class="intranet-icon-picker__search" placeholder="' . esc_attr__('Buscar ícone (ex.: user, building, file)...', 'intranet') . '" style="width:100%;margin-bottom:8px;" />';
            echo '    <div class="intranet-icon-picker__status description" style="margin-bottom:8px;">' . esc_html__('Carregando catálogo...', 'intranet') . '</div>';
            echo '    <div class="intranet-icon-picker__grid" style="display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:6px;max-height:280px;overflow:auto;padding-right:2px;"></div>';
            echo '    <button type="button" class="button intranet-icon-picker__more" style="display:none;margin-top:8px;width:100%;">' . esc_html__('Carregar mais', 'intranet') . '</button>';
            echo '  </div>';
            echo '</div>';

        } elseif ($field['type'] === 'textarea') {
            echo '<textarea id="' . $id . '" name="' . $name . '" rows="3" style="width:100%;">' . esc_textarea((string) $value) . '</textarea>';
        } elseif ($field['type'] === 'select') {
            echo '<select id="' . $id . '" name="' . $name . '" style="width:100%;">';
            foreach ($field['options'] as $opt_value => $opt_label) {
                echo '<option value="' . esc_attr($opt_value) . '" ' . selected((string) $value, (string) $opt_value, false) . '>' . esc_html($opt_label) . '</option>';
            }
            echo '</select>';
        } elseif ($field['type'] === 'checkbox') {
            echo '<label style="font-weight:400;">';
            echo '<input type="checkbox" id="' . $id . '" name="' . $name . '" value="1" ' . checked((string) $value, '1', false) . ' /> ';
            echo esc_html($field['description']);
            echo '</label>';
        } else {
            echo '<input type="text" id="' . $id . '" name="' . $name . '" value="' . esc_attr((string) $value) . '" style="width:100%;" />';
        }

        if ($field['type'] !== 'checkbox' && !empty($field['description'])) {
            echo '<span class="description" style="display:block;margin-top:4px;">' . esc_html($field['description']) . '</span>';
        }

        echo '</div>';
    }

    ?>
    <script>
    (function () {
        var catalogCache = null;
        var catalogPromise = null;

        function loadCatalog(url) {
            if (catalogCache) return Promise.resolve(catalogCache);
            if (catalogPromise) return catalogPromise;
            catalogPromise = fetch(url, { credentials: 'same-origin' })
                .then(function (r) { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
                .then(function (list) { catalogCache = Array.isArray(list) ? list : []; return catalogCache; })
                .catch(function (err) { catalogPromise = null; throw err; });
            return catalogPromise;
        }

        document.querySelectorAll('.intranet-icon-picker').forEach(function (picker) {
            var input = picker.querySelector('input[name="_intranet_hero_icon"]');
            var preview = picker.querySelector('.intranet-icon-picker__preview');
            var toggle = picker.querySelector('.intranet-icon-picker__toggle');
            var clear = picker.querySelector('.intranet-icon-picker__clear');
            var panel = picker.querySelector('.intranet-icon-picker__panel');
            var search = picker.querySelector('.intranet-icon-picker__search');
            var grid = picker.querySelector('.intranet-icon-picker__grid');
            var status = picker.querySelector('.intranet-icon-picker__status');
            var more = picker.querySelector('.intranet-icon-picker__more');
            var count = picker.querySelector('.intranet-icon-picker__count');
            var catalogUrl = picker.getAttribute('data-catalog-url') || '';
            var allIcons = null;
            var filtered = [];
            var rendered = 0;
            var pageSize = 120;

            function escClass(val) {
                return (val || '').replace(/[^a-z0-9\-\s]/gi, '');
            }

            function syncPreview() {
                var val = (input.value || '').trim();
                preview.innerHTML = val ? '<i class="' + escClass(val) + '" aria-hidden="true"></i>' : '<span style="color:#999;">—</span>';
                grid.querySelectorAll('.intranet-icon-picker__option').forEach(function (btn) {
                    var active = btn.getAttribute('data-icon') === val;
                    btn.style.borderColor = active ? '#2271b1' : '#dcdcde';
                    btn.style.background = active ? '#f0f6fc' : '#fff';
                });
            }

            function render(reset) {
                if (reset) { grid.innerHTML = ''; rendered = 0; }
                var val = (input.value || '').trim();
                var slice = filtered.slice(rendered, rendered + pageSize);
                slice.forEach(function (icon) {
                    var btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'intranet-icon-picker__option';
                    btn.setAttribute('data-icon', icon);
                    btn.title = icon;
                    var active = icon === val;
                    btn.style.cssText = 'height:36px;display:inline-grid;place-items:center;border:1px solid ' + (active ? '#2271b1' : '#dcdcde') + ';border-radius:6px;background:' + (active ? '#f0f6fc' : '#fff') + ';cursor:pointer;color:#1d2327;padding:0;';
                    btn.innerHTML = '<i class="' + escClass(icon) + '" aria-hidden="true"></i>';
                    btn.addEventListener('click', function () {
                        input.value = icon;
                        syncPreview();
                    });
                    grid.appendChild(btn);
                });
                rendered += slice.length;
                var q = (search.value || '').trim();
                status.textContent = filtered.length ? (filtered.length + ' ícone(s)' + (q ? ' para "' + q + '"' : ' no catálogo')) : 'Nenhum ícone encontrado.';
                count.textContent = allIcons ? (allIcons.length + ' ícones') : '';
                more.style.display = rendered < filtered.length ? 'block' : 'none';
            }

            function applyFilter() {
                var q = (search.value || '').toLowerCase().trim();
                var source = allIcons || [];
                if (!q) {
                    filtered = source.slice();
                } else {
                    var terms = q.split(/\s+/).filter(Boolean);
                    filtered = source.filter(function (icon) {
                        var hay = icon.toLowerCase();
                        return terms.every(function (t) { return hay.indexOf(t) !== -1; });
                    });
                }
                render(true);
            }

            function ensureCatalog() {
                if (allIcons) { applyFilter(); return; }
                status.textContent = 'Carregando catálogo...';
                loadCatalog(catalogUrl).then(function (list) {
                    allIcons = list;
                    applyFilter();
                }).catch(function () {
                    status.textContent = 'Não foi possível carregar o catálogo. Você ainda pode digitar a classe manualmente.';
                });
            }

            toggle.addEventListener('click', function () {
                var open = panel.style.display === 'none';
                panel.style.display = open ? 'block' : 'none';
                if (open) { ensureCatalog(); search.focus(); }
            });
            clear.addEventListener('click', function () {
                input.value = '';
                syncPreview();
            });
            input.addEventListener('input', syncPreview);
            search.addEventListener('input', applyFilter);
            more.addEventListener('click', function () { render(false); });

            syncPreview();
        });
    })();
    </script>
    <?php
}

/**
 * Salva os campos do hero.
 */
function intranet_page_hero_save_meta($post_id) {
    if (!isset($_POST['intranet_page_hero_nonce']) || !wp_verify_nonce($_POST['intranet_page_hero_nonce'], 'intranet_page_hero_save')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_page', $post_id)) {
        return;
    }

    $fields = intranet_page_hero_fields();

    foreach ($fields as $key => $field) {
        if ($field['type'] === 'checkbox') {
            $value = isset($_POST[$key]) ? '1' : '';
        } else {
            $value = isset($_POST[$key]) ? wp_unslash($_POST[$key]) : '';
        }

        if ($field['type'] === 'checkbox') {
            $clean = $value === '1' ? '1' : '';
        } elseif ($field['type'] === 'select') {
            $allowed = array_keys($field['options']);
            $clean = in_array($value, $allowed, true) ? $value : '';
        } elseif ($field['type'] === 'textarea') {
            $clean = sanitize_textarea_field($value);
        } else {
            $clean = sanitize_text_field($value);
        }

        if ($clean === '') {
            delete_post_meta($post_id, $key);
        } else {
            update_post_meta($post_id, $key, $clean);
        }
    }
}
add_action('save_post_page', 'intranet_page_hero_save_meta');

/**
 * Carrega Font Awesome no editor de páginas (para prévia do ícone no picker).
 */
function intranet_page_hero_admin_assets($hook) {
    if (!in_array($hook, array('post.php', 'post-new.php'), true)) {
        return;
    }
    $screen = function_exists('get_current_screen') ? get_current_screen() : null;
    if (!$screen || $screen->post_type !== 'page') {
        return;
    }

    wp_enqueue_style(
        'font-awesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css',
        array(),
        '6.4.0'
    );
}
add_action('admin_enqueue_scripts', 'intranet_page_hero_admin_assets');
