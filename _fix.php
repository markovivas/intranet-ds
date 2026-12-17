const fs=require('fs');
const backup = fs.readFileSync('front-page.php','utf8');
const start = backup.indexOf('        <?php if (\');
if(start < 0){ console.log('NOT FOUND'); process.exit(1); }
const rest = backup.slice(start);
const hero = \        <?php if (\) : ?>
        <section class="home-welcome" aria-labelledby="home-welcome-title">
            <div class="home-welcome__inner">
                <div class="home-welcome__main">
                    <p class="home-welcome__eyebrow">
                        <span class="home-welcome__eyebrow-line" aria-hidden="true"></span>
                        <span><?php esc_html_e('Intranet Institucional', 'intranet'); ?></span>
                    </p>

                    <h1 id="home-welcome-title" class="home-welcome__title">
                        <?php
                        if (is_user_logged_in()) {
                            \ = wp_get_current_user();
                            \ = !empty(\->first_name) ? \->first_name : \->display_name;
                            \ = function_exists('wp_timezone') ? wp_timezone() : new DateTimeZone('America/Sao_Paulo');
                            \ = (int) (new DateTime('now', \))->format('G');
                            if (\ >= 5 && \ < 12) {
                                \ = __('Bom dia', 'intranet');
                            } elseif (\ >= 12 && \ < 18) {
                                \ = __('Boa tarde', 'intranet');
                            } else {
                                \ = __('Boa noite', 'intranet');
                            }
                            ?>
                            <span class="home-welcome__greeting"><?php echo esc_html(\); ?>,</span>
                            <span class="home-welcome__name"><?php echo esc_html(\); ?>.</span>
                        <?php } else { ?>
                            <span class="home-welcome__greeting"><?php echo esc_html(\); ?></span>
                        <?php } ?>
                    </h1>

                    <p class="home-welcome__lead"><?php echo esc_html(\); ?></p>

                    <div class="home-welcome__actions">
                        <?php if (!empty(\)) : ?>
                            <a href="<?php echo esc_url(\); ?>" class="ds-btn ds-btn--primary home-welcome__cta">
                                <?php if (!empty(\)) : ?>
                                    <i class="<?php echo esc_attr(\); ?>" aria-hidden="true"></i>
                                <?php endif; ?>
                                <span><?php echo esc_html(\); ?></span>
                            </a>
                        <?php endif; ?>

                        <?php if (!empty(\)) : ?>
                            <a href="<?php echo esc_url(\); ?>" class="home-welcome__secondary">
                                <?php if (!empty(\)) : ?>
                                    <i class="<?php echo esc_attr(\); ?>" aria-hidden="true"></i>
                                <?php endif; ?>
                                <span><?php echo esc_html(\); ?></span>
                                <i class="fas fa-arrow-right home-welcome__secondary-arrow" aria-hidden="true"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="home-welcome__panel">
                    <div class="home-welcome__panel-head">
                        <span class="home-welcome__panel-label"><?php esc_html_e('Acesso rápido', 'intranet'); ?></span>
                        <span class="home-welcome__panel-rule" aria-hidden="true"></span>
                    </div>

                    <nav class="home-welcome__services" aria-label="<?php esc_attr_e('Acessos rápidos', 'intranet'); ?>">
                        <?php
                        \ = array(
                            array(
                                'slug'        => 'ramais',
                                'icon'        => 'fas fa-phone-alt',
                                'label'       => __('Ramais', 'intranet'),
                                'description' => __('Contatos e setores', 'intranet'),
                            ),
                            array(
                                'slug'        => 'documentos',
                                'icon'        => 'fas fa-folder-open',
                                'label'       => __('Documentos', 'intranet'),
                                'description' => __('Arquivos e formulários', 'intranet'),
                            ),
                            array(
                                'slug'        => 'calendario',
                                'icon'        => 'fas fa-calendar-alt',
                                'label'       => __('Calendário', 'intranet'),
                                'description' => __('Agenda e eventos', 'intranet'),
                            ),
                        );
                        foreach (\ as \) :
                            if (!intranet_service_is_available(\['slug'])) {
                                continue;
                            }
                        ?>
                            <a class="home-welcome__service" href="<?php echo esc_url(intranet_service_url(\['slug'])); ?>">
                                <span class="home-welcome__service-icon" aria-hidden="true">
                                    <i class="<?php echo esc_attr(\['icon']); ?>"></i>
                                </span>
                                <span class="home-welcome__service-text">
                                    <span class="home-welcome__service-name"><?php echo esc_html(\['label']); ?></span>
                                    <span class="home-welcome__service-desc"><?php echo esc_html(\['description']); ?></span>
                                </span>
                                <span class="home-welcome__service-arrow" aria-hidden="true">
                                    <i class="fas fa-arrow-right"></i>
                                </span>
                            </a>
                        <?php endforeach; ?>
                    </nav>
                </div>
            </div>
        </section>
        <?php endif; ?>

\;
const before = backup.slice(0, backup.indexOf('        <?php if (\) : ?>'));
fs.writeFileSync('front-page.php', before + hero + rest, 'utf8');
console.log('ok');
