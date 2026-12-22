---
name: "MarkPrint Design"
description: "Sistema de design mobile-first de alto contraste para o e-commerce de papelaria e comunicação visual personalizável MarkPrint Design."
---

## Overview

**MarkPrint Design** é um e-commerce brasileiro de papelaria personalizável e comunicação visual (criativos digitais, banners, flyers, identidade visual e materiais impressos personalizados como canecas, kits e brindes). O público-alvo reúne desde empresas que buscam presença visual marcante até pessoas que presenteiam e valorizam design autoral.

- **Tom e Personalidade:** Criativo, moderno, ousado e limpo, com a marca sempre em primeiro plano.
- **Idioma e Moeda:** Português do Brasil (`pt-BR`), moeda em Real (`BRL`, `R$`).
- **Direção Visual:** Loja real, mobile-first, com identidade forte baseada em preto profundo (`#0A0A0A`), papel quente (`#F7F4EC`), amarelo vibrante (`#FFE600`) e o gradiente assinatura ciano → amarelo → magenta (`#2AD4FF` → `#FFE600` → `#FF2D9B`).
- **Restrições Obrigatórias (Do's and Don'ts):**
  - **NÃO** usar visual genérico de IA: sem roxo genérico, sem estética cream + terracota, sem excesso de cards no hero, sem pills excessivas e sem glow neon.
  - **NÃO** usar Inter, Roboto ou Arial como fonte de identidade.
  - **NÃO** dar aparência de dashboard às páginas de marketing e loja; o visual operacional fica restrito ao painel administrativo.
  - **Personalização condicionada ao login:** visitantes veem o aviso e o CTA "Entrar para personalizar"; apenas usuários logados acessam os campos de acabamento, upload de arte e observações.

## Colors

A paleta combina superfícies escuras de alto impacto (header sticky e hero em `#0A0A0A`) com um fundo editorial claro e quente (`#F7F4EC`) para catálogo, página de produto e checkout. As cores de marca especificadas pelo manual de identidade (`#000000`, `#57C2E3`, `#F4E600`, `#C92382` no PDF original) são refinadas para uso digital nos tokens `ink` (`#0A0A0A`), `mark-cyan` (`#2AD4FF`), `mark-yellow` (`#FFE600`) e `mark-magenta` (`#FF2D9B`).

- **Preto / Ink (`#0A0A0A` e `#161616`):** Base do header sticky, do hero, das molduras de galeria e da sidebar do painel admin. Texto sobre preto usa `#F7F4EC` ou `#FFE600`.
- **Paper (`#F7F4EC` e `#EBE6DA`):** Fundo claro principal das páginas de catálogo, produto e fluxo de compra. Texto sobre claro usa `#0A0A0A` com secundário em opacidade 60–75% (`on-surface-variant`).
- **Mark Yellow (`#FFE600`):** Cor primária de ação (CTAs, foco em inputs, destaques de marca), sempre pareada com texto preto `#0A0A0A` para máximo contraste.
- **Gradiente Ciano → Magenta (`#2AD4FF` → `#FF2D9B`):** Usado na marca e em detalhes pontuais do hero, nunca como fundo genérico de interface.

