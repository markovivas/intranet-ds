# Intranet DS — Design System

**Versão:** 3.0.0  
**Autor:** [Marco Antonio Vivas](https://marcovivas.com/)

Tema WordPress institucional para intranet corporativa, construído sobre um Design System próprio com tokens e componentes reutilizáveis. O layout foi pensado como um painel de serviços para o servidor: a home reúne atalhos, serviços, notícias, avisos e indicadores, enquanto as páginas internas seguem um padrão visual consistente.

## Visão geral

O tema oferece uma experiência de intranet moderna e acessível, com navegação clara, identidade visual padronizada e integração com os módulos utilizados pela equipe. A camada visual é baseada em tokens `--ds-*` e componentes `ds-*`, o que facilita manutenção, evolução e consistência entre páginas.

## Principais recursos

- **Home em formato de dashboard**: hero com saudação contextual, acessos rápidos, grade de serviços, notícias, avisos, métricas e painel lateral.
- **Catálogo central de serviços**: definido em `inc/services.php` e reutilizado pela home, pelo hub `/servicos/`, pelas abas das páginas internas e pelo rodapé.
- **Páginas internas padronizadas**: hero, breadcrumbs, navegação por abas entre serviços e área de conteúdo em card.
- **Integração com plugins ativos**: ramais, arquivos, eventos, helpdesk, assinatura de e-mail, patrimônio, transporte, coleta seletiva, adoção de pets, autoridades e linhas telefônicas.
- **Painel do servidor**: meus chamados, documentos recentes e aniversariantes do dia.
- **Rodapé institucional**: navegação, serviços, suporte e link para o portal oficial.
- **Acessibilidade**: alto contraste, ajuste de fonte, foco visível, `inert` no menu off-canvas fechado e respeito a `prefers-reduced-motion`.
- **Controle de acesso**: visitantes são direcionados ao login; usuários não administradores não acessam o `wp-admin` (exceto o perfil) e não veem a barra administrativa.
- **SEO básico**: meta description gerada pelo tema quando não há plugin de SEO ativo.

## Estrutura do projeto

```text
intranet-ds/
├── assets/
│   ├── css/
│   │   ├── admin-profile.css         # estilos do perfil no wp-admin
│   │   ├── customizer-atalhos.css    # estilos do personalizador de atalhos
│   │   ├── customizer-services.css   # estilos do personalizador de serviços
│   │   ├── intranet-ds.css           # camada visual baseada no Design System
│   │   ├── intranet-pro.css          # complementos visuais do tema
│   │   └── login-custom.css          # tela de login personalizada
│   └── js/
│       ├── customizer-atalhos.js
│       ├── customizer-services.js
│       ├── ds-components.js          # modais, abas e grupos alternáveis do DS
│       ├── intranet-features.js      # busca, acessibilidade e drawer
│       └── mobile-menu.js
├── design-system/
│   ├── components.css                # biblioteca de componentes ds-*
│   ├── design-tokens.css             # tokens --ds-* (fonte da verdade)
│   ├── design-system.md              # documentação do Design System
│   └── ui-kit.html                   # catálogo interativo de referência
├── inc/
│   ├── atalhos.php                   # atalhos rápidos da home
│   ├── auth-profile.php              # acesso, login, perfil e segurança
│   ├── cpt-metricas.php              # CPT e metaboxes de métricas
│   ├── customizer.php                # opções do Personalizador
│   ├── dashboard.php                 # cards do painel (chamados, documentos, avisos)
│   ├── helpers.php                   # funções utilitárias
│   ├── payment.php                   # banner de próximo pagamento
│   ├── services.php                  # catálogo e renderização de serviços
│   ├── setup.php                     # suporte do tema, menus e enfileiramento
│   └── weather.php                   # previsão do tempo
├── template-parts/
│   ├── content.php
│   ├── content-card.php
│   └── related-posts.php
├── tools/
│   └── setup-intranet.php            # instalador idempotente da intranet
├── 404.php
├── all-news.php
├── archive.php
├── category.php
├── footer.php
├── front-page.php
├── functions.php
├── header.php
├── index.php
├── page.php
├── page-fullscreen.php
├── search.php
├── sidebar.php
├── single.php
├── style.css                         # metadados do tema WordPress
└── README.md
```

## Instalação

1. Copie a pasta do tema para `wp-content/themes/intranet-ds`.
2. Ative o tema em **Aparência → Temas**.
3. Execute o instalador dentro do container do WordPress:

   ```powershell
   docker exec wordpress_app php /var/www/html/wp-content/themes/intranet-ds/tools/setup-intranet.php
   ```

   O script é idempotente e:
   - configura título, descrição, fuso horário e permalinks (`/%postname%/`);
   - cria/atualiza as páginas de serviços e a página de notícias;
   - cria a categoria **Avisos** e um post de boas-vindas;
   - monta o menu principal;
   - grava os atalhos da home;
   - cria o usuário de teste `intranet.teste` (senha `Teste@Intranet2026`).

4. Confirme que o `.htaccess` possui o bloco padrão do WordPress. Se o servidor não tiver permissão de escrita, copie manualmente as regras de `# BEGIN WordPress`.
5. Acesse `http://localhost:9081` e faça login.

> O usuário de teste é apenas para validação local. Remova-o ou troque a senha antes de publicar a intranet.

## Catálogo de serviços

Para adicionar um novo serviço, edite `intranet_services()` em `inc/services.php`:

```php
'meu-servico' => array(
    'label'       => __('Meu Serviço', 'intranet'),
    'description' => __('Descrição curta exibida no card.', 'intranet'),
    'icon'        => 'fas fa-star',
    'color'       => '#006494',
    'shortcode'   => 'meu_shortcode', // opcional
    'group'       => 'comunicacao',   // comunicacao | administrativo | municipio
    'featured'    => true,            // aparece na home
),
```

A página correspondente deve usar o slug `meu-servico` e conter o shortcode do plugin. O item só aparece automaticamente quando a página está publicada e o shortcode existe.

## Shortcodes do tema

- `[intranet_servicos]` — exibe a grade de serviços. Aceita `grupo`, `destaques` e `limite`.
  - Exemplo: `[intranet_servicos grupo="municipio" limite="6"]`
  - Para a página **Central de Serviços** (`/servicos/`), crie uma página com slug `servicos` e adicione o shortcode `[intranet_servicos]` no conteúdo. (Na home, o hub é renderizado automaticamente pelo tema quando habilitado.)
- `[temperatura]` — exibe a previsão do tempo para Três Corações.
- `[proximo_pagamento]` — exibe o banner do próximo pagamento.

## Personalização

- Ajuste textos e opções do hero em **Aparência → Personalizar**.
- A camada visual principal do front-end está em `assets/css/intranet-ds.css`, construída sobre `design-system/design-tokens.css` e `design-system/components.css`.
- Prefira tokens `--ds-*` e classes `ds-*` em vez de cores e estilos soltos.
- Para alterar a ordem dos blocos da home, edite `front-page.php`.
- Para alterar os cards do painel lateral, edite `inc/dashboard.php`.

## Design System

O tema consome a biblioteca local em `design-system/`:

- `ds-tokens` e `ds-components` são enfileirados em `inc/setup.php`, nessa ordem;
- `assets/css/intranet-ds.css` aplica os componentes ao layout da intranet;
- `assets/js/ds-components.js` concentra comportamentos de modais, abas (`[data-tabs]`) e grupos alternáveis (`[data-toggle-group]`);
- o modo de alto contraste remapeia tokens `--ds-*` em `body.alto-contraste`;
- ícones utilizam Font Awesome;
- login e `wp-admin` mantêm estilos próprios (`login-custom.css` e `admin-profile.css`).

## Controle de acesso

- Visitantes não autenticados são redirecionados para a tela de login.
- Administradores são direcionados para `/wp-admin` após o login.
- Demais usuários acessam a home, não visualizam a barra administrativa e têm acesso apenas ao `profile.php` no painel.
- Upload de avatar e edição de e-mail no perfil são liberados para assinantes.

## Créditos

Desenvolvido por [Marco Antonio Vivas](https://marcovivas.com/).
