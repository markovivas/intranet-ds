# Design System — Prefeitura de Três Corações

**Versão:** 1.2.3  
**Status:** implementado e documentado  
**Data desta versão:** 16/12/2026  
**Piso de acessibilidade:** WCAG 2.2 nível AA  
**Idioma da interface e da documentação:** português do Brasil (`lang="pt-BR"`)

> Este é o documento central do Design System da Prefeitura de Três Corações. Ele registra as regras de marca, os tokens, os contratos dos componentes, os padrões de acessibilidade e a governança da biblioteca. O código correspondente está em `design-tokens.css`, `components.css` e `ui-kit.html`.
>
> As cores institucionais foram preservadas a partir das logos oficiais. Regras que não podem ser comprovadas apenas pelos arquivos de marca — família tipográfica oficial, área de proteção normativa, tamanhos mínimos e usos obrigatórios — continuam identificadas como recomendações sujeitas à validação da comunicação institucional.

---

## Sumário

1. [Visão geral e escopo](#1-visão-geral-e-escopo)
2. [Arquivos e início rápido](#2-arquivos-e-início-rápido)
3. [Identidade visual e marca](#3-identidade-visual-e-marca)
4. [Tokens de cor](#4-tokens-de-cor)
5. [Tipografia](#5-tipografia)
6. [Espaçamento, layout, raios, sombras e movimento](#6-espaçamento-layout-raios-sombras-e-movimento)
7. [Contratos dos componentes](#7-contratos-dos-componentes)
8. [JavaScript de referência](#8-javascript-de-referência)
9. [Acessibilidade — WCAG 2.2 AA](#9-acessibilidade--wcag-22-aa)
10. [Temas e modos de exibição](#10-temas-e-modos-de-exibição)
11. [Inventário implementado e roadmap](#11-inventário-implementado-e-roadmap)
12. [Governança e versionamento](#12-governança-e-versionamento)
13. [Checklist de conformidade](#13-checklist-de-conformidade)
14. [Pendências para validação institucional](#14-pendências-para-validação-institucional)
15. [Registro de mudanças](#15-registro-de-mudanças)
16. [Referência rápida](#16-referência-rápida)

---

## 1. Visão geral e escopo

O Design System é a referência central para criar e manter interfaces consistentes nos sistemas digitais da Prefeitura de Três Corações, entre eles:

- portais institucionais e sistemas administrativos internos;
- painéis de indicadores e dashboards;
- sistemas de atendimento e serviços ao cidadão;
- formulários, cadastros, consultas e relatórios;
- aplicações web responsivas, inclusive em telas pequenas.

Qualquer novo sistema deve começar pelos arquivos desta pasta em vez de recriar estilos, componentes ou decisões de acessibilidade. A biblioteca não tem dependências externas, não exige etapa de build e não baixa fontes de servidores de terceiros.

O padrão se organiza em quatro camadas:

| Camada | Responsabilidade | Onde vive |
|---|---|---|
| **Design System** | Princípios, marca, tokens e regras globais | `design-tokens.css` e este documento |
| **Style Guide** | Aplicação da marca, tipografia, cor, hierarquia e acessibilidade | Seções 3 a 6 e 9 deste documento |
| **UI Kit** | Catálogo visual e funcional de fundamentos e componentes | `ui-kit.html` |
| **Component Library** | Classes, variantes, estados e contratos reutilizáveis | `components.css` |

### 1.1 Princípios

- **Institucional:** transmitir confiança, clareza e seriedade, com presença discreta da marca.
- **Acessível por padrão:** contraste, foco visível, teclado, semântica e movimento reduzido já fazem parte dos componentes.
- **Consistente:** o mesmo componente tem o mesmo nome, aparência e comportamento em todos os sistemas.
- **Responsivo:** funciona de 320 px para cima, sem rolagem horizontal na página inteira.
- **Objetivo:** reduzir ruído visual e facilitar a conclusão da tarefa.
- **Manutenível:** decisões visuais vivem em tokens; correções acontecem na biblioteca central, não em cópias locais.

### 1.2 O que esta versão entrega

- Namespace único: classes `.ds-*` e variáveis `--ds-*`, evitando colisão com estilos de sistemas hospedeiros.
- Paleta institucional preservada e tons derivados com contraste verificado.
- Componentes de ação, formulário, conteúdo, dado, navegação, sobreposição e feedback.
- Comportamentos de referência sem dependências para modais, abas, grupos alternáveis, paginação, busca, ordenação, detalhes de contrato e validação de formulário; o menu principal usa o Font Awesome 6 opcional para o caret.
- Catálogo navegável com exemplos interativos, critérios de acessibilidade e instruções de implementação.

---

## 2. Arquivos e início rápido

### 2.1 Arquivos da entrega

| Arquivo | Papel | Dependências |
|---|---|---|
| `design-tokens.css` | Fonte da verdade de cores, tipografia, espaçamento, raios, sombras, movimento, layout e foco | Nenhuma |
| `components.css` | Reset, base, layout, componentes, utilitários e modos de acessibilidade | `design-tokens.css` carregado antes; Font Awesome 6 opcional para o caret do menu principal |
| `ui-kit.html` | Catálogo visual, exemplos interativos e JavaScript de referência | Os dois CSS, Font Awesome 6 e as logos oficiais |
| `design-system.md` | Documentação central (este arquivo) | Nenhuma |

As logos oficiais `Logo-Horizontal.png`, `Logo-Vertical.png`, `logodti.png` e `logodti_negativa.png` já existiam ou foram adicionadas ao diretório e são usadas pelo catálogo. Elas não fazem parte do CSS e não são recriadas em código.

### 2.2 Ordem de carregamento

Carregue **sempre** os tokens antes dos componentes:

```html
<link rel="stylesheet" href="design-tokens.css">
<link rel="stylesheet" href="components.css">
```

- `components.css` **não importa** `design-tokens.css`; a ordem acima é obrigatória.
- `components.css` declara `@layer ds.reset, ds.base, ds.layout, ds.components, ds.utilities;`. Isso mantém previsível a precedência entre reset, base, layout, componentes e utilitários.
- Estilos da aplicação carregados **sem** `@layer` têm precedência sobre as camadas da biblioteca. Se a aplicação também usar camadas, declare os estilos próprios depois de `ds.utilities` ou em uma camada posterior.
- Os tokens ficam em `:root` e ficam disponíveis para qualquer folha de estilo, camada ou estilo inline.

### 2.3 Página mínima

```html
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Meu sistema — Prefeitura de Três Corações</title>
  <link rel="stylesheet" href="design-tokens.css">
  <link rel="stylesheet" href="components.css">
</head>
<body>
  <main class="ds-container ds-stack">
    <header class="ds-page-header">
      <div class="ds-page-header__main">
        <p class="ds-page-header__eyebrow">Secretaria de Administração</p>
        <h1 class="ds-page-header__title">Contratos vigentes</h1>
        <p class="ds-page-header__description">Consulte fornecedores, valores e prazos.</p>
      </div>
      <div class="ds-page-header__actions">
        <button class="ds-btn ds-btn--primary" type="button">Novo contrato</button>
      </div>
    </header>
  </main>
</body>
</html>
```

### 2.4 Como abrir o catálogo

Abra `ui-kit.html` diretamente no navegador ou sirva a pasta por qualquer servidor HTTP estático. O catálogo não precisa de instalação, bundler ou conexão com a internet.

### 2.5 Tecnologia e compatibilidade

- HTML, CSS e JavaScript puros; nenhuma biblioteca, framework ou etapa de compilação.
- Pilha de fontes local: `"Inter", "Segoe UI", system-ui, -apple-system, BlinkMacSystemFont, Roboto, "Helvetica Neue", Arial, sans-serif`. Inter é preferencial; para produção, prefira auto-hospedá-la. Sem download, a interface usa a fonte do sistema.
- Navegadores atuais com CSS Cascade Layers, `:has()`, `<dialog>` nativo, `details/summary` e propriedades lógicas. Em navegadores sem `:has()`, o bloqueio de rolagem do fundo do modal não ocorre, mas o `<dialog>` continua funcional.
- `color-scheme: light` declarado em `:root`. Não há tema escuro nesta versão.

---

## 3. Identidade visual e marca

### 3.1 Arquivos de logo

| Arquivo | Dimensões | Aplicação recomendada |
|---|---|---|
| `Logo-Horizontal.png` | 3431 × 677 px | Cabeçalhos, barras superiores, menus e rodapés horizontais |
| `Logo-Vertical.png` | 2930 × 1694 px | Telas de apresentação, login, páginas institucionais e composições centralizadas |
| `logodti.png` | 3508 × 956 px | Rodapé institucional padrão em fundos claros (`.ds-footer`) |
| `logodti_negativa.png` | 3508 × 956 px | Rodapé institucional padrão em fundos escuros (`.ds-footer--inverse`) |

As referências originais citavam arquivos `.webp` (`Logo-Vertical.webp` e `Logo-Horizontal(1).webp`). Os arquivos disponíveis nesta pasta são as versões PNG correspondentes; cabe à comunicação institucional confirmar quais formatos são canônicos para publicação.

O catálogo usa `Logo-Horizontal.png` no cabeçalho, com texto alternativo “Prefeitura de Três Corações” e altura de 36 px (28 px em telas de até 480 px e 26 px em telas de até 352 px). O nome “Design System” e o selo de versão ficam ao lado, sem substituir nem redesenhar a logo. No rodapé, utiliza `logodti.png` em superfícies claras e `logodti_negativa.png` na variante escura (`.ds-footer--inverse`), aplicando cada versão diretamente sobre o fundo sem moldura.

### 3.2 Regras de uso

- Manter sempre a proporção original. **Não** esticar, inclinar, rotacionar, recortar, reconstruir ou alterar individualmente as cores da marca.
- **Não** recriar a logo com texto digitado, formas aproximadas ou SVG feito à mão.
- **Área de proteção (regra operacional provisória):** manter ao redor da logo uma área livre equivalente, no mínimo, à altura do círculo superior do símbolo. Textos, bordas, ícones e outros elementos não devem encostar nessa área. O valor ainda não é uma norma oficial extraída do arquivo.
- **Tamanho e legibilidade:** preferir a versão horizontal em cabeçalhos e a vertical quando houver espaço para composição centralizada. Não reduzir a ponto de comprometer a leitura do texto institucional. Em telas pequenas, usar uma versão compacta aprovada, caso seja disponibilizada.
- **Fundos:** preferir branco ou tons muito claros. Usar fundos escuros somente com versão da marca que tenha contraste suficiente e aplicação validada. Não aplicar sobre fotografias ou fundos carregados sem área de respiro.
- **Transparência:** os arquivos fornecidos têm canal alfa; preservá-lo.
- **Presença:** a logo não precisa aparecer em tamanho grande em todas as telas. Priorizar presença institucional discreta e consistente.

### 3.3 Cores da marca e acessibilidade

As quatro cores vivas da marca — vermelho `#EB3238`, verde `#85BD42`, azul `#01AFEF` e amarelo `#FEC617` — são preservadas sem alteração para usos de marca e elementos gráficos. Elas **não** devem competir simultaneamente em todos os componentes, nem ser usadas como texto pequeno sobre branco.

O vermelho institucional `#EB3238` tem contraste de apenas **4,16:1** com texto branco e, portanto, não atende ao critério 1.4.3 da WCAG 2.2 AA para texto normal (mínimo 4,5:1). Além disso, na interface o vermelho é lido como erro ou perigo. Por isso, a ação primária usa o **azul institucional derivado** `--ds-color-primary: #056B93` (**5,95:1** com branco), com hover `#075B7C` (7,51:1) e active `#06465F` (10,25:1). O vermelho fica reservado a acentos de marca e ao estado semântico de erro/perigo (`--ds-color-danger: #B91C1C`). O vermelho original permanece disponível como `--ds-brand-red` / `--ds-color-accent-red` para faixas, gráficos e destaques decorativos.

---

## 4. Tokens de cor

Todos os tokens estão em `design-tokens.css`. Componentes e aplicações devem consumir preferencialmente os **papéis de interface** (seção 4.4); as escalas primitivas existem para compor novos papéis quando necessário.

### 4.1 Cores institucionais primitivas

| Token | Nome | HEX | RGB | Contraste no branco | Uso permitido |
|---|---|---|---|---|---|
| `--ds-brand-red` | Vermelho institucional | `#EB3238` | 235, 50, 56 | 4,16:1 | Destaque de marca e uso decorativo; nunca texto pequeno no branco |
| `--ds-brand-green` | Verde institucional | `#85BD42` | 133, 189, 66 | 2,24:1 | Apoio visual, gráficos e detalhes decorativos |
| `--ds-brand-blue` | Azul institucional | `#01AFEF` | 1, 175, 239 | 2,51:1 | Apoio visual, gráficos e ilustrações |
| `--ds-brand-yellow` | Amarelo institucional | `#FEC617` | 254, 198, 23 | 1,58:1 | Acento e foco sobre superfícies escuras |
| `--ds-brand-charcoal` | Cinza carvão | `#373536` | 55, 53, 54 | 12,17:1 | Texto institucional escuro, superfícies inversas e rodapés |

Contraste das cores vivas sobre o carvão `#373536`: vermelho 2,93:1; verde 5,42:1; azul 4,86:1; amarelo 7,71:1. Ainda assim, prefira fundos claros para a logo e valide qualquer aplicação em fundo escuro.

### 4.2 Escalas derivadas

As escalas abaixo foram derivadas para interface. Elas não alteram as cores primitivas da marca.

| Família | Tokens |
|---|---|
| **Vermelho** | `--ds-red-50: #FDF2F2` · `--ds-red-100: #FBE4E4` · `--ds-red-200: #F6C6C8` · `--ds-red-500: #EB3238` (= marca) · `--ds-red-600: #C72A30` · `--ds-red-700: #A91D23` · `--ds-red-800: #8C171C` |
| **Verde** | `--ds-green-50: #F0F8E8` · `--ds-green-100: #E4F3D2` · `--ds-green-200: #C7E5A8` · `--ds-green-500: #85BD42` (= marca) · `--ds-green-700: #2F6B1F` · `--ds-green-800: #245417` |
| **Azul** | `--ds-blue-50: #E8F7FD` · `--ds-blue-100: #CFF0FC` · `--ds-blue-200: #A5E3F9` · `--ds-blue-500: #01AFEF` (= marca) · `--ds-blue-600: #056B93` · `--ds-blue-700: #075B7C` · `--ds-blue-800: #06465F` |
| **Amarelo** | `--ds-yellow-50: #FFF9E6` · `--ds-yellow-100: #FEF3C7` · `--ds-yellow-200: #FDE68A` · `--ds-yellow-500: #FEC617` (= marca) · `--ds-yellow-700: #7A5200` |
| **Carvão** | `--ds-charcoal-500: #373536` (= marca) · `--ds-charcoal-700: #292728` |

A ação primária usa a família azul: `--ds-blue-600` (primária), `--ds-blue-700` (hover, link e foco) e `--ds-blue-800` (active e hover de link). Os tons `--ds-red-600`, `--ds-red-700` e `--ds-red-800` permanecem na escala primitiva do vermelho, mas não são usados como cor de ação.

### 4.3 Neutros de interface

Os neutros são uma proposta funcional de UI; não foram extraídos da logo.

| Token | HEX | Uso típico |
|---|---|---|
| `--ds-neutral-0` | `#FFFFFF` | Superfícies, cartões, modais e texto inverso |
| `--ds-neutral-50` | `#F8FAFC` | Fundo geral, cabeçalho de tabela, rodapé de cartão |
| `--ds-neutral-100` | `#F1F5F9` | Áreas secundárias, hover discreto, fundo de skeleton e badge neutra |
| `--ds-neutral-200` | `#E2E8F0` | Bordas, divisores e fundo de controle desabilitado |
| `--ds-neutral-300` | `#CBD5E1` | Bordas de maior presença e texto inverso mutado |
| `--ds-neutral-400` | `#94A3B8` | Reserva da escala (não usado como texto) |
| `--ds-neutral-500` | `#64748B` | Placeholder e borda forte de controle (4,76:1 no branco) |
| `--ds-neutral-600` | `#475569` | Texto mutado acessível (7,58:1 no branco; 7,24:1 em `#F8FAFC`) |
| `--ds-neutral-700` | `#334155` | Texto secundário (10,35:1 no branco) |
| `--ds-neutral-800` | `#1E293B` | Texto de botão secundário e estados de hover |
| `--ds-neutral-900` | `#0F172A` | Texto principal (17,85:1 no branco; 17,06:1 em `#F8FAFC`) |

**Decisão de contraste:** `--ds-neutral-500` não é usado para texto corrido nem para texto mutado; fica restrito a placeholder e borda de controle. Texto auxiliar usa `--ds-neutral-600` por meio de `--ds-color-text-muted`. Placeholder atinge 4,76:1 e a borda forte de controle atinge 4,76:1 contra o branco (acima dos 3:1 exigidos para componentes de interface).

### 4.4 Papéis de interface

| Token | Valor | Contraste de referência | Quando usar |
|---|---|---|---|
| `--ds-color-primary` | `#056B93` | 5,95:1 com branco | Ação principal, item atual de paginação, seleção |
| `--ds-color-primary-hover` | `#075B7C` | 7,51:1 com branco; 6,27:1 sobre `#CFF0FC` | Hover da ação primária; texto de ação sobre fundos azuis suaves |
| `--ds-color-primary-active` | `#06465F` | 10,25:1 com branco | Estado pressionado da ação primária |
| `--ds-color-primary-soft` | `#E8F7FD` | 5,42:1 com primária; 6,85:1 com hover | Fundo de destaque suave e botão alternável selecionado |
| `--ds-color-primary-soft-strong` | `#CFF0FC` | 6,27:1 com hover | Fundo de badge primária e hover de item selecionado |
| `--ds-color-primary-border` | `#A5E3F9` | — | Borda de elementos de ação/seleção e foco de cartão interativo |
| `--ds-color-on-primary` | `#FFFFFF` | 5,95:1 sobre primária | Texto e ícones sobre ação primária |
| `--ds-color-accent-red/green/blue/yellow/charcoal` | Cores da marca | Ver 4.1 | Acentos decorativos; não usar como texto pequeno no branco |
| `--ds-color-background` | `#F8FAFC` | 17,06:1 com texto | Fundo geral da aplicação |
| `--ds-color-surface` | `#FFFFFF` | 17,85:1 com texto | Superfícies elevadas: cartões, modais, campos, tabelas |
| `--ds-color-surface-subtle` | `#F1F5F9` | — | Área secundária e agrupamentos |
| `--ds-color-surface-inverse` | `#373536` | 12,17:1 com branco | Hero, rodapé institucional e faixas escuras |
| `--ds-color-surface-inverse-raised` | `#454243` | — | Superfície elevada sobre fundo inverso |
| `--ds-color-text` | `#0F172A` | 17,85:1 no branco | Texto principal |
| `--ds-color-text-secondary` | `#334155` | 10,35:1 no branco | Texto de apoio e corpo secundário |
| `--ds-color-text-muted` | `#475569` | 7,58:1 no branco; 7,24:1 no fundo | Legendas, dicas, metadados e textos auxiliares |
| `--ds-color-text-placeholder` | `#64748B` | 4,76:1 no branco | Placeholder de campos |
| `--ds-color-text-disabled` | `#475569` | 6,15:1 em `#E2E8F0` | Texto de controles desabilitados |
| `--ds-color-text-inverse` | `#FFFFFF` | 12,17:1 no carvão | Texto sobre superfícies escuras |
| `--ds-color-text-inverse-muted` | `#CBD5E1` | 8,20:1 no carvão | Texto auxiliar sobre superfícies escuras |
| `--ds-color-link` | `#075B7C` | 7,51:1 no branco; 7,18:1 no fundo | Links e navegação textual |
| `--ds-color-link-hover` | `#06465F` | — | Hover de links |
| `--ds-color-border` | `#E2E8F0` | — | Bordas e divisores estruturais |
| `--ds-color-border-subtle` | `#F1F5F9` | — | Divisores de baixa ênfase |
| `--ds-color-border-strong` | `#64748B` | 4,76:1 no branco | Borda de campos e controles (≥ 3:1) |
| `--ds-color-border-inverse` | `rgb(255 255 255 / 0.18)` | — | Divisores sobre superfícies escuras |
| `--ds-color-focus` | `#075B7C` | 7,51:1 no branco; 7,18:1 no fundo | Anel de foco em fundos claros |
| `--ds-color-focus-inverse` | `#FEC617` | 7,71:1 no carvão | Anel de foco em fundos escuros |
| `--ds-focus-halo` | `rgb(7 91 124 / 0.22)` | — | Halo suave de foco em campos |
| `--ds-color-disabled-bg` | `#E2E8F0` | — | Fundo de botão desabilitado |
| `--ds-color-disabled-surface` | `#F1F5F9` | — | Fundo de campo desabilitado |
| `--ds-color-disabled-border` | `#E2E8F0` | — | Borda de controle desabilitado |
| `--ds-color-disabled-text` | `#475569` | 6,15:1 no fundo desabilitado | Texto de controle desabilitado |
| `--ds-color-backdrop` | `rgb(15 23 42 / 0.58)` | — | Fundo escurecido de modais |

### 4.5 Cores semânticas

Cada estado tem um tom forte (ícones e ações), um texto acessível, fundos suaves e uma borda. O texto padrão do alerta e da badge usa o token `*-text` sobre `*-soft` ou `*-soft-strong`.

| Estado | Forte | Hover | Texto | Fundo suave | Fundo suave forte | Borda | Contraste texto / suave | Contraste texto / suave forte |
|---|---|---|---|---|---|---|---|---|
| **Sucesso** | `--ds-color-success: #15803D` | `--ds-color-success-hover: #166534` | `--ds-color-success-text: #166534` | `--ds-color-success-soft: #F0FDF4` | `--ds-color-success-soft-strong: #DCFCE7` | `--ds-color-success-border: #BBF7D0` | 6,81:1 | 6,49:1 |
| **Atenção** | `--ds-color-warning: #B45309` | `--ds-color-warning-hover: #92400E` | `--ds-color-warning-text: #92400E` | `--ds-color-warning-soft: #FFFBEB` | `--ds-color-warning-soft-strong: #FEF3C7` | `--ds-color-warning-border: #FDE68A` | 6,84:1 | 6,37:1 |
| **Erro / perigo** | `--ds-color-danger: #B91C1C` | `--ds-color-danger-hover: #991B1B` · active `--ds-color-danger-active: #7F1D1D` | `--ds-color-danger-text: #991B1B` | `--ds-color-danger-soft: #FEF2F2` | `--ds-color-danger-soft-strong: #FEE2E2` | `--ds-color-danger-border: #FECACA` | 7,60:1 | 6,80:1 |
| **Informação** | `--ds-color-info: #0369A1` | `--ds-color-info-hover: #075985` | `--ds-color-info-text: #075985` | `--ds-color-info-soft: #F0F9FF` | `--ds-color-info-soft-strong: #E0F2FE` | `--ds-color-info-border: #BAE6FD` | 7,09:1 | 6,59:1 |

Contraste dos tons fortes com texto branco (botões e ícones): sucesso **5,02:1**, atenção **5,02:1**, erro **6,47:1** (hover **8,31:1**), informação **5,93:1**. Todos atendem WCAG AA para texto normal.

### 4.6 Regras de uso de cor

1. Use papéis (`--ds-color-*`), não HEX soltos, em código de aplicação.
2. Não comunique estado apenas por cor: acompanhe com texto, ícone ou descrição.
3. Não use as cores vivas da marca como texto pequeno sobre branco. Para texto, use tokens de texto, link ou tons fortes semânticos.
4. Reservas de marca (vermelho, amarelo, verde e azul institucionais) devem aparecer como acentos, faixas, gráficos ou ilustrações — não como decoração concorrente em todos os componentes. O vermelho não é usado como cor de ação: fica para acentos de marca e para erros/perigo.
5. O fundo padrão é `--ds-color-background`; superfícies de conteúdo são `--ds-color-surface`. Bordas e espaçamento estruturam a interface antes de sombras.
6. Toda combinação nova de cor precisa ser verificada com calculadora de contraste antes de publicar.

---

## 5. Tipografia

A família tipográfica oficial da Prefeitura não pode ser determinada com segurança apenas pelas logos. A tipografia abaixo é uma recomendação para interfaces, sujeita à validação institucional.

### 5.1 Família, pesos e entrelinhas

| Token | Valor |
|---|---|
| `--ds-font-family-base` | `"Inter", "Segoe UI", system-ui, -apple-system, BlinkMacSystemFont, Roboto, "Helvetica Neue", Arial, sans-serif` |
| `--ds-font-family-mono` | `"JetBrains Mono", "Cascadia Code", "SFMono-Regular", Consolas, "Liberation Mono", monospace` |
| `--ds-font-weight-regular` | `400` |
| `--ds-font-weight-medium` | `500` |
| `--ds-font-weight-semibold` | `600` |
| `--ds-font-weight-bold` | `700` |
| `--ds-line-height-tight` | `1.15` |
| `--ds-line-height-snug` | `1.3` |
| `--ds-line-height-normal` | `1.5` |
| `--ds-line-height-relaxed` | `1.65` |
| `--ds-letter-spacing-tight` | `-0.025em` |
| `--ds-letter-spacing-wide` | `0.05em` |

A fonte monoespaçada é usada em códigos, protocolos e exemplos técnicos. O corpo de texto usa entrelinha entre 1.5 e 1.65; títulos usam entrelinha entre 1.08 e 1.3.

### 5.2 Escala e classes utilitárias de texto

| Token de tamanho | px | Classes | Peso | Uso |
|---|---|---|---|---|
| `--ds-font-size-xs` | 12 px | `.ds-caption`, `.ds-overline` | 400 / 700 | Metadados, legendas, sobretítulos em caixa alta |
| `--ds-font-size-sm` | 14 px | `.ds-body-sm` | 400 | Texto auxiliar, tabelas, labels e descrições |
| `--ds-font-size-md` | 16 px | `.ds-body` | 400 | Texto padrão |
| `--ds-font-size-lg` | 18 px | `.ds-lead` | 400 | Destaques e texto introdutório |
| `--ds-font-size-xl` | 20 px | `.ds-h4` | 600 | Títulos de bloco e de modal |
| `--ds-font-size-2xl` | 24 px | `.ds-h3` | 600 | Títulos de seção e de card |
| `--ds-font-size-3xl` | 30 px | `.ds-h2` | 700 | Títulos de página |
| `--ds-font-size-4xl` | 36 px | `.ds-h1` | 700 | Cabeçalho de destaque |
| `--ds-font-size-display` | `clamp(2.25rem, 1.75rem + 2.25vw, 3.5rem)` (36 a 56 px) | `.ds-display` | 700 | Uso excepcional em páginas institucionais e capas |

- `.ds-h1` e `.ds-h2` reduzem para 30 px e 24 px, respectivamente, abaixo de 640 px (`max-width: 39.9375rem`).
- Classes de título definem `margin: 0` e `text-wrap: balance`; controle o ritmo vertical com `.ds-stack` ou espaçamento do contêiner.
- `.ds-h4` e `.ds-card__title` compartilham 18–20 px e peso 600; escolha o nível semântico correto (`h1`–`h6`) e aplique a classe visual correspondente, sem pular níveis.
- `.ds-overline` usa caixa alta, 12 px, peso 700 e `letter-spacing: 0.08em`; é decorativo e não deve carregar informação essencial sozinho.
- Ícones usam `.ds-icon` (20 px), `.ds-icon--sm` (16 px) ou `.ds-icon--lg` (24 px). Ícones decorativos recebem `aria-hidden="true"` e `focusable="false"`.

### 5.3 Regras de composição

- Um único `h1` por página; a hierarquia de títulos deve ser sequencial (`h1` → `h2` → `h3`).
- Evitar linhas longas: textos de leitura confortável ficam em torno de 60–75 caracteres por linha; descrições de estado vazio usam `max-width: 36ch`.
- Não usar placeholder como substituto de label.
- Não usar caixa alta em parágrafos longos; reserve-a para sobretítulos e cabeçalhos de tabela.

---

## 6. Espaçamento, layout, raios, sombras e movimento

### 6.1 Espaçamento — múltiplos de 4 px

| Token | Valor | Token | Valor |
|---|---|---|---|
| `--ds-space-0` | 0 | `--ds-space-8` | 32 px |
| `--ds-space-1` | 4 px | `--ds-space-10` | 40 px |
| `--ds-space-2` | 8 px | `--ds-space-12` | 48 px |
| `--ds-space-3` | 12 px | `--ds-space-16` | 64 px |
| `--ds-space-4` | 16 px | `--ds-space-20` | 80 px |
| `--ds-space-5` | 20 px | `--ds-space-24` | 96 px |
| `--ds-space-6` | 24 px | | |

Use os tokens de espaço em vez de valores arbitrários. Exceções óticas pequenas (por exemplo, `0.125rem` de ajuste de ícone) são aceitas apenas dentro de componentes da biblioteca.

### 6.2 Raios de borda

| Token | Valor | Uso típico |
|---|---|---|
| `--ds-radius-xs` | 2 px | Reserva para elementos muito pequenos |
| `--ds-radius-sm` | 4 px | Checkbox, foco de aba, skeleton, tags de foco |
| `--ds-radius-md` | 8 px | Botões, campos, alertas, blocos de conteúdo |
| `--ds-radius-lg` | 12 px | Cartões, tabelas, indicadores, modal em telas pequenas |
| `--ds-radius-xl` | 16 px | Modais em telas médias e grandes |
| `--ds-radius-2xl` | 24 px | Superfícies de destaque |
| `--ds-radius-full` | 9999 px | Badges, switches, avatares, ícones circulares |

### 6.3 Sombras

| Token | Valor | Uso |
|---|---|---|
| `--ds-shadow-xs` | `0 1px 2px rgb(15 23 42 / 0.06)` | Botão secundário, cartões discretos |
| `--ds-shadow-sm` | `0 1px 2px rgb(15 23 42 / 0.05), 0 1px 3px rgb(15 23 42 / 0.08)` | Cartões, tabelas, indicadores |
| `--ds-shadow-md` | `0 4px 12px rgb(15 23 42 / 0.08), 0 1px 3px rgb(15 23 42 / 0.05)` | Hover de cartão interativo |
| `--ds-shadow-lg` | `0 12px 28px rgb(15 23 42 / 0.14), 0 2px 6px rgb(15 23 42 / 0.06)` | Elementos flutuantes e link de pular para conteúdo |
| `--ds-shadow-xl` | `0 24px 48px rgb(15 23 42 / 0.2)` | Modais |

Sombras são discretas e comunicam elevação. Não use sombras fortes para compensar hierarquia mal definida.

### 6.4 Layout, contêineres e breakpoints

| Token | Valor | Descrição |
|---|---|---|
| `--ds-container-narrow` | 768 px | Conteúdo estreito, formulários e autenticação |
| `--ds-container-max` | 1200 px | Contêiner padrão (`.ds-container`) |
| `--ds-container-wide` | 1360 px | Painéis e tabelas largas (`.ds-container--wide`) |
| `--ds-container-padding` | `clamp(1rem, 4vw, 2rem)` | Respiro lateral fluido (16 a 32 px) |
| `--ds-header-height` | 64 px | Referência para cabeçalhos de sistema |
| `--ds-control-height-sm` | 36 px | Controles compactos (tabelas e barras densas) |
| `--ds-control-height-md` | 44 px | Altura padrão de controles (alvo de toque) |
| `--ds-control-height-lg` | 48 px | Ações de destaque e entrada |
| `--ds-icon-size-sm/md/lg` | 16 / 20 / 24 px | Tamanhos de ícone |
| `--ds-border-width` | 1 px | Borda estrutural padrão |
| `--ds-focus-width` / `--ds-focus-offset` | 3 px / 2 px | Anel de foco |

Breakpoints de referência (use os valores literais em `@media`, pois variáveis CSS não funcionam em media queries):

| Token | Valor | Uso prático na biblioteca |
|---|---|---|
| `--ds-breakpoint-sm` | 640 px | `40rem`: grades passam de 1 para 2 colunas; `.ds-h1` e `.ds-h2` reduzem |
| `--ds-breakpoint-md` | 768 px | `48rem`: referência para grades de catálogo e conteúdo intermediário |
| `--ds-breakpoint-lg` | 1024 px | `64rem`: grades de 3 e 4 colunas |
| `--ds-breakpoint-xl` | 1280 px | `80rem`: telas amplas |

Camadas (`z-index`): `--ds-z-base: 1`, `--ds-z-sticky: 20`, `--ds-z-dropdown: 30`, `--ds-z-overlay: 40`, `--ds-z-modal: 50`, `--ds-z-toast: 60`.

### 6.5 Movimento

| Token | Valor |
|---|---|
| `--ds-duration-fast` | `120ms` |
| `--ds-duration-base` | `180ms` |
| `--ds-duration-slow` | `280ms` |
| `--ds-ease-standard` | `cubic-bezier(0.2, 0, 0, 1)` |
| `--ds-ease-out` | `cubic-bezier(0, 0, 0.2, 1)` |

Movimento é funcional e curto: transições de cor e borda em botões, campos, abas e links; deslocamento de 1 px no active; entrada de modal com opacidade, deslocamento e escala discretos. Em `prefers-reduced-motion: reduce`, `components.css` zera animações e transições, desativa `scroll-behavior: smooth` e o JavaScript de referência usa rolagem instantânea.

### 6.6 Classes de layout

| Classe | Comportamento | Variáveis locais opcionais |
|---|---|---|
| `.ds-container` | Largura 100%, máximo 1200 px, centralizado, padding lateral fluido | — |
| `.ds-container--narrow` / `--wide` | Reduz para 768 px / amplia para 1360 px | — |
| `.ds-stack` | Coluna flex com espaçamento vertical consistente | `--ds-stack-gap` (padrão 16 px) |
| `.ds-cluster` | Linha flex com quebra e alinhamento central | `--ds-cluster-gap` (padrão 12 px) |
| `.ds-cluster--between` | Cluster com `justify-content: space-between` | — |
| `.ds-grid` | Grade de 1 coluna por padrão; filhos com `min-width: 0` | `--ds-grid-gap` (padrão 24 px) |
| `.ds-grid--2` | 2 colunas a partir de 640 px | — |
| `.ds-grid--3` | 2 colunas a partir de 640 px; 3 a partir de 1024 px | — |
| `.ds-grid--4` | 2 colunas a partir de 640 px; 4 a partir de 1024 px | — |
| `.ds-grid--auto` | Colunas automáticas com mínimo de 16 rem | `--ds-grid-min` (padrão 16 rem) |
| `.ds-divider` | `<hr>` de 1 px com margem vertical de 32 px | — |
| `.ds-page-header` | Cabeçalho de página com título, descrição e ações responsivas | — |

Exemplo de grade responsiva:

```html
<div class="ds-grid ds-grid--3">
  <article class="ds-card">…</article>
  <article class="ds-card">…</article>
  <article class="ds-card">…</article>
</div>
```

- Projete primeiro para telas pequenas e amplie progressivamente.
- Em celulares, empilhe cartões e permita rolagem horizontal apenas dentro de tabelas e listas de abas, nunca na página inteira.
- Evite larguras fixas que provoquem rolagem horizontal global. O catálogo foi verificado de 320 px a 1440 px sem overflow da página.

## 7. Contratos dos componentes

Todos os componentes vivem em `components.css` dentro da camada `ds.components` (com exceção de base, layout e utilitários, nas camadas correspondentes). O catálogo `ui-kit.html` mostra cada um em uso. Convenções gerais:

- Use **`<button type="button">`** para ações que não enviam formulário; use `type="submit"` apenas no botão de envio.
- Todo controle interativo deve ser alcançável e operável por teclado, com foco visível (`:focus-visible`).
- Ícones decorativos recebem `aria-hidden="true" focusable="false"`; botões somente com ícone recebem `aria-label` ou texto visualmente oculto.
- Estados nunca são comunicados apenas por cor.
- Atributos `data-*` descritos abaixo pertencem ao JavaScript de referência do catálogo. A biblioteca CSS não depende deles, exceto quando indicado.

### 7.1 Botões

**Finalidade:** acionar uma ação ou navegar com aparência de ação. A classe base `.ds-btn` produz o botão **secundário**; os modificadores alteram variáveis locais `--_btn-*`.

| Classe / atributo | Efeito |
|---|---|
| `.ds-btn` | Base secundária: superfície branca, borda `--ds-color-border-strong`, texto `--ds-neutral-800`, altura mínima 44 px, padding 16 px, texto 14 px semibold, raio 8 px |
| `.ds-btn--primary` | Ação principal: fundo `#056B93`, texto branco, hover `#075B7C`, active `#06465F` |
| `.ds-btn--ghost` | Baixa ênfase: fundo transparente, sem borda, texto `--ds-neutral-700`, hover neutro |
| `.ds-btn--danger` | Ação destrutiva: fundo `#B91C1C`, hover `#991B1B`, active `#7F1D1D`, texto branco |
| `.ds-btn--sm` | Altura 36 px, padding lateral 12 px, ícone 16 px — tabelas e barras densas |
| `.ds-btn--lg` | Altura 48 px, padding lateral 24 px, texto 16 px — chamadas principais |
| `.ds-btn--icon` | Botão quadrado (44 px; 36 px com `--sm`; 48 px com `--lg`), sem padding lateral; exige rótulo acessível |
| `.ds-btn--block` | Largura 100% do contêiner |
| `disabled` ou `aria-disabled="true"` | Aparência desabilitada, sem sombra, cursor `not-allowed`; com `aria-disabled`, o JavaScript precisa bloquear a ação |
| `aria-busy="true"` | Cursor de progresso e `pointer-events: none`; combinar com spinner e texto de progresso |
| `aria-pressed="true"` | Estado selecionado de botão alternável: fundo `--ds-color-primary-soft`, borda primária, texto `--ds-color-primary-hover` (não se aplica a `--primary`/`--danger`) |

**Estados obrigatórios:** padrão, hover, focus-visible, active, disabled e loading. O foco usa contorno de 3 px em `--ds-color-focus` com deslocamento de 2 px.

```html
<button class="ds-btn ds-btn--primary" type="button">Salvar alterações</button>
<button class="ds-btn" type="button">Cancelar</button>
<button class="ds-btn ds-btn--ghost" type="button">
  <svg class="ds-icon" aria-hidden="true" focusable="false"><use href="#i-eye"/></svg>
  Visualizar histórico
</button>
<button class="ds-btn ds-btn--danger" type="button">Excluir registro</button>

<button class="ds-btn ds-btn--secondary ds-btn--icon" type="button" aria-label="Editar registro">
  <svg class="ds-icon" aria-hidden="true" focusable="false"><use href="#i-edit"/></svg>
</button>

<button class="ds-btn ds-btn--primary" type="button" aria-busy="true">
  <span class="ds-spinner ds-spinner--sm ds-spinner--on-primary" aria-hidden="true"></span>
  Salvando...
</button>
```

**Boas práticas:**

- Um único botão primário por contexto de decisão.
- Texto curto, iniciado por verbo quando possível; evite “OK” e “Cancelar” genéricos em ações de consequência.
- Não use `--danger` para ações reversíveis; reserve-o para exclusão ou risco.
- Em envios reais, bloqueie cliques repetidos no JavaScript e anuncie o resultado também em texto.
- Em `aria-busy="true"`, mantenha o rótulo compreensível (“Salvando...”) e não dependa só do spinner.

### 7.2 Grupos de botões e botões alternáveis

| Classe / atributo | Efeito |
|---|---|
| `.ds-btn-group` | Agrupa botões em linha com quebra e espaçamento de 8 px |
| `.ds-btn-group--joined` | Grupo segmentado sem espaços, com bordas compartilhadas e cantos arredondados nas pontas |
| `role="group"` + `aria-label` | Nomeia o conjunto para leitores de tela |
| `button[aria-pressed]` + `data-toggle-group` | Grupo em que apenas um botão fica com `aria-pressed="true"` |

```html
<div class="ds-btn-group ds-btn-group--joined" role="group" aria-label="Modo de visualização" data-toggle-group>
  <button class="ds-btn ds-btn--sm" type="button" aria-pressed="true">Lista</button>
  <button class="ds-btn ds-btn--sm" type="button" aria-pressed="false">Quadro</button>
  <button class="ds-btn ds-btn--sm" type="button" aria-pressed="false">Relatório</button>
</div>
```

O grupo alternável usa `aria-pressed`, não `role="tab"` nem `aria-selected`. Para navegação entre painéis com teclado por setas, use Abas (7.9). Em grupos segmentados, mantenha rótulos visíveis e não abuse de mais de quatro opções.

### 7.3 Formulários

**Finalidade:** coletar dados com rótulos claros, dicas, erros próximos ao campo e foco previsível.

| Classe / elemento | Contrato |
|---|---|
| `.ds-form` | Empilha campos e blocos com espaçamento de 24 px |
| `.ds-field` | Coluna para label, controle, dica e erro; `min-width: 0` |
| `.ds-label` | Label visível, 14 px semibold; `for` deve apontar para o `id` do controle |
| `.ds-label__required` | Asterisco visual (`*`); deve acompanhar `required` no controle e texto que explique obrigatoriedade |
| `.ds-label__optional` | Marca “(opcional)” em peso regular e cor mutada |
| `.ds-field__hint` | Texto de apoio, 14 px, cor mutada; conectado ao campo por `aria-describedby` |
| `.ds-field__error` | Mensagem de erro em `--ds-color-danger-text`, com ícone; usar `hidden` quando não houver erro e conectar por `aria-describedby` |
| `.ds-input` | Campo de texto de linha única; 44 px de altura; borda `--ds-color-border-strong` |
| `.ds-select` | Select nativo estilizado, seta própria em SVG inline; 44 px de altura |
| `.ds-textarea` | Área de texto com altura mínima de 7 rem e redimensionamento apenas vertical |
| `.ds-fieldset` / `.ds-legend` | Agrupa rádios, checkboxes ou switches com título semântico; não usar `div` com texto solto |
| `.ds-choice-list` / `.ds-choice-list--inline` | Lista vertical ou em linha de opções |
| `.ds-check` | Label clicável que envolve controle e texto; alinhamento pelo topo |
| `.ds-check__control` + `.ds-checkbox` ou `.ds-radio` | Controle nativo customizado (20 px), com marca de seleção ou ponto interno; foco visível |
| `.ds-check__text`, `.ds-check__label`, `.ds-check__description` | Texto principal e descrição auxiliar da opção |
| `.ds-switch` | Label do interruptor; contém `.ds-switch__input` (`type="checkbox" role="switch"`), `.ds-switch__track` e `.ds-switch__label` |

**Estados dos campos:** padrão, hover, foco (`:focus`, com borda e halo na cor de foco), `aria-invalid="true"` (borda e halo de erro), `readonly`, `disabled` e preenchido. Placeholder usa `--ds-color-text-placeholder`; nunca substitui o label.

```html
<div class="ds-field">
  <label class="ds-label" for="email">E-mail institucional <span class="ds-label__required" aria-hidden="true">*</span></label>
  <input class="ds-input" id="email" name="email" type="email" autocomplete="email"
         required aria-describedby="email-dica email-erro" aria-invalid="true">
  <p class="ds-field__hint" id="email-dica">Use o e-mail funcional ou pessoal de contato.</p>
  <p class="ds-field__error" id="email-erro">
    <svg class="ds-icon" aria-hidden="true" focusable="false"><use href="#i-x-circle"/></svg>
    <span>Informe um e-mail válido, como nome@dominio.gov.br.</span>
  </p>
</div>

<fieldset class="ds-fieldset">
  <legend class="ds-legend">Prioridade</legend>
  <div class="ds-choice-list ds-choice-list--inline">
    <label class="ds-check">
      <input class="ds-check__control ds-radio" type="radio" name="prioridade" value="normal" checked>
      <span class="ds-check__text"><span class="ds-check__label">Normal</span></span>
    </label>
    <label class="ds-check">
      <input class="ds-check__control ds-radio" type="radio" name="prioridade" value="urgente">
      <span class="ds-check__text"><span class="ds-check__label">Urgente</span></span>
    </label>
  </div>
</fieldset>

<label class="ds-switch">
  <input class="ds-switch__input" type="checkbox" role="switch">
  <span class="ds-switch__track" aria-hidden="true"></span>
  <span class="ds-switch__label">Avisos por SMS</span>
</label>
```

**Contrato de validação (JavaScript de referência):**

- O formulário de demonstração usa `novalidate` e valida no `submit`, permitindo mensagens consistentes e foco no primeiro campo inválido.
- Regras do exemplo “Registrar manifestação”: nome com pelo menos 3 caracteres; e-mail obrigatório em formato válido (`/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/`); secretaria obrigatória; descrição com pelo menos 20 caracteres; aceite marcado.
- Para cada campo inválido: mostrar `.ds-field__error` (remover `hidden`), atualizar o texto, definir `aria-invalid="true"`; para campo válido: ocultar o erro e remover `aria-invalid`.
- Exibir um alerta `role="alert"` com o resumo (`Revise os campos destacados`) e a quantidade de campos a corrigir; mover o foco para o primeiro campo inválido.
- Se válido: limpar o formulário, ocultar erros e mostrar alerta de sucesso com `tabindex="-1"` e foco programático. O texto de demonstração deixa explícito que nenhum dado foi enviado.
- O evento `reset` limpa erros e oculta o alerta.
- Nunca limpar os campos quando a validação falhar; o cidadão não deve redigitar dados.
- Validação no cliente não substitui validação no servidor.

**Acessibilidade:** todo campo tem label visível e associado; erros são textuais, não apenas coloridos; agrupamentos usam `fieldset`/`legend`; switches usam `role="switch"` sobre checkbox nativo; ícones de erro são decorativos porque o texto ao lado comunica o problema.

### 7.4 Badges

Etiqueta não interativa para status, contagem ou classificação curta.

| Classe | Aparência |
|---|---|
| `.ds-badge` | Neutra: fundo `#F1F5F9`, texto `#334155`, borda `#E2E8F0` (9,45:1) |
| `.ds-badge--primary` | Fundo `#CFF0FC`, texto `#075B7C`, borda `#A5E3F9` (6,27:1) |
| `.ds-badge--success` | Fundo `#DCFCE7`, texto `#166534`, borda `#BBF7D0` (6,49:1) |
| `.ds-badge--warning` | Fundo `#FEF3C7`, texto `#92400E`, borda `#FDE68A` (6,37:1) |
| `.ds-badge--danger` | Fundo `#FEE2E2`, texto `#991B1B`, borda `#FECACA` (6,80:1) |
| `.ds-badge--info` | Fundo `#E0F2FE`, texto `#075985`, borda `#BAE6FD` (6,59:1) |
| `.ds-badge__dot` | Ponto de 6 px na cor do texto; reforço visual opcional |

```html
<span class="ds-badge ds-badge--success"><span class="ds-badge__dot"></span>Vigente</span>
<span class="ds-badge ds-badge--warning"><span class="ds-badge__dot"></span>A vencer</span>
```

Use texto que carregue o significado (“Vigente”, “A vencer”, “Indeferido”). Badge não é botão e não deve ser usada como único indicador de estado em contextos críticos.

### 7.5 Alertas

Mensagem persistente na própria página, com ícone, título opcional e corpo.

| Classe | Uso |
|---|---|
| `.ds-alert` | Informação (padrão): azul, `role="status"` ou `role="alert"` conforme urgência |
| `.ds-alert--success` | Confirmação de operação concluída |
| `.ds-alert--warning` | Aviso ou ação necessária não crítica |
| `.ds-alert--danger` | Falha, bloqueio ou erro que impede a conclusão |
| `.ds-alert__icon` | Ícone de 20 px na cor de destaque do estado |
| `.ds-alert__content` | Área de texto; contém `.ds-alert__title` e parágrafos |

```html
<div class="ds-alert ds-alert--warning" role="status">
  <svg class="ds-alert__icon" aria-hidden="true" focusable="false"><use href="#i-alert-triangle"/></svg>
  <div class="ds-alert__content">
    <p class="ds-alert__title">Documento pendente</p>
    <p>Anexe o comprovante de residência para concluir a solicitação. O prazo permanece o mesmo.</p>
  </div>
</div>
```

- Use `role="alert"` apenas para erros que exigem atenção imediata; para avisos e confirmações, prefira `role="status"` ou `aria-live="polite"`.
- Alertas inline são para mensagens persistentes. Confirmações rápidas e transitórias exigem Toast, que está no roadmap (seção 11).
- A borda esquerda de 4 px e o fundo suave reforçam o estado, mas o texto e o ícone são obrigatórios.

### 7.6 Cards e indicadores

**Card de conteúdo** (`.ds-card`): superfície branca, borda neutra, raio 12 px, sombra discreta e `overflow: hidden`.

| Classe | Papel |
|---|---|
| `.ds-card__header` | Cabeçalho com padding superior/lateral de 24 px; ícone ou badge à direita |
| `.ds-card__heading` | Agrupa sobretítulo e título |
| `.ds-card__eyebrow` | Sobretítulo em caixa alta, cor `--ds-color-primary-hover` |
| `.ds-card__title` | Título do card (18 px, semibold) |
| `.ds-card__description` | Descrição curta em cor mutada |
| `.ds-card__icon` | Bloco de 44 px com fundo primário suave e ícone |
| `.ds-card__body` | Corpo com padding de 20 px × 24 px e `flex: 1` |
| `.ds-card__footer` | Rodapé com borda superior, fundo `#F8FAFC` e ações alinhadas à direita |
| `.ds-card__footer--between` | Distribui metadado à esquerda e ação/CTA à direita |
| `.ds-card__meta` | Metadado em 12 px e cor mutada |
| `.ds-card__cta` | Chamada visual interna com ícone; o card interativo inteiro é o link |
| `.ds-card--interactive` | Aplicada ao próprio `<a>` (ou `<button>`); eleva o card no hover, muda a borda e anima o ícone do CTA |

```html
<article class="ds-card">
  <div class="ds-card__header">
    <div class="ds-card__heading">
      <p class="ds-card__eyebrow">Serviço</p>
      <h3 class="ds-card__title">Emissão de certidões</h3>
    </div>
  </div>
  <div class="ds-card__body">
    <p class="ds-body-sm ds-text-muted">Solicite certidões municipais pela internet.</p>
  </div>
  <div class="ds-card__footer ds-card__footer--between">
    <span class="ds-card__meta">Gratuito</span>
    <a class="ds-btn ds-btn--primary ds-btn--sm" href="/certidoes">Acessar serviço</a>
  </div>
</article>

<a class="ds-card ds-card--interactive" href="/licitacoes">
  <div class="ds-card__header">
    <span class="ds-card__icon" aria-hidden="true">
      <svg class="ds-icon" focusable="false"><use href="#i-file-text"/></svg>
    </span>
  </div>
  <div class="ds-card__body">
    <p class="ds-card__eyebrow">Transparência</p>
    <h3 class="ds-card__title">Licitações e contratos</h3>
    <p class="ds-card__description">Consulte contratos vigentes, fornecedores e prazos.</p>
  </div>
  <div class="ds-card__footer ds-card__footer--between">
    <span class="ds-card__meta">Atualizado hoje</span>
    <span class="ds-card__cta">Ver contratos <svg class="ds-icon" aria-hidden="true" focusable="false"><use href="#i-arrow-right"/></svg></span>
  </div>
</a>
```

**Regra de ouro:** nunca aninhe botão ou link dentro de um card que já é `<a>` ou `<button>`. Se o card precisa de múltiplas ações, use um card comum com ações no rodapé. No card inteiramente clicável, não use `aria-label` que omita o texto visível; deixe o nome acessível ser composto pelo conteúdo ou use um rótulo que contenha todo o texto visível.

**Indicadores** (`.ds-stat`): bloco para métrica única.

| Classe | Papel |
|---|---|
| `.ds-stat` | Superfície com padding de 24 px, borda, raio 12 px e sombra discreta |
| `.ds-stat__top` | Linha com rótulo à esquerda e ícone à direita |
| `.ds-stat__label` | Nome da métrica, 14 px semibold |
| `.ds-stat__icon` | Quadrado de 40 px com fundo primário suave; variantes `--success`, `--info`, `--warning` |
| `.ds-stat__value` | Valor principal em 30 px bold, `tabular-nums` |
| `.ds-stat__meta` | Contexto/comparação em 14 px mutado |
| `.ds-trend` | Variação em verde de sucesso; `--danger` para queda negativa e `--neutral` para sem carga semântica |

Não use cor nem seta sozinhas para indicar melhora ou piora: escreva a comparação (“12% em relação ao mês anterior”, “mais rápido que em novembro”).

**Indicadores compactos** (`.ds-indicator-group` + `.ds-indicator`): grupo plano para resumo rápido de métricas, sem cartão individual por item. Use quando o contexto já está dentro de um card/seção e o objetivo é reduzir altura.

| Classe | Papel |
|---|---|
| `.ds-indicator-group` | Container em grid horizontal (`auto-fit`), compacto, com `gap` reduzido |
| `.ds-indicator` | Item com conteúdo centralizado |
| `.ds-indicator__value` | Número em destaque (24 px, bold, `tabular-nums`) |
| `.ds-indicator__label` | Legenda curta, menor e muted |
| `.ds-indicator--danger` / `--warning` / `--success` / `--info` | Cor semântica do valor |
| `.ds-indicator-group--divided` | Variante com divisórias verticais entre os itens |

```html
<div class="ds-indicator-group" aria-label="Resumo de chamados">
  <div class="ds-indicator">
    <strong class="ds-indicator__value">12</strong>
    <span class="ds-indicator__label">Total</span>
  </div>
  <div class="ds-indicator ds-indicator--danger">
    <strong class="ds-indicator__value">3</strong>
    <span class="ds-indicator__label">Abertos</span>
  </div>
  <div class="ds-indicator ds-indicator--warning">
    <strong class="ds-indicator__value">4</strong>
    <span class="ds-indicator__label">Em andamento</span>
  </div>
  <div class="ds-indicator ds-indicator--success">
    <strong class="ds-indicator__value">5</strong>
    <span class="ds-indicator__label">Resolvidos</span>
  </div>
</div>
```

### 7.7 Tabelas

**Finalidade:** exibir dados tabulares com cabeçalho distinto, alinhamento por tipo e rolagem horizontal contida.

| Classe / atributo | Contrato |
|---|---|
| `.ds-table-wrap` | Contêiner com borda, raio 12 px, `overflow: hidden` e `position: relative` (contém elementos absolutamente posicionados, como textos `.ds-sr-only`) |
| `.ds-table-scroll` | Área com `overflow-x: auto`, `overscroll-behavior-x: contain`; recebe `role="region"`, `aria-label` e `tabindex="0"` para rolagem por teclado |
| `.ds-table` | Tabela com `width: 100%`, `border-collapse: collapse` e texto de 14 px |
| `.ds-table--wide` | Largura mínima de 48 rem (768 px) para forçar rolagem interna em telas pequenas |
| `.ds-table--compact` | Reduz o padding vertical das células |
| `.ds-table__num` | Alinhamento à direita, `tabular-nums` e `white-space: nowrap` |
| `.ds-table__primary` / `.ds-table__secondary` | Texto principal em negrito e linha secundária mutada na mesma célula |
| `.ds-table__nowrap` | Impede quebra de linha em conteúdos curtos, como datas |
| `.ds-table__sort` | Botão dentro de `<th>` para ordenar; `--num` alinha o conteúdo à direita |
| `.ds-table__sort-icon` | Seta de ordenação; gira 180° quando `aria-sort="descending"` |
| `th[aria-sort]` | `ascending`, `descending` ou `none`; apenas uma coluna ordenada por vez |
| `.ds-table__actions` | Agrupa ações de linha à direita; botões de ícone exigem `aria-label` com o registro |
| `.ds-table-footer` / `.ds-table-footer__count` | Rodapé com contagem e ação auxiliar (ex.: limpar busca) |

```html
<div class="ds-table-wrap">
  <div class="ds-table-scroll" role="region" aria-label="Tabela de contratos. Use as setas horizontais para rolar." tabindex="0">
    <table class="ds-table ds-table--wide">
      <caption class="ds-sr-only">Contratos administrativos, com número, fornecedor, vigência, valor e status.</caption>
      <thead>
        <tr>
          <th scope="col" aria-sort="ascending">
            <button class="ds-table__sort" type="button" data-sort-key="0" data-sort-type="text">
              Contrato
              <svg class="ds-table__sort-icon" aria-hidden="true" focusable="false"><use href="#i-arrow-up"/></svg>
            </button>
          </th>
          <th scope="col">Fornecedor</th>
          <th scope="col" class="ds-table__num">
            <button class="ds-table__sort ds-table__sort--num" type="button" data-sort-key="2" data-sort-type="number">
              Valor mensal
              <svg class="ds-table__sort-icon" aria-hidden="true" focusable="false"><use href="#i-arrow-up"/></svg>
            </button>
          </th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td><span class="ds-table__primary">001/2026</span><span class="ds-table__secondary">Pregão eletrônico 014/2025</span></td>
          <td>Construtora Serra Verde Ltda.</td>
          <td class="ds-table__num" data-sort-value="184500">R$ 184.500,00</td>
        </tr>
      </tbody>
    </table>
  </div>
  <div class="ds-table-footer">
    <p class="ds-table-footer__count" role="status" aria-live="polite">Exibindo 1 de 1 contrato</p>
  </div>
</div>
```

**Comportamento de referência no catálogo:**

- Busca por texto normalizado (sem acentos, maiúsculas/minúsculas ou espaços nas pontas) em todas as células.
- Ordenação por texto ou número (`data-sort-type="text|number"`); para números, lê `data-sort-value` da célula e usa `parseFloat`.
- Ao filtrar para zero resultados, a região de rolagem é ocultada, o `.ds-empty` interno aparece e a contagem anuncia “Nenhum contrato encontrado”.
- Quando há busca ativa, o botão “Limpar busca” do rodapé aparece; ao limpar, o foco retorna ao campo de busca.
- O botão de olho em cada linha preenche o modal de detalhes e o abre com foco gerenciado.

**Acessibilidade e responsividade:**

- Use `<caption>` (pode ser visualmente oculto com `.ds-sr-only`) e `scope="col"` nos cabeçalhos.
- Cabeçalhos ordenáveis usam `<button>` real dentro de `<th>` e `aria-sort` no `<th>`.
- Em telas pequenas, a tabela rola dentro de `.ds-table-scroll`; a página inteira não deve rolar horizontalmente. O catálogo exibe uma dica de deslize abaixo da tabela.
- Prefira colunas essenciais ou uma visualização alternativa em celulares quando isso reduzir esforço de rolagem.
- Paginação e filtros são componentes separados (7.11 e 7.3) e devem ser combinados quando o volume justificar.

### 7.8 Modais

**Finalidade:** interromper o fluxo apenas para decisões que exigem atenção, confirmações destrutivas, formulários curtos ou detalhes que não cabem na página. O componente usa o elemento nativo `<dialog>` com `showModal()`.

| Classe / atributo | Contrato |
|---|---|
| `dialog.ds-modal` | Diálogo modal; largura máxima definida por `--ds-modal-width` (padrão 35 rem); `max-height: calc(100dvh - 2rem)`; rolagem interna no corpo |
| `.ds-modal--sm` | Largura de 26 rem — confirmações curtas e exclusões |
| `.ds-modal--md` | Largura de 35 rem — padrão |
| `.ds-modal--lg` | Largura de 48 rem — formulários e detalhes extensos |
| `.ds-modal--danger` | Sobretítulo em cor de perigo |
| `.ds-modal__header` / `__heading` | Cabeçalho com sobretítulo, título e botão de fechar |
| `.ds-modal__eyebrow` | Sobretítulo opcional em caixa alta |
| `.ds-modal__title` | Título do diálogo; deve ser referenciado por `aria-labelledby` |
| `.ds-modal__body` | Corpo com rolagem vertical própria e `overscroll-behavior: contain` |
| `.ds-modal__footer` | Rodapé com ações alinhadas à direita; em telas ≤ 480 px vira coluna e os botões ocupam 100% |
| `dialog::backdrop` | Fundo `rgb(15 23 42 / 0.58)` com desfoque de 3 px e fade de entrada |
| `body:has(.ds-modal[open])` | Trava a rolagem da página enquanto houver diálogo aberto |

```html
<dialog class="ds-modal ds-modal--sm ds-modal--danger" id="modal-exclusao"
        aria-labelledby="modal-exclusao-titulo" aria-describedby="modal-exclusao-descricao">
  <div class="ds-modal__header">
    <div class="ds-modal__heading">
      <p class="ds-modal__eyebrow">Ação irreversível</p>
      <h2 class="ds-modal__title" id="modal-exclusao-titulo">Excluir este rascunho?</h2>
    </div>
    <button class="ds-btn ds-btn--ghost ds-btn--icon ds-btn--sm" type="button" data-modal-close aria-label="Fechar modal">
      <svg class="ds-icon" aria-hidden="true" focusable="false"><use href="#i-x"/></svg>
    </button>
  </div>
  <div class="ds-modal__body" id="modal-exclusao-descricao">
    <p>O rascunho e todos os anexos serão removidos permanentemente.</p>
    <p>Esta ação não pode ser desfeita.</p>
  </div>
  <div class="ds-modal__footer">
    <button class="ds-btn" type="button" data-modal-close autofocus>Manter rascunho</button>
    <button class="ds-btn ds-btn--danger" type="button" data-modal-close data-modal-confirm="Rascunho excluído (demonstração).">Excluir definitivamente</button>
  </div>
</dialog>

<button class="ds-btn ds-btn--danger" type="button" data-modal-open="modal-exclusao">Confirmar exclusão</button>
```

**Contrato de interação (JavaScript de referência):**

- `[data-modal-open="id"]` chama `showModal()`, guarda o gatilho em `modal._dsTrigger` e foca o elemento `[autofocus]` interno (ação segura).
- `[data-modal-close]` fecha o diálogo via `modal.close()`. Se o botão tiver `data-modal-confirm`, uma mensagem de demonstração é exibida no status da página.
- Clique no backdrop (fora dos limites do diálogo) fecha; clique dentro do conteúdo não fecha.
- `Esc` fecha nativamente (evento `cancel` do `<dialog>`). O foco fica contido no diálogo pelo comportamento nativo e retorna ao gatilho no evento `close`.
- Para ações destrutivas, o foco inicial fica na alternativa segura (“Manter rascunho”/“Voltar”), não na ação de risco.
- Para fluxos com dados não salvos, considere não fechar por `Esc`/backdrop: cancele o evento `cancel` ou não use o fechamento por backdrop.

**Boas práticas:** título e propósito explícitos; verbos específicos nas ações (“Encerrar atendimento”, “Excluir rascunho”); largura proporcional ao conteúdo; nunca aninhar modais; para mensagens persistentes, prefira alertas inline. O botão de fechar no cabeçalho recebe `aria-label` e o diálogo recebe `aria-labelledby` (e `aria-describedby` quando houver texto explicativo).

### 7.9 Abas

**Finalidade:** alternar entre painéis de conteúdo relacionados sem sair da página.

| Classe / atributo | Contrato |
|---|---|
| `.ds-tabs` | Contêiner vertical; recebe `data-tabs` para o comportamento de referência |
| `.ds-tabs__list` | Lista horizontal com rolagem interna (`overflow-x: auto`); `role="tablist"` e `aria-label` |
| `.ds-tabs__tab` | Aba (`<button role="tab">`); 44 px de altura mínima, indicador inferior de 3 px quando selecionada |
| `aria-selected` | `"true"` na aba ativa; `"false"` nas demais |
| `tabindex` | `0` na aba ativa; `-1` nas demais (padrão de foco itinerante) |
| `aria-controls` | `id` do painel correspondente |
| `.ds-tabs__panel` | Painel (`role="tabpanel"`), `aria-labelledby` apontando para a aba, `tabindex="0"` e `hidden` quando inativo |

```html
<div class="ds-tabs" data-tabs>
  <div class="ds-tabs__list" role="tablist" aria-label="Detalhes da licença">
    <button class="ds-tabs__tab" type="button" role="tab" id="tab-resumo"
            aria-controls="painel-resumo" aria-selected="true" tabindex="0">Resumo</button>
    <button class="ds-tabs__tab" type="button" role="tab" id="tab-documentos"
            aria-controls="painel-documentos" aria-selected="false" tabindex="-1">Documentos</button>
  </div>
  <div class="ds-tabs__panel" id="painel-resumo" role="tabpanel" aria-labelledby="tab-resumo" tabindex="0">
    Conteúdo do resumo.
  </div>
  <div class="ds-tabs__panel" id="painel-documentos" role="tabpanel" aria-labelledby="tab-documentos" tabindex="0" hidden>
    Conteúdo dos documentos.
  </div>
</div>
```

**Teclado (JavaScript de referência):** clique ativa a aba sem mover o foco à força; `ArrowRight` e `ArrowLeft` movem o foco com retorno circular e ativam a aba; `Home` vai à primeira; `End` vai à última. A ativação é automática ao mover o foco, adequada para painéis leves. Em listas muito longas, a lista rola horizontalmente dentro de `.ds-tabs__list`.

### 7.10 Breadcrumb (trilha de navegação)

| Classe / atributo | Contrato |
|---|---|
| `<nav aria-label="…">` | Nomeia a trilha de navegação |
| `.ds-breadcrumb` | Lista ordenada em linha, com quebra e separador “/” inserido por CSS entre itens |
| `.ds-breadcrumb__item` | Item da lista |
| `.ds-breadcrumb__link` | Link para níveis anteriores; cor de link, sem sublinhado até o hover |
| `.ds-breadcrumb__current` | Página atual, texto secundário semibold e `aria-current="page"`; não é link |

```html
<nav aria-label="Trilha de navegação">
  <ol class="ds-breadcrumb">
    <li class="ds-breadcrumb__item"><a class="ds-breadcrumb__link" href="/">Início</a></li>
    <li class="ds-breadcrumb__item"><a class="ds-breadcrumb__link" href="/servicos">Serviços</a></li>
    <li class="ds-breadcrumb__item"><span class="ds-breadcrumb__current" aria-current="page">Licença para eventos</span></li>
  </ol>
</nav>
```

O separador “/” é gerado por CSS e não é lido como conteúdo adicional relevante. Mantenha a trilha curta e na ordem hierárquica.

### 7.11 Paginação

| Classe / atributo | Contrato |
|---|---|
| `<nav aria-label="Paginação de resultados">` | Nomeia a navegação |
| `.ds-pagination` | Linha com quebra e espaçamento de 4 px; recebe `data-pagination` no exemplo |
| `.ds-pagination__item` | Botão (ou link) de página/ação; 44 px de altura mínima e largura mínima; item atual com `aria-current="page"` |
| `data-page="n"` | Número da página no JavaScript de referência |
| `data-page-action="prev"` / `"next"` | Ações anterior/próxima; `disabled` nas pontas |
| `.ds-pagination__ellipsis` | Reticências visuais (`aria-hidden="true"`) para páginas omitidas |
| Status `role="status" aria-live="polite"` | Anuncia “Página X de 10 · 96 registros” (o total é lido de `data-total-records`) |

```html
<nav aria-label="Paginação de resultados">
  <div class="ds-pagination" data-pagination data-total-records="96">
    <button class="ds-pagination__item" type="button" data-page-action="prev" aria-label="Página anterior" disabled>
      <svg class="ds-icon" aria-hidden="true" focusable="false"><use href="#i-chevron-left"/></svg>
      Anterior
    </button>
    <button class="ds-pagination__item" type="button" data-page="1" aria-current="page" aria-label="Página 1">1</button>
    <button class="ds-pagination__item" type="button" data-page="2" aria-label="Página 2">2</button>
    <button class="ds-pagination__item" type="button" data-page="3" aria-label="Página 3">3</button>
    <span class="ds-pagination__ellipsis" aria-hidden="true">…</span>
    <button class="ds-pagination__item" type="button" data-page="10" aria-label="Página 10">10</button>
    <button class="ds-pagination__item" type="button" data-page-action="next" aria-label="Próxima página">
      Próxima
      <svg class="ds-icon" aria-hidden="true" focusable="false"><use href="#i-chevron-right"/></svg>
    </button>
  </div>
  <p role="status" aria-live="polite">Página 1 de 10 · 96 registros</p>
</nav>
```

No exemplo, as páginas visíveis são 1, 2, 3 e 10; “Próxima” avança para a próxima página disponível (de 3 para 10) e “Anterior” retorna para a anterior disponível. Em um sistema real, adapte o JavaScript para gerar a janela de páginas a partir do total de registros. A página atual nunca é apenas colorida: recebe `aria-current="page"`. Os botões anterior/próxima ficam `disabled` na primeira e na última página.

### 7.12 Acordeão

**Finalidade:** revelar respostas ou seções sob demanda usando `<details>`/`<summary>` nativos, sem JavaScript.

| Classe / atributo | Contrato |
|---|---|
| `details.ds-accordion` | Item com borda, raio 8 px e fundo branco; o atributo `name` igual em vários itens torna a abertura exclusiva (acordeão) |
| `summary.ds-accordion__trigger` | Cabeçalho clicável com altura mínima de 56 px, texto semibold e ícone à direita; marcador nativo ocultado |
| `.ds-accordion__icon` | Seta que gira 180° quando o item está aberto |
| `.ds-accordion__content` | Conteúdo com padding lateral/inferior de 20 px e texto secundário |

```html
<details class="ds-accordion" name="faq-demo" open>
  <summary class="ds-accordion__trigger">
    Como acompanho o andamento de uma solicitação?
    <svg class="ds-accordion__icon" aria-hidden="true" focusable="false"><use href="#i-chevron-down"/></svg>
  </summary>
  <div class="ds-accordion__content">
    <p>Informe o número do protocolo na página de acompanhamento.</p>
  </div>
</details>
```

**Teclado e semântica:** `Tab` alcança o `summary`; `Enter` e `Espaço` alternam aberto/fechado; o estado expandido é exposto nativamente. Se o sumário fizer parte de um índice hierárquico, envolva cada `<details>` em um título (`h2`–`h4`) sem perder o `summary` como gatilho. Não use acordeão para conteúdo essencial que precisa estar visível para todos.

### 7.13 Carregamento, esqueleto e estado vazio

| Classe / atributo | Contrato |
|---|---|
| `.ds-spinner` | Indicador circular de 20 px com animação de rotação; `aria-hidden="true"` quando acompanhado de texto |
| `.ds-spinner--sm` / `--lg` | 16 px / 32 px (este com borda de 3 px) |
| `.ds-spinner--muted` | Trilha neutra e topo em texto mutado |
| `.ds-spinner--on-primary` | Trilha branca translúcida e topo branco para uso em botões primários |
| `.ds-loading` | Linha com spinner e texto de status (`role="status"`) |
| `.ds-skeleton` | Bloco de 14 px com gradiente animado de shimmer; `--title` (20 px) e `--circle` (40 px) |
| `.ds-skeleton-stack` | Coluna com espaçamento de 12 px para vários esqueletos |
| `.ds-empty` | Estado vazio centralizado com ícone, título, descrição e ações opcionais; `--compact` reduz o padding |
| `.ds-empty__icon` | Círculo de 56 px com fundo neutro e ícone de 24 px |
| `.ds-empty__title` / `__description` / `__actions` | Título, descrição (máx. 36 caracteres por linha) e grupo de ações |

```html
<div class="ds-loading" role="status">
  <span class="ds-spinner" aria-hidden="true"></span>
  <span>Carregando indicadores…</span>
</div>

<div class="ds-skeleton-stack" aria-hidden="true">
  <span class="ds-skeleton ds-skeleton--title"></span>
  <span class="ds-skeleton"></span>
</div>

<div class="ds-empty ds-empty--compact">
  <span class="ds-empty__icon" aria-hidden="true"><svg class="ds-icon" focusable="false"><use href="#i-inbox"/></svg></span>
  <h4 class="ds-empty__title">Nenhum documento encontrado</h4>
  <p class="ds-empty__description">Ajuste os filtros ou envie um novo documento para esta solicitação.</p>
</div>
```

- O esqueleto é decorativo (`aria-hidden="true"`); o texto de carregamento comunica o estado.
- O título do estado vazio deve usar o nível de heading adequado ao contexto (sem pular níveis). A descrição deve orientar o próximo passo; ações são opcionais.
- Em `prefers-reduced-motion`, spinner e shimmer praticamente param (duração de 0,01 ms); mantenha o texto de status para que o carregamento continue compreensível.

### 7.14 Cabeçalho de página, ícones e utilitários

| Classe | Contrato |
|---|---|
| `.ds-page-header` | Cabeçalho de página flexível com quebra, alinhado à base e margem inferior de 32 px |
| `.ds-page-header__main` | Bloco de título com largura máxima de 48 rem |
| `.ds-page-header__eyebrow` | Sobretítulo em caixa alta e cor primária hover (texto pequeno acessível) |
| `.ds-page-header__title` | Título da página (30 px; 24 px em telas pequenas) |
| `.ds-page-header__description` | Descrição em texto secundário |
| `.ds-page-header__actions` | Ações à direita; em telas pequenas ocupam a largura toda e quebram em linha |
| `.ds-divider` | Divisor horizontal (`<hr>`) com margem vertical de 32 px |
| `.ds-icon`, `.ds-icon--sm`, `.ds-icon--lg` | Ícone SVG de 20, 16 ou 24 px |
| `.ds-text-muted` | Utilitário de cor de texto mutado acessível (`--ds-color-text-muted`) |
| `.ds-sr-only` | Oculta visualmente mantendo a leitura por tecnologias assistivas; usar em rótulos e descrições |

```html
<header class="ds-page-header">
  <div class="ds-page-header__main">
    <p class="ds-page-header__eyebrow">Ouvidoria municipal</p>
    <h1 class="ds-page-header__title">Minhas manifestações</h1>
    <p class="ds-page-header__description">Acompanhe protocolos, prazos e respostas.</p>
  </div>
  <div class="ds-page-header__actions">
    <a class="ds-btn" href="/manifestacoes">Exportar relatório</a>
    <a class="ds-btn ds-btn--primary" href="/manifestacoes/nova">Nova manifestação</a>
  </div>
</header>
```

### 7.15 Rodapé institucional

**Finalidade:** padronizar a assinatura institucional dos sistemas municipais com a marca do **DTI — Departamento de Tecnologia da Informação** (`logodti.png` em fundo claro ou `logodti_negativa.png` em fundo escuro), links auxiliares e faixa legal opcional.

| Classe / elemento | Contrato |
|---|---|
| `footer.ds-footer` | Rodapé padrão em superfície clara (`--ds-color-surface`) com borda superior estrutural |
| `.ds-footer--accent` | Substitui a borda superior por faixa horizontal de 4 px nas quatro cores da marca |
| `.ds-footer--inverse` | Variante escura institucional (`--ds-color-surface-inverse`, `#373536`), links brancos e foco em amarelo (`#FEC617`); deve usar `logodti_negativa.png` |
| `.ds-footer--compact` | Reduz o espaçamento vertical e a altura da logo (32 px) para telas internas e formulários |
| `.ds-footer__inner` | Linha flexível com quebra automática que distribui a marca à esquerda e os links à direita |
| `.ds-footer__brand` | Agrupa `.ds-footer__logo-wrap` e `.ds-footer__identity` |
| `.ds-footer__logo-wrap` | Contêiner flexível da logo, sem moldura ou fundo extra |
| `.ds-footer__logo` | Imagem da logo (`height: 2.5rem`, `width: auto`; reduz para `2rem` abaixo de 480 px) |
| `.ds-footer__identity` | Bloco textual com `.ds-footer__title` e `.ds-footer__meta` |
| `.ds-footer__title` | Título principal (ex.: `Prefeitura de Três Corações`) |
| `.ds-footer__meta` | Informações complementares (ex.: `Design System · DTI — Departamento de Tecnologia da Informação`) |
| `<nav class="ds-footer__links">` | Links opcionais com `aria-label` e altura mínima de 36 px por alvo |
| `.ds-footer__bottom` | Faixa inferior opcional separada por divisor sutil para avisos legais e acessibilidade |

```html
<!-- Fundo claro: use logodti.png | Fundo escuro (.ds-footer--inverse): use logodti_negativa.png -->
<footer class="ds-footer ds-footer--accent">
  <div class="ds-container">
    <div class="ds-footer__inner">
      <div class="ds-footer__brand">
        <span class="ds-footer__logo-wrap">
          <img class="ds-footer__logo" src="logodti.png" width="3508" height="956" alt="">
        </span>
        <div class="ds-footer__identity">
          <p class="ds-footer__title">Prefeitura de Três Corações</p>
          <p class="ds-footer__meta">Design System · DTI — Departamento de Tecnologia da Informação</p>
        </div>
      </div>
      <nav class="ds-footer__links" aria-label="Links do rodapé">
        <a href="/suporte">Suporte</a>
        <a href="/acessibilidade">Acessibilidade</a>
      </nav>
    </div>
    <div class="ds-footer__bottom">
      <p>© 2026 Prefeitura de Três Corações · DTI — Departamento de Tecnologia da Informação.</p>
    </div>
  </div>
</footer>
```

**Acessibilidade e uso de marca:**

- Quando o texto `DTI — Departamento de Tecnologia da Informação` estiver visível ao lado da logo, use `alt=""` na `<img>` para evitar leitura duplicada em leitores de tela. Caso a logo seja exibida sem o texto adjacente, use `alt="DTI — Departamento de Tecnologia da Informação"`.
- Use sempre `logodti.png` sobre fundos claros (`.ds-footer`) e `logodti_negativa.png` sobre fundos escuros (`.ds-footer--inverse`), preservando o canal alfa transparente sem adicionar moldura ou caixa ao redor da marca.
- Em sistemas internos sem navegação secundária, omita `<nav class="ds-footer__links">` e `.ds-footer__bottom` e combine `.ds-footer--compact` se desejar um rodapé enxuto.

### 7.16 Menu principal (navegação com submenu)

**Finalidade:** padronizar um menu principal com nível superior e submenus, usando apenas classes `ds-*` e tokens `--ds-*`.

| Classe / elemento | Contrato |
|---|---|
| `nav.ds-nav` | Contêiner do menu; não define layout próprio |
| `ul.ds-nav__list` | Lista de primeiros níveis; exibe os itens em linha |
| `li.ds-nav__item` | Item de primeiro nível; os itens com submenu recebem `ds-nav__item--has-children` |
| `a.ds-nav__link` | Link de primeiro nível; itens ativos recebem `ds-nav__item--current` no pai |
| `ul.ds-nav__submenu` | Submenu de um item pai; é uma lista aninhada e fica em grade de 2 colunas |
| `li.ds-nav__subitem` | Item de submenu |
| `a.ds-nav__sublink` | Link de submenu |
| `.ds-nav__item--has-children > .ds-nav__link::after` | Caret do Font Awesome 6 (`fa-chevron-down`), gira 180° no hover/foco do item pai |
| Submenu visível | Revelado por `:hover` ou `:focus-within` do item pai; o submenu escondido usa `visibility: hidden` e `opacity: 0` |

```html
<nav class="ds-nav" aria-label="Menu principal">
  <ul class="ds-nav__list">
    <li class="ds-nav__item"><a class="ds-nav__link" href="/">Início</a></li>
    <li class="ds-nav__item ds-nav__item--has-children">
      <a class="ds-nav__link" href="/servicos">Serviços</a>
      <ul class="ds-nav__submenu">
        <li class="ds-nav__subitem"><a class="ds-nav__sublink" href="/servicos/ramais">Ramais</a></li>
        <li class="ds-nav__subitem"><a class="ds-nav__sublink" href="/servicos/documentos">Documentos</a></li>
        <li class="ds-nav__subitem"><a class="ds-nav__sublink" href="/servicos/calendario">Calendário</a></li>
        <li class="ds-nav__subitem"><a class="ds-nav__sublink" href="/servicos/helpdesk">Helpdesk</a></li>
      </ul>
    </li>
  </ul>
</nav>
```


### 7.17 Hero / Welcome

**Finalidade:** apresentar uma seção de boas-vindas/abertura de página (home ou landing interna) com saudação, mensagem institucional e acessos rápidos.

| Classe / elemento | Contrato |
|---|---|
| `section.ds-hero` | Contêiner principal; superfície clara, borda, raio e acento institucional no topo |
| `.ds-hero__inner` | Grid interno (1 coluna mobile; 2 colunas a partir de 64rem) |
| `.ds-hero__main` | Coluna principal (saudação, lead, ações) |
| `.ds-hero__eyebrow` + `__eyebrow-line` | Rótulo institucional pequeno com linha de acento |
| `.ds-hero__title` | Título principal; suporta `__greeting` e `__name` para saudação personalizada |
| `.ds-hero__lead` | Texto de apoio |
| `.ds-hero__actions` | Área de ações (CTA `.ds-btn` + link secundário `.ds-hero__secondary`) |
| `.ds-hero__panel` | Painel lateral de acessos rápidos |
| `.ds-hero__services` / `__service` | Lista de acessos com ícone, nome, descrição e seta |

```html
<section class="ds-hero" aria-labelledby="welcome-title">
  <div class="ds-hero__inner">
    <div class="ds-hero__main">
      <p class="ds-hero__eyebrow"><span class="ds-hero__eyebrow-line" aria-hidden="true"></span><span>Intranet Institucional</span></p>
      <h1 id="welcome-title" class="ds-hero__title">
        <span class="ds-hero__greeting">Boa tarde,</span>
        <span class="ds-hero__name">Maria.</span>
      </h1>
      <p class="ds-hero__lead">Mensagem institucional curta e acolhedora.</p>
      <div class="ds-hero__actions">
        <a class="ds-btn ds-btn--primary ds-hero__cta" href="#servicos">Acessar serviços</a>
      </div>
    </div>
    <div class="ds-hero__panel">
      <div class="ds-hero__panel-head"><span class="ds-hero__panel-label">Acesso rápido</span><span class="ds-hero__panel-rule" aria-hidden="true"></span></div>
      <nav class="ds-hero__services" aria-label="Acessos rápidos">
        <a class="ds-hero__service" href="/ramais/">
          <span class="ds-hero__service-icon" aria-hidden="true"><i class="fas fa-phone-alt"></i></span>
          <span class="ds-hero__service-text"><span class="ds-hero__service-name">Ramais</span><span class="ds-hero__service-desc">Contatos e setores</span></span>
          <span class="ds-hero__service-arrow" aria-hidden="true"><i class="fas fa-arrow-right"></i></span>
        </a>
      </nav>
    </div>
  </div>
</section>
```
## 8. JavaScript de referência

O bloco `<script>` no fim de `ui-kit.html` contém os comportamentos reutilizáveis do catálogo, em uma IIFE sem dependências. Ele **não** é um pacote distribuível: copie apenas o bloco necessário para o sistema consumidor e adapte os seletores e IDs específicos do catálogo.

| Comportamento | Atributos / seletores | Efeito |
|---|---|---|
| **Modais** | `[data-modal-open="id"]`, `[data-modal-close]`, `[data-modal-confirm]`, `dialog.ds-modal` | Abre com `showModal()`, guarda o gatilho, foca `[autofocus]`, fecha por botão/backdrop/`Esc` e devolve o foco ao gatilho no evento `close`. O botão de confirmação exibe uma mensagem no status de demonstração. |
| **Abas** | `[data-tabs]`, `[role="tab"]`, `aria-controls`, `hidden` | Clique seleciona; setas esquerda/direita circulam; `Home`/`End` vão às pontas; atualiza `aria-selected`, `tabindex` e visibilidade dos painéis. |
| **Grupo alternável** | `[data-toggle-group]` com `button[aria-pressed]` | Marca `aria-pressed="true"` apenas no botão clicado. |
| **Paginação** | `[data-pagination]`, `[data-page]`, `[data-page-action="prev\|next"]`, `data-total-records` | Atualiza `aria-current="page"`, desabilita anterior/próxima nas pontas e escreve o status “Página X de 10 · N registros”. |
| **Busca em tabela** | `#filtro-contratos`, `[data-limpar-filtro]` | Normaliza o texto (remove acentos, converte para minúsculas), oculta linhas sem correspondência, mostra o estado vazio, atualiza a contagem e o botão de limpar. |
| **Ordenação de tabela** | `button[data-sort-key][data-sort-type]`, `data-sort-value`, `aria-sort` | Alterna `ascending`/`descending`, zera as demais colunas para `none`, reordena as linhas e preserva o filtro ativo. |
| **Detalhes do contrato** | `[data-contrato-detalhe]` e atributos `data-numero`, `data-modalidade`, `data-fornecedor`, `data-vigencia`, `data-valor`, `data-status` | Preenche o modal `#modal-contrato` e o abre com o botão de olho como gatilho. |
| **Validação do formulário** | `#demo-form-manifestacao` e IDs `form-*` | Valida no envio, mostra erros por campo e resumo em alerta, foca o primeiro inválido, limpa no sucesso e no reset. |

### 8.1 Contrato de dados do catálogo

Os IDs e atributos acima pertencem ao exemplo “Contratos vigentes” e ao formulário “Registrar manifestação”. Ao reutilizar:

- troque `#filtro-contratos`, `#contratos-corpo`, `#contratos-vazio` e `#contratos-contagem` pelos IDs da sua tabela;
- ajuste `data-sort-key` para o índice da coluna (base zero) e `data-sort-value` para o valor numérico ordenável;
- mantenha `aria-sort` no `<th>` e `aria-current="page"` no item de paginação;
- para modais, use IDs únicos e um gatilho com `data-modal-open` igual ao `id` do `<dialog>`;
- na validação, mantenha a associação entre campo, mensagem de erro e `aria-describedby`, e nunca exponha mensagens técnicas do servidor.

### 8.2 Exemplo mínimo de abertura de modal

```html
<button class="ds-btn ds-btn--primary" type="button" data-modal-open="meu-modal">Abrir modal</button>

<dialog class="ds-modal ds-modal--md" id="meu-modal" aria-labelledby="meu-modal-titulo">
  <div class="ds-modal__header">
    <div class="ds-modal__heading">
      <h2 class="ds-modal__title" id="meu-modal-titulo">Título do modal</h2>
    </div>
    <button class="ds-btn ds-btn--ghost ds-btn--icon ds-btn--sm" type="button" data-modal-close aria-label="Fechar modal">
      <svg class="ds-icon" aria-hidden="true" focusable="false"><use href="#i-x"/></svg>
    </button>
  </div>
  <div class="ds-modal__body"><p>Conteúdo.</p></div>
  <div class="ds-modal__footer">
    <button class="ds-btn" type="button" data-modal-close autofocus>Cancelar</button>
    <button class="ds-btn ds-btn--primary" type="button" data-modal-close>Confirmar</button>
  </div>
</dialog>
```

O comportamento completo de referência está comentado em “Comportamentos reutilizáveis” no `<script>` de `ui-kit.html`.

---

## 9. Acessibilidade — WCAG 2.2 AA

WCAG 2.2 nível AA é o piso de qualidade, não um selo permanente. Cada nova tela, componente ou combinação de cor precisa ser verificada antes de publicar.

### 9.1 Critérios e evidências na biblioteca

| Critério (WCAG 2.2 AA) | Como a biblioteca atende | Cuidado na aplicação |
|---|---|---|
| **1.1.1 Conteúdo não textual** | Ícones decorativos com `aria-hidden="true"` e `focusable="false"`; logo com texto alternativo; botões de ícone com `aria-label` | Fornecer alt descritivo em imagens informativas e `alt=""` em imagens decorativas |
| **1.3.1 Informação e relações** | HTML semântico (`button`, `a`, `table`, `caption`, `fieldset`/`legend`, `details`/`summary`, `dialog`); ARIA de abas, paginação e estados | Não trocar elementos nativos por `div` clicável |
| **1.4.3 Contraste (mínimo)** | Papéis de cor e tons semânticos com razões ≥ 4,5:1 para texto normal; ver 9.2 | Verificar textos sobre imagens, estados hover/active e cores de marca |
| **1.4.4 Redimensionar texto** | Tamanhos em `rem`; sem alturas fixas que cortem texto; quebra natural | Testar zoom de 200% no navegador |
| **1.4.10 Reflow** | Layout fluido, grades que colapsam, tabelas com rolagem interna, abas com rolagem interna; sem overflow da página de 320 px a 1440 px no catálogo | Testar em 320 px de largura e zoom 400% |
| **1.4.11 Contraste de não texto** | Bordas de controles em `#64748B` (4,76:1 no branco), foco `#075B7C` (7,51:1), estados com texto e ícone | Não remover bordas ou indicadores sem substituir por contraste equivalente |
| **1.4.12 Espaçamento de texto** | Entrelinhas e alturas mínimas com folga; sem `overflow: hidden` em blocos de texto | Testar com espaçamento de linha, letra, palavra e parágrafo ampliados |
| **2.1.1 Teclado** | Todos os controles são elementos nativos focáveis; abas, modais, acordeão, paginação e tabela operáveis por teclado | Não capturar teclas globalmente sem necessidade |
| **2.1.2 Sem armadilha de teclado** | `<dialog>` modal contém o foco e libera com `Esc`; abas não prendem o foco | Garantir saída de qualquer componente sobreposto |
| **2.4.3 Ordem do foco** | Ordem do DOM corresponde à ordem visual; foco inicial em ação segura no modal; retorno ao gatilho | Não usar `tabindex` positivo |
| **2.4.7 Foco visível** | Anel de 3 px com deslocamento de 2 px em botões, links, campos, abas, paginação, acordeão e switches | Não remover `outline` sem substituto de contraste equivalente |
| **2.4.11 Foco não obscurecido (mínimo)** | Cabeçalhos fixos do catálogo usam `scroll-padding-top`; foco de tabela e acordeão usa contorno interno | Em sistemas com header fixo, definir `scroll-padding-top` equivalente à altura do header |
| **2.5.7 Movimentos de arrasto** | Nenhuma funcionalidade depende de arrastar; redimensionamento de textarea é opcional | Oferecer alternativa por teclado/botões quando houver arrasto |
| **2.5.8 Tamanho mínimo do alvo** | Botões e campos de 44 px (36 px em tabelas densas), abas e paginação com 44 px, acordeão com 56 px; checkbox/switch têm label clicável ampliando a área | Não reduzir alvos abaixo de 24 × 24 px sem espaçamento compensatório |
| **3.3.1 Identificação do erro** | Erros em texto com ícone e `aria-invalid`; resumo em alerta | Descrever o campo e o problema, não apenas “inválido” |
| **3.3.2 Rótulos e instruções** | Labels visíveis e associados; dicas e exemplos em `aria-describedby`; placeholder não substitui label | Manter instruções antes do campo quando essenciais |
| **3.3.3 Sugestão de erro** | Mensagens dizem o que fazer (“Informe um e-mail válido…”, “Selecione a secretaria responsável.”) | Evitar mensagens genéricas |
| **3.3.7 Entrada redundante** | Campos de exemplo usam `autocomplete="name"`, `autocomplete="email"` e `inputmode="email"` | Não pedir de novo informação já fornecida no mesmo fluxo |
| **4.1.2 Nome, função, valor** | Botões, campos, abas, interruptores e diálogos com nome e papel nativos/ARIA | Revisar nomes acessíveis após mudanças de texto ou ícone |
| **4.1.3 Mensagens de status** | Contagem de tabela, status de paginação e confirmações usam `role="status"`/`aria-live="polite"`; erros de envio usam `role="alert"` | Não anunciar conteúdo decorativo ou repetitivo |

### 9.2 Contraste verificado

| Combinação | Razão | Resultado |
|---|---|---|
| Texto principal `#0F172A` em `#FFFFFF` / `#F8FAFC` | 17,85:1 / 17,06:1 | AAA |
| Texto secundário `#334155` em `#FFFFFF` / `#F8FAFC` | 10,35:1 / 9,90:1 | AAA |
| Texto mutado `#475569` em `#FFFFFF` / `#F8FAFC` / `#F1F5F9` | 7,58:1 / 7,24:1 / 6,92:1 | AAA / AA |
| Placeholder `#64748B` em `#FFFFFF` | 4,76:1 | AA |
| Link e foco `#075B7C` em `#FFFFFF` / `#F8FAFC` | 7,51:1 / 7,18:1 | AAA / AA |
| Foco inverso `#FEC617` em `#373536` | 7,71:1 | AAA |
| Texto branco em primária `#056B93` / hover `#075B7C` / active `#06465F` | 5,95:1 / 7,51:1 / 10,25:1 | AA / AAA / AAA |
| Texto hover `#075B7C` em primária suave `#E8F7FD` / forte `#CFF0FC` | 6,85:1 / 6,27:1 | AA |
| Primária `#056B93` sobre fundo suave `#E8F7FD` | 5,42:1 | AA |
| Texto branco em erro `#B91C1C` / hover `#991B1B` | 6,47:1 / 8,31:1 | AA / AAA |
| Texto branco em sucesso, atenção, informação | 5,02:1 / 5,02:1 / 5,93:1 | AA |
| Textos semânticos sobre fundos suaves e suaves fortes | 6,37:1 a 7,60:1 | AA |
| Texto de badge neutra `#334155` em `#F1F5F9` | 9,45:1 | AAA |
| Brand vermelho `#EB3238` em branco | 4,16:1 | **Reprovado para texto normal** — só decorativo |
| Brand verde / azul / amarelo em branco | 2,24:1 / 2,51:1 / 1,58:1 | **Reprovado para texto** — só decorativo |
| Brand carvão `#373536` em branco | 12,17:1 | AAA |

### 9.3 Teclado e foco

| Componente | Teclas e comportamento |
|---|---|
| **Botões e links** | `Tab` foca; `Enter`/`Espaço` acionam | 
| **Campos e selects** | `Tab` percorre; setas alteram opções do select; foco com borda e halo visíveis |
| **Checkbox, rádio, switch** | `Espaço` alterna; setas percorrem rádios do mesmo grupo |
| **Abas** | `Tab` entra na aba ativa; setas esquerda/direita circulam; `Home`/`End` vão às extremidades |
| **Modal** | Foco inicial em `[autofocus]`; `Tab`/`Shift+Tab` circulam dentro do diálogo; `Esc` fecha; foco retorna ao gatilho |
| **Acordeão** | `Tab` foca o `summary`; `Enter`/`Espaço` abrem ou fecham |
| **Tabela** | Cabeçalhos ordenáveis são botões; a região de rolagem recebe foco e aceita setas horizontais |
| **Paginação** | Botões nativos; itens desabilitados saem da ordem de tabulação |

### 9.4 Movimento, contraste forçado e conteúdo

- **Movimento reduzido:** `@media (prefers-reduced-motion: reduce)` neutraliza animações, transições e rolagem suave; o JavaScript verifica `matchMedia('(prefers-reduced-motion: reduce)')` antes de rolar até alertas ou campos.
- **Alto contraste do Windows:** `@media (forced-colors: active)` aplica cores de sistema (`CanvasText`, `ButtonText`, `Highlight`, `HighlightText`, `Canvas`) e bordas visíveis em botões, campos, cartões, alertas, badges, modal, abas, paginação, switch, checkbox, rádio e skeleton.
- **Idioma:** páginas devem declarar `lang="pt-BR"`; trechos em outro idioma precisam de `lang` próprio.
- **Mensagens:** explicar o que ocorreu e, quando possível, como resolver. Não usar humor, ironia ou mensagens técnicas cruas em erros.
- **Conteúdo de exemplo:** dados, protocolos, prazos e valores do catálogo são fictícios e não constituem informação oficial.

### 9.5 Escopo da verificação desta versão

- O catálogo `ui-kit.html` foi submetido a auditoria Lighthouse: **Acessibilidade 100**, **Boas práticas 100**, **SEO 100** (15/12/2026).
- Foram testados por script: modais (abertura, foco inicial, `Esc`, backdrop, confirmação e retorno de foco), abas (clique, setas, `Home`/`End`), grupo alternável, paginação, busca, ordenação, estado vazio, modal de contrato, validação com erros e sucesso, e reset.
- O leiaute foi verificado de 320 px a 1440 px sem rolagem horizontal da página; tabela, abas, navegação e blocos de código rolam dentro dos próprios contêineres.
- Auditorias automáticas não substituem testes com leitores de tela (NVDA, JAWS, VoiceOver), navegação por voz e dispositivos móveis reais. Esses testes seguem recomendados antes da publicação em produção.

---

## 10. Temas e modos de exibição

### 10.1 Tema claro (implementado)

- `color-scheme: light` em `:root`.
- Fundo geral `--ds-color-background` (`#F8FAFC`), superfícies brancas `--ds-color-surface`.
- Texto principal `#0F172A`, texto secundário `#334155`, texto mutado `#475569`.
- Bordas estruturais `#E2E8F0`; bordas de controle `#64748B`.
- Ação principal `#056B93` (azul institucional derivado), com hover `#075B7C` e active `#06465F`.
- Foco em `#075B7C`; foco inverso em `#FEC617`.
- O vermelho institucional `#EB3238` permanece como acento de marca; erros e ações destrutivas usam `--ds-color-danger: #B91C1C`.

### 10.2 Tema escuro (não implementado)

Um tema escuro permanece como evolução futura. Não basta inverter as cores: é necessário definir superfícies, textos, bordas, estados, sombras, foco e versões adequadas das cores institucionais, além de recalcular todos os contrastes. Enquanto não houver tokens e validação institucional específicos, os sistemas devem operar apenas no tema claro para manter previsibilidade e conformidade.

---

## 11. Inventário implementado e roadmap

### 11.1 Componentes implementados em `components.css`

| Categoria | Componente | Classes principais |
|---|---|---|
| **Ações** | Button (primário, secundário, ghost, perigo; tamanhos sm/padrão/lg; block; toggle) | `.ds-btn`, `.ds-btn--primary`, `--ghost`, `--danger`, `--sm`, `--lg`, `--block`, `--icon` |
| **Ações** | IconButton | `.ds-btn.ds-btn--icon` (com `aria-label`) |
| **Ações** | ButtonGroup / grupo segmentado | `.ds-btn-group`, `.ds-btn-group--joined` |
| **Entrada** | Input, Textarea, Select | `.ds-input`, `.ds-textarea`, `.ds-select` |
| **Entrada** | Checkbox, Radio, Switch | `.ds-check`, `.ds-checkbox`, `.ds-radio`, `.ds-switch` |
| **Entrada** | Field, Label, Hint, Error, Fieldset | `.ds-field`, `.ds-label`, `.ds-field__hint`, `.ds-field__error`, `.ds-fieldset`, `.ds-legend` |
| **Navegação** | Breadcrumb | `.ds-breadcrumb` e elementos |
| **Navegação** | Tabs | `.ds-tabs`, `.ds-tabs__list`, `.ds-tabs__tab`, `.ds-tabs__panel` |
| **Navegação** | Pagination | `.ds-pagination`, `.ds-pagination__item`, `.ds-pagination__ellipsis` |
| **Navegação** | Menu principal com submenu | `.ds-nav`, `.ds-nav__list`, `.ds-nav__item`, `.ds-nav__item--has-children`, `.ds-nav__link`, `.ds-nav__submenu`, `.ds-nav__subitem`, `.ds-nav__sublink` |
| **Conteúdo** | Atalhos rápidos (grade de ícones) | `.ds-quick-links`, `.ds-quick-link`, `.ds-quick-link__icon`, `.ds-quick-link__label` |
| **Conteúdo** | Hero / Welcome | `.ds-hero`, `__inner`, `__main`, `__eyebrow`, `__title`, `__greeting`, `__name`, `__lead`, `__actions`, `__panel`, `__services`, `__service` |
| **Conteúdo** | Card / Card interativo | `.ds-card`, `.ds-card--interactive` e elementos |
| **Conteúdo** | Badge | `.ds-badge` e variantes semânticas |
| **Conteúdo** | Accordion | `.ds-accordion`, `.ds-accordion__trigger`, `.ds-accordion__content` |
| **Dados** | Table (com busca, ordenação e detalhes no catálogo) | `.ds-table-wrap`, `.ds-table-scroll`, `.ds-table` |
| **Dados** | StatCard / Trend | `.ds-stat`, `.ds-trend` |
| **Dados** | EmptyState | `.ds-empty` e elementos |
| **Feedback** | Alert | `.ds-alert` e variantes |
| **Feedback** | Modal / Dialog modal | `dialog.ds-modal`, `.ds-modal--sm/md/lg`, `.ds-modal--danger` |
| **Feedback** | Spinner / Loading | `.ds-spinner`, `.ds-loading` |
| **Feedback** | Skeleton | `.ds-skeleton`, `.ds-skeleton-stack` |
| **Estrutura** | Container, Stack, Cluster, Grid, Divider, PageHeader, Footer | `.ds-container`, `.ds-stack`, `.ds-cluster`, `.ds-grid`, `.ds-divider`, `.ds-page-header`, `.ds-footer` |
| **Utilitários** | Texto mutado e conteúdo apenas para leitores de tela | `.ds-text-muted`, `.ds-sr-only` |
| **Base** | Tipografia e ícones | `.ds-display`, `.ds-h1`–`.ds-h4`, `.ds-lead`, `.ds-body`, `.ds-body-sm`, `.ds-caption`, `.ds-overline`, `.ds-icon` |

### 11.2 Roadmap — componentes ainda não implementados

| Componente | Categoria | Prioridade sugerida | Observações para a próxima versão |
|---|---|---|---|
| **Toast** | Feedback | Alta | Mensagens transitórias com `role="status"`, pausa no hover/focus, tempo suficiente de leitura e respeito a movimento reduzido |
| **Dropdown / DropdownButton** | Ações e sobreposição | Alta | Menu button com `aria-expanded`, `aria-controls`, navegação por setas, fechamento por `Esc` e clique externo |
| **Header / Sidebar (shell de aplicação)** | Navegação e estrutura | Alta | Estrutura de página reutilizável; o cabeçalho atual do catálogo é exclusivo do catálogo e não um componente da biblioteca |
| **DatePicker dedicado** | Entrada | Média | Calendário acessível com navegação por teclado e formato local; o `<input type="date">` nativo com `.ds-input` é a alternativa atual |
| **DataGrid** | Dados | Média | Ordenação, filtros, seleção, paginação e estados de carregamento/erro; Table atual cobre casos simples |
| **Drawer** | Sobreposição | Média | Painéis laterais para navegação móvel e filtros; decidir se reutiliza `<dialog>` |
| **Tooltip** | Conteúdo | Média | Apenas complemento visual; nunca informação essencial; suporte a hover e foco |
| **Popover** | Sobreposição | Média | Conteúdo rico ancorado; gerenciamento de foco e fechamento por `Esc` |
| **Avatar** | Conteúdo | Baixa | Imagem com fallback de iniciais e texto alternativo; definir tamanhos e formato de grupo |
| **Dialog não modal** | Feedback | Baixa | Variante sem backdrop e sem contenção de foco, para conteúdo complementar |
| **Tema escuro** | Evolução de tokens | Planejamento | Requer escala semântica própria e validação completa de contraste |

### 11.3 Fora do escopo desta versão

- Biblioteca de ícones completa: o catálogo usa um sprite SVG inline com 27 símbolos de referência; novos sistemas devem definir seu próprio conjunto seguindo grade 24 px, traço 2 px e `currentColor`.
- Utilitários de grid de 12 colunas, classes de espaçamento atômicas e sistema de tipografia fluida além de `.ds-display`.
- Testes automatizados de regressão visual e publicação em pacote npm.
- Internacionalização além de `pt-BR`.

## 12. Governança e versionamento

### 12.1 Estrutura atual da pasta

```text
design-system/
├── design-system.md      Documentação central (este arquivo)
├── design-tokens.css     Tokens de fundação
├── components.css        Biblioteca de componentes
├── ui-kit.html           Catálogo visual e comportamentos de referência
├── Logo-Horizontal.png   Logo oficial — versão horizontal
├── Logo-Vertical.png     Logo oficial — versão vertical
├── logodti.png           Logo oficial — DTI (fundos claros)
└── logodti_negativa.png  Logo oficial — DTI negativa (fundos escuros)
```

A estrutura é intencionalmente plana: quatro arquivos de entrega, sem build, sem `node_modules` e sem dependências de terceiros, exceto Font Awesome 6 opcional para o caret do menu principal. Logos e eventuais novos ícones são ativos consumidos pelos sistemas, não folhas de estilo.

### 12.2 Versionamento semântico

| Tipo de mudança | Incremento | Exemplos |
|---|---|---|
| **MAJOR** (`2.0.0`) | Quebra compatibilidade | Renomear ou remover classe/token, alterar comportamento de teclado/ARIA de forma incompatível, mudar a API de `data-*` |
| **MINOR** (`1.1.0`) | Compatível e aditivo | Novo componente, nova variante, novo token sem alterar os existentes, novo comportamento opcional |
| **PATCH** (`1.0.1`) | Correção compatível | Ajuste de contraste, foco, alinhamento, texto de documentação ou bug de JavaScript sem mudar contrato |

A versão deve aparecer em `design-tokens.css`, `components.css`, `ui-kit.html` e neste documento. Os quatro arquivos são versionados e publicados juntos.

### 12.3 Papéis e responsabilidades

| Papel | Responsabilidade |
|---|---|
| **Gestão do Design System** | Manter tokens, componentes, catálogo e documentação sincronizados; conduzir revisões e releases |
| **Comunicação institucional** | Validar marca, logos, tipografia oficial, áreas de proteção e usos normativos |
| **Equipes consumidoras** | Reutilizar a biblioteca, reportar divergências e não criar cópias locais de componentes |
| **Acessibilidade / qualidade** | Revisar contraste, teclado, leitores de tela e critérios WCAG 2.2 AA antes de releases relevantes |

### 12.4 Fluxo de mudança

1. **Descrever o problema** e o impacto em pelo menos um sistema consumidor.
2. **Verificar se é correção, extensão ou quebra** e classificar a versão.
3. **Propor a mudança** com exemplo antes/depois e justificativa (para novo componente, explicar por que a composição dos existentes não resolve).
4. **Atualizar o código** em `design-tokens.css` e/ou `components.css`, preservando o namespace `ds-*` e as camadas.
5. **Atualizar o catálogo** `ui-kit.html` com exemplo funcional, estados e notas de acessibilidade.
6. **Atualizar este documento** (contrato, tokens, inventário, changelog e pendências).
7. **Validar** contraste, teclado, foco, movimento reduzido, alto contraste, responsividade e ausência de erros no console.
8. **Registrar a versão, a data, o responsável e o motivo** no changelog.
9. **Comunicar** sistemas consumidores e publicar os quatro arquivos juntos.

### 12.5 Regras de evolução

- Alterações em tokens globais devem ser avaliadas pelo impacto em todos os sistemas; mudanças de cor de ação, foco ou texto exigem recálculo de contraste.
- Componentes existentes são corrigidos na biblioteca central; cópias divergentes em sistemas não devem ser promovidas a padrão.
- As cores primitivas `--ds-brand-*` não devem ser alteradas sem validação da comunicação institucional.
- Novos componentes devem justificar a necessidade e seguir o contrato mínimo: finalidade, variantes, estados, teclado, ARIA, responsividade, exemplos e quando não usar.
- Descontinuações seguem ciclo: marcar como obsoletas na documentação, indicar substituição, manter por pelo menos uma versão MINOR e remover apenas em MAJOR.
- Mudanças visuais relevantes devem incluir exemplos antes/depois e captura ou descrição do impacto.
- Enquanto a pasta não estiver em repositório versionado, o changelog deste documento é o registro oficial; recomenda-se migrar para um repositório Git com revisão obrigatória antes de haver múltiplos sistemas consumidores.

---

## 13. Checklist de conformidade

Antes de publicar uma nova tela ou release, verificar:

### Marca

- [ ] A versão correta da logo foi usada (`Logo-Horizontal.png`, `Logo-Vertical.png`, `logodti.png` ou `logodti_negativa.png`)?
- [ ] Proporção, área de proteção e fundo foram preservados?
- [ ] A logo não foi recriada, distorcida ou recolorida?
- [ ] As cores vivas da marca não estão sendo usadas como texto pequeno sobre branco?

### Tokens, cor e tipografia

- [ ] As cores vieram dos tokens `--ds-color-*` (sem HEX soltos)?
- [ ] A ação primária usa `--ds-color-primary` (`#056B93`), e o vermelho fica restrito a acentos de marca e ao estado de erro/perigo?
- [ ] Textos mutados usam `--ds-color-text-muted` (`#475569`), e não `--ds-neutral-500`?
- [ ] O contraste foi verificado para todos os pares texto/fundo e ícones essenciais?
- [ ] A hierarquia de títulos é sequencial, com um único `h1`?
- [ ] Os espaçamentos seguem a escala de 4 px e os raios/sombras usam tokens?

### Componentes

- [ ] Botões, campos, cards, tabelas, alertas e modais reutilizam as classes `.ds-*`?
- [ ] Há apenas um botão primário por contexto de decisão?
- [ ] Todo botão de ícone tem `aria-label` e todo ícone decorativo tem `aria-hidden="true"`?
- [ ] Campos têm label visível, dica quando necessária e erro próximo ao campo?
- [ ] Cards interativos não aninham outro controle interativo?
- [ ] Tabelas têm `caption`/`scope`, região de rolagem focável e `aria-sort` correto?
- [ ] Modais têm `aria-labelledby`, foco inicial seguro, fechamento por `Esc` e retorno de foco?
- [ ] Abas usam `role="tab"`, `aria-selected`, `tabindex` itinerante e painéis com `hidden`?
- [ ] Estados de hover, foco, active, desabilitado, carregamento, vazio e erro estão previstos quando aplicáveis?

### Acessibilidade

- [ ] Toda funcionalidade é operável por teclado, sem armadilha de foco?
- [ ] O foco é sempre visível e não fica encoberto por cabeçalhos fixos?
- [ ] Erros e estados são comunicados por texto/ícone, não apenas por cor?
- [ ] Mensagens dinâmicas usam `role="status"` ou `role="alert"` conforme a urgência?
- [ ] A interface funciona com zoom de 200% e largura de 320 px, sem rolagem horizontal global?
- [ ] `prefers-reduced-motion` e `forced-colors` foram considerados?
- [ ] O idioma da página está declarado (`lang="pt-BR"`)?

### Conteúdo, responsividade e entrega

- [ ] A tela funciona em celular, tablet e desktop?
- [ ] As mensagens explicam o que ocorreu e como resolver?
- [ ] Dados de demonstração estão claramente identificados como fictícios?
- [ ] Não há erros no console, recursos quebrados ou dependências externas não previstas?
- [ ] `design-tokens.css` é carregado antes de `components.css`?
- [ ] Catálogo, documentação, versão e changelog foram atualizados?

---

## 14. Pendências para validação institucional

| # | Pendência | Impacto | Status |
|---|---|---|---|
| 1 | Confirmar se existe manual oficial da marca e regras adicionais além das logos fornecidas | Pode alterar usos, áreas de proteção e aplicações | Aberta |
| 2 | Confirmar a família tipográfica institucional oficial | A pilha Inter/Segoe UI/system-ui é recomendação, não afirmação oficial | Aberta |
| 3 | Validar área de proteção e tamanhos mínimos oficiais da logo | A regra atual (altura do círculo superior) é provisória | Aberta |
| 4 | Aprovar o papel do azul como cor primária das interfaces e o uso de `#056B93` para ações, mantendo o vermelho para acentos de marca e erro/perigo | Define a identidade percebida de botões, seleção e foco de seleção | Aberta |
| 5 | Validar formalmente as combinações de cores e os tons semânticos | Embora os contrastes tenham sido calculados, a aprovação é institucional | Aberta |
| 6 | Definir se haverá tema escuro e quais sistemas o adotarão | Novo conjunto de tokens e validação de contraste | Aberta |
| 7 | Confirmar quais formatos de logo são canônicos (PNG, WebP ou SVG) e onde ficam armazenados | Evita divergência de ativos entre sistemas | Aberta |
| 8 | Definir política de hospedagem da fonte Inter (auto-hospedada ou fallback do sistema) | Desempenho, privacidade e consistência visual | Aberta |
| 9 | Validar textos, prazos, protocolos e valores usados como exemplo | Conteúdo de demonstração não deve ser interpretado como informação oficial | Aberta |
| 10 | Realizar testes com leitores de tela e dispositivos móveis reais | Complementa auditoria automática e testes em navegador | Recomendada |

Nenhuma pendência impede o uso técnico da versão 1.2.1 em protótipos e sistemas internos, desde que os sistemas não publiquem regras de marca como normativas antes da validação da comunicação institucional.

---

## 15. Registro de mudanças

### 15.1 Versão 1.2.3 — 17/12/2026

**Adicionado**

- Componente `.ds-quick-links` / `.ds-quick-link` (atalhos rápidos / grade de ícones) em `components.css`: ícone + rótulo centralizados, 8 colunas em 1 linha no desktop (4/2 responsivo). Demo em `ui-kit.html` (02.3) e contrato na seção 7.6.
- Tema (`inc/atalhos.php`, `intranet-ds.css`): "Atalhos rápidos em destaque" passou a usar o componente DS, limitado a 8 itens.

**Compatibilidade**

- Aditivo; nenhum token existente alterado. Sem JS.

### 15.2 Versão 1.2.2 — 16/12/2026

**Adicionado**

- Componente `.ds-hero` (Hero / Welcome) em `components.css`: saudação com `__greeting`/`__name`, lead, ações, painel de acessos rápidos (`__services`/`__service`) e acento institucional. Contrato na seção 7.17 e demo no `ui-kit.html`.
- Home da intranet (`front-page.php`) passou a usar classes `ds-hero*`; o CSS específico antigo do hero foi removido de `intranet-ds.css`.

**Compatibilidade**

- Aditivo; nenhum token existente alterado. O componente não exige JavaScript.

### 15.3 Versão 1.2.1 — 16/12/2026

**Adicionado**

- Componente de menu principal `.ds-nav` em `components.css`, com classes `.ds-nav__list`, `.ds-nav__item`, `.ds-nav__item--has-children`, `.ds-nav__link`, `.ds-nav__submenu`, `.ds-nav__subitem` e `.ds-nav__sublink`. O submenu usa grade de 2 colunas e o caret do Font Awesome 6 via `::after`.
- Contrato do componente em `design-system.md` (seção 7.16) e demo em `ui-kit.html`, seção `02.7 · NAVEGAÇÃO`.
- Menu desktop do tema (`header.php` + filtros em `inc/setup.php`) agora consome as classes DS; o botão de busca do header foi removido, mantendo o modal de busca e o atalho Ctrl+K.

**Alterado**

- Versões dos quatro arquivos da biblioteca e da documentação atualizadas para 1.2.1.

**Compatibilidade**

- Mudança aditiva; nenhum token ou classe existente foi alterado ou removido. O componente novo não exige JavaScript.

### 15.4 Versão 1.2.0 — 15/12/2026

**Adicionado**

- Novo componente de rodapé institucional `.ds-footer` em `components.css` com suporte às variantes `.ds-footer--accent` (faixa de 4 px nas quatro cores da marca), `.ds-footer--inverse` (fundo carvão `#373536` com `logodti_negativa.png` sem moldura) e `.ds-footer--compact`.
- Seção `02.8 · Rodapé institucional` em `ui-kit.html` com prévia das variantes, exemplo HTML copiável e adoção do componente no rodapé do próprio catálogo com `logodti_negativa.png` e a assinatura `Prefeitura de Três Corações` / `Design System · DTI — Departamento de Tecnologia da Informação`.
- Documentação das logos `logodti.png` e `logodti_negativa.png` (3508 × 956 px) e do contrato de componente (seção 7.15) neste documento.

**Compatibilidade**

- Mudança aditiva e compatível com a versão 1.1.0; nenhum token ou classe existente foi alterado ou removido.

### 15.5 Versão 1.1.0 — 15/12/2026

**Alterado**

- Cor primária de ação migrada do vermelho derivado (`#C72A30`) para o **azul institucional derivado**: `--ds-color-primary: #056B93` (5,95:1 com branco), hover `--ds-color-primary-hover: #075B7C` (7,51:1) e active `--ds-color-primary-active: #06465F` (10,25:1).
- Fundos e bordas da primária passam a usar a família azul: `--ds-color-primary-soft: #E8F7FD` (`--ds-blue-50`), `--ds-color-primary-soft-strong: #CFF0FC` (`--ds-blue-100`) e `--ds-color-primary-border: #A5E3F9` (`--ds-blue-200`).
- Adicionado o token primitivo `--ds-blue-600: #056B93` à escala azul; `--ds-blue-700` (`#075B7C`) e `--ds-blue-800` (`#06465F`), já usados em link/foco, passam a ser também o hover e o active da primária.
- `::selection` e a sombra do botão primário em `components.css` foram atualizadas para a família azul.
- Catálogo (`ui-kit.html`) e documentação sincronizados: swatches, amostras de contraste, contratos, checklist, pendências e referência rápida. Versão 1.1.0 nos quatro arquivos.

**Mantido**

- Cores primitivas da marca intactas: `#EB3238`, `#85BD42`, `#01AFEF`, `#FEC617` e `#373536`.
- O vermelho institucional e a escala `--ds-red-*` permanecem para acentos de marca e usos decorativos; erros e ações destrutivas continuam com `--ds-color-danger: #B91C1C`.
- Tons semânticos, tipografia, componentes e APIs `data-*` sem mudanças.

**Motivo**

- Na interface, o vermelho como cor de ação primária transmitia a sensação de erro. O azul institucional é mais adequado a ações primárias, preserva a identidade da marca e deixa o vermelho com um significado semântico claro (erro/perigo) e decorativo.

**Compatibilidade**

- Nenhuma classe ou token foi renomeado ou removido; sistemas que já consomem `--ds-color-primary*` e `.ds-btn--primary` herdam a nova cor automaticamente. A mudança é visual e compatível com a API existente.

### 15.6 Versão 1.0.0 — 15/12/2026

**Adicionado**

- `design-tokens.css` com tokens de marca, escalas derivadas, neutros, semânticas, papéis de interface, tipografia, espaçamento, raios, sombras, movimento, layout, camadas, controles e foco.
- `components.css` com reset, base tipográfica, layout, botões, formulários, badges, alertas, cards, indicadores, tabelas, modais, abas, breadcrumb, paginação, acordeão, spinner, skeleton, estado vazio, utilitários, movimento reduzido e alto contraste.
- `ui-kit.html` com fundamentos, componentes interativos, seção de acessibilidade, guia de implementação, três diálogos de demonstração e bloco comentado “Comportamentos reutilizáveis”.
- Documentação central reescrita e sincronizada com o código.

**Decidido**

- Namespace `.ds-*` para classes e `--ds-*` para tokens, substituindo os nomes genéricos do rascunho (`button`, `--color-*`) para evitar colisão entre sistemas.
- Cores primitivas da marca preservadas sem alteração: `#EB3238`, `#85BD42`, `#01AFEF`, `#FEC617` e `#373536`.
- Ação primária acessível em `#C72A30` (5,52:1 com branco), com hover `#A91D23` e active `#8C171C`; `#EB3238` reservado a uso decorativo.
- Links e foco em `#075B7C` (7,51:1 no branco); foco inverso em `#FEC617` (7,71:1 no carvão).
- Tons semânticos fortes com fundos suaves, fortes, borda e texto próprios, todos com contraste verificado.
- Texto mutado em `#475569` (7,58:1 no branco); `#64748B` restrito a placeholder e borda de controle.
- `components.css` organizado em `@layer ds.reset, ds.base, ds.layout, ds.components, ds.utilities`, sem importar os tokens; ordem de carregamento documentada como obrigatória.
- Uso de HTML nativo para interações: `<dialog>` + `showModal()` para modais e `<details>`/`<summary>` para acordeão.
- Sem dependências externas, sem build e sem fontes remotas. `color-scheme: light`; tema escuro mantido como evolução.

**Justificativa do vermelho primário acessível**

O vermelho institucional `#EB3238` sobre branco alcança apenas 4,16:1, abaixo do mínimo de 4,5:1 da WCAG 2.2 AA para texto normal. Como o vermelho é a cor de ação desejada para a identidade municipal, foi derivado `#C72A30` (mesma família, mais escuro), que atinge 5,52:1 com texto branco e preserva hierarquia visual. Os estados hover (`#A91D23`, 7,27:1) e active (`#8C171C`, 9,32:1) continuam a progressão de contraste. O tom original permanece intacto nos tokens de marca e em usos decorativos.

**Corrigido durante a validação**

- Ordenação de tabela: o primeiro clique em uma coluna ainda sem `aria-sort` agora marca corretamente o cabeçalho ativo e zera os demais.
- Overflow horizontal da página em telas pequenas: `.ds-table-wrap` recebeu `position: relative` para conter elementos `.ds-sr-only` absolutamente posicionados dentro da tabela; o cabeçalho do catálogo ganhou ajuste responsivo para a logo oficial.
- Referências inexistentes a `--ds-color-neutral-*` em `components.css` foram substituídas por tokens semânticos válidos (texto mutado, texto desabilitado e borda).
- Nome acessível do link da marca e do card interativo, e nível de título do estado vazio, foram ajustados para eliminar falhas apontadas pelo Lighthouse.
- Auditoria final do catálogo: Acessibilidade 100, Boas práticas 100, SEO 100; sem erros no console.

**Não incluído nesta versão**

- Toast, Tooltip, Dropdown, Popover, Drawer, Header/Sidebar de aplicação, DataGrid, Avatar, DatePicker dedicado e Dialog não modal.
- Tema escuro.
- Pacote de distribuição, build ou publicação em registro de pacotes.

---

## 16. Referência rápida

| Elemento | Padrão v1.2.2 |
|---|---|
| **Arquivos** | `design-tokens.css` → `components.css` → aplicação; catálogo em `ui-kit.html` |
| **Namespace** | Classes `.ds-*`; tokens `--ds-*` |
| **Cor primária de ação** | `--ds-color-primary: #056B93` (azul institucional derivado; 5,95:1 com branco) |
| **Hover / active da primária** | `#075B7C` / `#06465F` |
| **Vermelho institucional (marca e acentos)** | `--ds-brand-red: #EB3238`; reservado a acentos e ao estado de erro/perigo |
| **Cores institucionais de apoio** | `--ds-brand-green: #85BD42`, `--ds-brand-blue: #01AFEF`, `--ds-brand-yellow: #FEC617` |
| **Cor escura institucional** | `--ds-brand-charcoal: #373536` |
| **Link e foco** | `#075B7C`; foco inverso `#FEC617` |
| **Sucesso / atenção / erro / informação** | `#15803D` / `#B45309` / `#B91C1C` / `#0369A1` |
| **Fonte de interface** | Inter (preferencial), Segoe UI, system-ui, sem fonte remota |
| **Fundo padrão** | `#F8FAFC` (`--ds-color-background`) |
| **Superfície** | `#FFFFFF` (`--ds-color-surface`) |
| **Texto principal / secundário / mutado** | `#0F172A` / `#334155` / `#475569` |
| **Placeholder / borda de controle** | `#64748B` |
| **Borda estrutural** | `#E2E8F0` |
| **Raio padrão** | 8 px (`--ds-radius-md`) |
| **Espaçamento base** | 4 px |
| **Altura mínima de controle** | 44 px (36 px em tabelas densas; 48 px em destaque) |
| **Foco** | Contorno de 3 px com deslocamento de 2 px |
| **Movimento** | 120–280 ms; neutralizado em `prefers-reduced-motion` |
| **Referência de acessibilidade** | WCAG 2.2 nível AA |
| **Dependências** | Design System; Font Awesome 6 opcional para o caret do menu principal |
| **Versão** | 1.2.3 |

---

**Fim do documento — Design System da Prefeitura de Três Corações · versão 1.2.2.**