```yaml
colors:
  ink: "#0A0A0A"
  ink-soft: "#161616"
  paper: "#F7F4EC"
  paper-muted: "#EBE6DA"
  mark-yellow: "#FFE600"
  mark-cyan: "#2AD4FF"
  mark-magenta: "#FF2D9B"
  success: "#15803D"
  on-success: "#FFFFFF"
  warning: "#B45309"
  on-warning: "#FFFFFF"
  light:
    primary: "#FFE600"
    on-primary: "#0A0A0A"
    primary-hover: "#DEC800"
    primary-container: "#FFF2A8"
    on-primary-container: "#201C00"
    secondary: "#2AD4FF"
    on-secondary: "#0A0A0A"
    secondary-container: "#DCF5FF"
    on-secondary-container: "#001F28"
    tertiary: "#FF2D9B"
    on-tertiary: "#0A0A0A"
    tertiary-container: "#FFECF0"
    on-tertiary-container: "#3E0021"
    surface: "#F7F4EC"
    on-surface: "#0A0A0A"
    surface-container: "#FFFFFF"
    on-surface-container: "#0A0A0A"
    surface-muted: "#EBE6DA"
    on-surface-muted: "#0A0A0A"
    on-surface-variant: "#474646"
    outline: "#8F8D8D"
    outline-variant: "#C9C6C5"
    error: "#BA1A1A"
    on-error: "#FFFFFF"
  dark:
    primary: "#FFE600"
    on-primary: "#0A0A0A"
    primary-hover: "#FDE400"
    surface: "#0A0A0A"
    on-surface: "#F7F4EC"
    surface-container: "#161616"
    on-surface-container: "#F7F4EC"
    on-surface-variant: "#C9C6C5"
    outline: "#5D5D5D"
    outline-variant: "#313030"
    error: "#FF897D"
    on-error: "#410002"
```

## Typography

A tipografia equilibra expressividade de marca e legibilidade funcional em telas mobile. **Syne** (Bold/ExtraBold) assume títulos de impacto e marca; **Manrope** (400–700) conduz toda a leitura de interface, preços, formulários e descrições; **JetBrains Mono** padroniza códigos SKU e identificadores de pedido.

```yaml
typography:
  display-lg:
    fontFamily: "Syne"
    fontSize: 56px
    fontWeight: 800
    lineHeight: 62px
    letterSpacing: -1.5px
  display-lg-mobile:
    fontFamily: "Syne"
    fontSize: 32px
    fontWeight: 800
    lineHeight: 38px
    letterSpacing: -0.75px
  display-md:
    fontFamily: "Syne"
    fontSize: 40px
    fontWeight: 700
    lineHeight: 46px
    letterSpacing: -1px
  display-md-mobile:
    fontFamily: "Syne"
    fontSize: 28px
    fontWeight: 700
    lineHeight: 34px
    letterSpacing: -0.5px
  headline-lg:
    fontFamily: "Syne"
    fontSize: 32px
    fontWeight: 700
    lineHeight: 38px
    letterSpacing: -0.5px
  headline-md:
    fontFamily: "Syne"
    fontSize: 24px
    fontWeight: 700
    lineHeight: 30px
    letterSpacing: -0.25px
  headline-sm:
    fontFamily: "Syne"
    fontSize: 20px
    fontWeight: 700
    lineHeight: 26px
    letterSpacing: 0px
  title-lg:
    fontFamily: "Manrope"
    fontSize: 18px
    fontWeight: 700
    lineHeight: 24px
    letterSpacing: 0px
  title-md:
    fontFamily: "Manrope"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 22px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Manrope"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 24px
    letterSpacing: 0px
  body-md:
    fontFamily: "Manrope"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 21px
    letterSpacing: 0px
  body-sm:
    fontFamily: "Manrope"
    fontSize: 12px
    fontWeight: 400
    lineHeight: 18px
    letterSpacing: 0px
  label-lg:
    fontFamily: "Manrope"
    fontSize: 14px
    fontWeight: 700
    lineHeight: 20px
    letterSpacing: 0.2px
  label-md:
    fontFamily: "Manrope"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.4px
  label-sm:
    fontFamily: "Manrope"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.5px
  mono-sm:
    fontFamily: "JetBrains Mono"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 16px
    letterSpacing: 0.25px
```

## Layout & Spacing

Abordagem **mobile-first** com grade fluida no mobile (margens de `16px`, 1 coluna) evoluindo para grade fixa centralizada de largura máxima `1200px` no desktop (2 colunas na página de produto e checkout, 3 colunas no grid do catálogo). A escala segue múltiplos de `4px` e `8px`.

