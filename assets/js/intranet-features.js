/**
 * Recursos Avançados de Produtividade, Busca Rápida (Ctrl+K),
 * Acessibilidade (Alto Contraste / Fonte) e Drawer Mobile.
 *
 * @package Intranet3C
 */

document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    /* ==========================================================================
       1. ACESSIBILIDADE: ALTO CONTRASTE E REDIMENSIONAMENTO DE FONTE
       ========================================================================== */
    const contrastBtn = document.getElementById('toggle-contrast');
    const fontIncBtn = document.getElementById('font-increase');
    const fontDecBtn = document.getElementById('font-decrease');
    const fontResetBtn = document.getElementById('font-reset');

    // Restaurar preferência de contraste
    if (localStorage.getItem('intranet_alto_contraste') === 'true') {
        document.body.classList.add('alto-contraste');
    }

    if (contrastBtn) {
        contrastBtn.addEventListener('click', function () {
            document.body.classList.toggle('alto-contraste');
            const isActive = document.body.classList.contains('alto-contraste');
            localStorage.setItem('intranet_alto_contraste', isActive ? 'true' : 'false');
            this.setAttribute('aria-pressed', isActive ? 'true' : 'false');
        });
    }

    // Gerenciamento de tamanho de fonte
    let currentFontSize = parseInt(localStorage.getItem('intranet_font_size'), 10) || 100;
    function applyFontSize(size) {
        currentFontSize = Math.max(90, Math.min(125, size));
        document.documentElement.style.fontSize = currentFontSize + '%';
        localStorage.setItem('intranet_font_size', currentFontSize);
    }

    if (currentFontSize !== 100) {
        applyFontSize(currentFontSize);
    }

    if (fontIncBtn) {
        fontIncBtn.addEventListener('click', function () {
            applyFontSize(currentFontSize + 5);
        });
    }
    if (fontDecBtn) {
        fontDecBtn.addEventListener('click', function () {
            applyFontSize(currentFontSize - 5);
        });
    }
    if (fontResetBtn) {
        fontResetBtn.addEventListener('click', function () {
            applyFontSize(100);
        });
    }

    /* ==========================================================================
       2. SPOTLIGHT SEARCH (CTRL + K / CMD + K)
       ========================================================================== */
    const searchModal = document.getElementById('spotlight-search-modal');
    const searchTrigger = document.getElementById('open-spotlight-search');
    const searchClose = document.getElementById('close-spotlight-search');
    const searchInput = document.getElementById('spotlight-search-input');
    const searchResults = document.getElementById('spotlight-search-results');
    const searchPills = document.querySelectorAll('.spotlight-pill');

    function openSearchModal() {
        if (!searchModal) return;
        searchModal.classList.add('active');
        searchModal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('modal-open');
        setTimeout(function () {
            if (searchInput) searchInput.focus();
        }, 100);
    }

    function closeSearchModal() {
        if (!searchModal) return;
        searchModal.classList.remove('active');
        searchModal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('modal-open');
    }

    if (searchTrigger) {
        searchTrigger.addEventListener('click', openSearchModal);
    }
    if (searchClose) {
        searchClose.addEventListener('click', closeSearchModal);
    }

    // Fechar ao clicar fora do conteúdo
    if (searchModal) {
        searchModal.addEventListener('click', function (e) {
            if (e.target === searchModal) {
                closeSearchModal();
            }
        });
    }

    // Atalhos de teclado (Ctrl + K / Cmd + K e Esc)
    document.addEventListener('keydown', function (e) {
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
            if (searchModal) {
                e.preventDefault();
                if (searchModal.classList.contains('active')) {
                    closeSearchModal();
                } else {
                    openSearchModal();
                }
            }
        } else if (e.key === 'Escape') {
            closeSearchModal();
            closeMobileDrawer();
        }
    });

    // Pílulas de atalho dentro do modal
    searchPills.forEach(function (pill) {
        pill.addEventListener('click', function () {
            const term = this.getAttribute('data-search-term');
            if (term && searchInput) {
                searchInput.value = term;
                searchInput.dispatchEvent(new Event('input', { bubbles: true }));
                searchInput.focus();
            }
        });
    });

    // Busca rápida via REST API do WordPress (Instant Search)
    let searchDebounceTimer = null;
    if (searchInput && searchResults) {
        searchInput.addEventListener('input', function () {
            const query = this.value.trim();
            clearTimeout(searchDebounceTimer);

            if (query.length < 2) {
                searchResults.innerHTML = '';
                searchResults.style.display = 'none';
                return;
            }

            searchResults.style.display = 'block';
            searchResults.innerHTML = '<div class="spotlight-loading"><i class="fas fa-spinner fa-spin"></i> Buscando na Intranet...</div>';

            searchDebounceTimer = setTimeout(function () {
                const restUrl = (window.wpApiSettings && window.wpApiSettings.root ? window.wpApiSettings.root : '/wp-json/') + 'wp/v2/posts?search=' + encodeURIComponent(query) + '&per_page=6&_embed';

                fetch(restUrl)
                    .then(function (res) {
                        return res.ok ? res.json() : [];
                    })
                    .then(function (posts) {
                        if (!posts || posts.length === 0) {
                            searchResults.innerHTML = '<div class="spotlight-empty">Nenhum resultado encontrado para "<strong>' + escapeHtml(query) + '</strong>". <br><small>Pressione Enter para ver todos os resultados.</small></div>';
                            return;
                        }

                        let html = '<div class="spotlight-results-list">';
                        posts.forEach(function (post) {
                            const title = post.title && post.title.rendered ? post.title.rendered : 'Sem título';
                            const link = post.link || '#';
                            const date = post.date ? new Date(post.date).toLocaleDateString('pt-BR') : '';

                            html += '<a href="' + link + '" class="spotlight-result-item">';
                            html += '<div class="result-icon"><i class="fas fa-file-alt"></i></div>';
                            html += '<div class="result-info">';
                            html += '<span class="result-title">' + title + '</span>';
                            if (date) {
                                html += '<span class="result-date"><i class="far fa-calendar-alt"></i> ' + date + '</span>';
                            }
                            html += '</div>';
                            html += '<i class="fas fa-arrow-right result-arrow"></i>';
                            html += '</a>';
                        });
                        html += '</div>';
                        searchResults.innerHTML = html;
                    })
                    .catch(function () {
                        // Se falhar REST API, exibe prompt para submit do formulário
                        searchResults.innerHTML = '<div class="spotlight-empty">Pressione <strong>Enter</strong> para ver os resultados da busca no portal.</div>';
                    });
            }, 300);
        });
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    /* ==========================================================================
       3. DRAWER MOBILE OFF-CANVAS
       ========================================================================== */
    const mobileDrawer = document.getElementById('mobile-drawer');
    const drawerToggle = document.querySelector('.menu-toggle');
    const drawerClose = document.getElementById('close-mobile-drawer');
    const drawerBackdrop = document.getElementById('drawer-backdrop');

    function openMobileDrawer() {
        if (!mobileDrawer) return;
        mobileDrawer.classList.add('open');
        mobileDrawer.setAttribute('aria-hidden', 'false');
        mobileDrawer.inert = false;
        if (drawerBackdrop) drawerBackdrop.classList.add('visible');
        if (drawerToggle) drawerToggle.setAttribute('aria-expanded', 'true');
        document.body.classList.add('drawer-open');
    }

    function closeMobileDrawer() {
        if (!mobileDrawer) return;
        mobileDrawer.classList.remove('open');
        mobileDrawer.setAttribute('aria-hidden', 'true');
        mobileDrawer.inert = true;
        if (drawerBackdrop) drawerBackdrop.classList.remove('visible');
        if (drawerToggle) {
            drawerToggle.setAttribute('aria-expanded', 'false');
            drawerToggle.focus();
        }
        document.body.classList.remove('drawer-open');
    }

    if (mobileDrawer) {
        mobileDrawer.inert = true;
    }

    if (drawerToggle) {
        drawerToggle.addEventListener('click', function (e) {
            e.preventDefault();
            if (mobileDrawer && mobileDrawer.classList.contains('open')) {
                closeMobileDrawer();
            } else {
                openMobileDrawer();
            }
        });
    }

    if (drawerClose) {
        drawerClose.addEventListener('click', closeMobileDrawer);
    }
    if (drawerBackdrop) {
        drawerBackdrop.addEventListener('click', closeMobileDrawer);
    }
});
