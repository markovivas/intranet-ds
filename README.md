# Intranet DS — Design System

**Versão:** 3.0.0  
**Autor:** Marco Antonio Vivas

Tema institucional da intranet da Prefeitura Municipal de Três Corações. O layout
foi pensado como um **painel de serviços para o servidor**: a home reúne atalhos,
serviços, notícias, avisos e indicadores, e cada plugin ativo ganha uma página
interna padronizada.

## Recursos principais

- Home em formato de dashboard: hero com saudação contextual, acessos rápidos,
  grade de serviços, atalhos, notícias, avisos, métricas e painel lateral.
- Catálogo único de serviços em `inc/services.php`, usado pela home, pelo hub
  `/servicos/`, pelas abas das páginas internas e pelo rodapé.
- Páginas internas com hero, breadcrumbs, abas de navegação entre serviços e
  área de conteúdo em card.
- Integração automática com os plugins ativos: ramais, arquivos, eventos,
  helpdesk, assinatura de e-mail, patrimônio, transporte, coleta seletiva,
  adoção de pets, autoridades e linhas telefônicas.
- Meus chamados, documentos recentes e aniversariantes do dia no painel lateral.
- Rodapé institucional com navegação, serviços, suporte e link para o portal
  oficial.
- Acessibilidade: alto contraste, ajuste de fonte, foco visível, `inert` no menu
  off-canvas fechado e respeito a `prefers-reduced-motion`.
- Controle de acesso: visitantes vão para o login; não administradores não
  acessam o `wp-admin` (exceto o próprio perfil) e não veem a barra de admin.
- Meta description básica gerada pelo tema quando não há plugin de SEO ativo.

## Estrutura relevante

```text
intranet-3c/
├── assets/
│   ├── css/
│   │   ├── admin-profile.css
│   │   ├── customizer-atalhos.css
│   │   ├── intranet-ds.css        # camada visual baseada no Design System
│   │   └── login-custom.css
│   └── js/
│       ├── customizer-atalhos.js
│       ├── ds-components.js       # modais, abas e grupos alternáveis do DS
│       ├── intranet-features.js   # busca, acessibilidade e drawer
│       └── mobile-menu.js
├── design-system/
│   ├── components.css             # biblioteca de componentes ds-*
│   ├── design-tokens.css          # tokens --ds-* (fonte da verdade)
│   ├── design-system.md           # documentação central
│   └── ui-kit.html                # catálogo interativo e JS de referência
├── inc/
│   ├── atalhos.php
│   ├── auth-profile.php
│   ├── cpt-metricas.php
│   ├── customizer.php
│   ├── dashboard.php             # cards da home (chamados, documentos, avisos)
│   ├── helpers.php
│   ├── payment.php
│   ├── services.php              # catálogo e renderização dos serviços
│   ├── setup.php
│   └── weather.php
├── template-parts/
│   ├── content.php
│   ├── content-card.php
│   └── related-posts.php
├── tools/
│   └── setup-intranet.php        # instalador idempotente da intranet
├── all-news.php
├── front-page.php
├── page.php
├── footer.php
├── functions.php
├── header.php
├── index.php
├── single.php
├── sidebar.php
├── style.css
└── README.md
```

## Instalação

1. Copie o tema para `wp-content/themes/intranet-3c`.
2. Ative o tema em **Aparência → Temas**.
3. Rode o instalador dentro do container do WordPress:

   ```powershell
   docker exec wordpress_app php /var/www/html/wp-content/themes/intranet-3c/tools/setup-intranet.php
   ```

   O script é idempotente e:
   - configura título, descrição, fuso e permalinks `/%%postname%%/`;
   - cria/atualiza as páginas de serviços e a página de notícias;
   - cria a categoria **Avisos** e um post de boas-vindas;
   - monta o menu principal com os 17 itens;
   - grava os 11 atalhos da home;
   - cria o usuário de teste `intranet.teste` (senha `Teste@Intranet2026`).
4. Confirme que o `.htaccess` tem o bloco padrão do WordPress. Se o servidor não
   tiver permissão de escrita, copie as regras de `# BEGIN WordPress` manualmente.
5. Acesse `http://localhost:9081` e faça login.

> O usuário de teste é apenas para validação local. Remova-o ou troque a senha
> antes de publicar a intranet.

## Catálogo de serviços

Para adicionar um serviço, edite `intranet_services()` em `inc/services.php` e
informe:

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

A página correspondente deve ter o slug `meu-servico` e conter o shortcode do
plugin. O item só aparece automaticamente se a página estiver publicada e o
shortcode existir.

## Shortcodes do tema

- `[intranet_servicos]` — grade de serviços. Aceita `grupo`, `destaques` e
  `limite`: `[intranet_servicos grupo="municipio" limite="6"]`.
- `[temperatura]` — previsão do tempo para Três Corações.
- `[proximo_pagamento]` — banner do próximo pagamento.

## Personalização

- Ajuste os textos do hero em **Aparência → Personalizar**.
- A camada visual do front-end é `assets/css/intranet-ds.css`, construída sobre
  `design-system/design-tokens.css` e `design-system/components.css`. Use tokens
  `--ds-*` e classes `ds-*`; evite cores soltas.
- Para mudar a ordem dos blocos da home, edite `front-page.php`.
- Para mudar os cards do painel lateral, edite `inc/dashboard.php`.

## Design System

O tema consome a biblioteca local da Prefeitura em `design-system/`:

- `ds-tokens` e `ds-components` são enfileirados em `inc/setup.php`, nessa ordem;
- `intranet-ds.css` aplica os componentes ao layout da intranet;
- `assets/js/ds-components.js` portou de `ui-kit.html` os comportamentos de
  modais nativos, abas (`[data-tabs]`) e grupos alternáveis (`[data-toggle-group]`);
- o modo de alto contraste remapeia os tokens `--ds-*` em `body.alto-contraste`;
- ícones continuam em Font Awesome;
- login e `wp-admin` mantêm seus estilos próprios (`login-custom.css` e
  `admin-profile.css`).

## Controle de acesso

- Visitantes não autenticados são redirecionados para o login.
- Administradores vão para `/wp-admin` após o login.
- Demais usuários vão para a home, não veem a barra de administração e só podem
  acessar `profile.php` no painel.
- Uploads de avatar e edição de e-mail no perfil são liberados para assinantes.

## Créditos

Desenvolvido por Marco Antonio Vivas — https://marcovivas.com/