```yaml
spacing:
  xs: 4px
  sm: 8px
  md: 16px
  lg: 24px
  xl: 32px
  2xl: 48px
  3xl: 64px
  page-margin: 16px
  section: 48px
```

## Elevation & Depth

Hierarquia construída por **contraste tonal e bordas sutis**, evitando sombras difusas pesadas ou efeitos de brilho neon:

- **Blocos de marca e navegação:** Contraste direto entre `#0A0A0A` (header/hero) e `#F7F4EC` (conteúdo).
- **Painéis e cards no tema claro:** Fundo branco translúcido (`#FFFFFF` com `bg-light-surface-container/90`) e borda sutil (`1px solid #C9C6C5`).
- **Estados de foco:** Anel de foco nítido em `#FFE600` (`ring-2 ring-mark-yellow`) em inputs e controles interativos.

## Shapes

Cantos levemente arredondados em botões (nunca formato pill em CTAs principais) e cantos de `16px` em painéis e cards de produto.

```yaml
rounded:
  sm: 4px
  DEFAULT: 8px
  md: 10px
  lg: 16px
  xl: 20px
  full: 9999px
```

## Motion & Micro-interaction

Movimento rápido, preciso e sem loops decorativos. Mudanças de estado em botões e inputs respondem em `120ms` com desaceleração limpa, enquanto painéis e drawers entram em `220ms`. Respeita `prefers-reduced-motion` e anima apenas `transform`, `opacity` e `background-color`.

```yaml
motion:
  state-change:
    duration: 120ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 220ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 150ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

- **Tom:** Direto, criativo e confiável, sem jargões técnicos para o cliente final.
- **Capitalização:** Sentence case em títulos, labels e botões; uppercase reservado apenas para micro-tags de categoria e SKU.
- **CTAs orientados à ação:** "Comprar", "Entrar para personalizar", "Selecionar arquivo", "Ir para checkout", "Confirmar pedido (simulado)", "Enviar briefing".
- **Preços e formatos:** Sempre em Real brasileiro com vírgula decimal (`R$ 49,90`). Avisos transparentes na fase atual ("prévia da arte antes da produção", "checkout simulado na fase atual").

## Regras de Composição e Fluxos

- **Header:** Sticky preto (`#0A0A0A`), logo colorida da MarkPrint, links claros (`#F7F4EC`) e CTA primário amarelo (`#FFE600`) com texto preto.
- **Hero:** Uma única composição — marca + 1 headline + 1 subtítulo + CTAs + 1 visual dominante com gradiente ciano → magenta, sem excesso de cards.
- **Página de Produto (ex.: Caneca Cerâmica Branca 325ml):** Breadcrumb (`Início / Catálogo / Canecas`); desktop em 2 colunas (galeria quadrada em fundo preto à esquerda | buy box à direita); mobile empilhado. Visitante vê apenas aviso + botões Entrar / Criar conta; usuário logado vê select Acabamento, upload de arte, observações, quantidade e CTA amarelo "Comprar".
- **Catálogo:** Título "Catálogo", filtro de busca, select de categoria e botão Filtrar; grid responsivo (1 col mobile, 2 tablet, 3 desktop) sobre fundo `#F7F4EC`.
- **Carrinho e Checkout:** Carrinho com itens personalizados ("arte anexada"), quantidade editável, remover e subtotal; Checkout em 2 colunas no desktop (dados + endereço | resumo) com aviso de pedido "aguardando revisão".
- **Arte sob Encomenda:** Exclusivo para usuários logados; headline forte + briefing curto + formulário completo + upload de referência.
- **Painel Admin (MarkPrint Admin):** Sidebar escura (`#0A0A0A` / `#161616`), gestão de Categorias, Produtos, Pedidos (`pending_review` → `in_production` → `ready` → `shipped` / `cancelled`) e Artes sob encomenda (orçar em centavos, aprovar, converter em pedido).

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
- **Typography** → `@components/typography.html` — `typography-display`, `typography-body`, `typography-label`
