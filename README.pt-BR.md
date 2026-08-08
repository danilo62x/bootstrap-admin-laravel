# Bootstrap Admin / Laravel

[Read in English](./README.md)

[![Licença: MIT](https://img.shields.io/badge/Licen%C3%A7a-MIT-blue.svg)](./LICENSE) ![Grátis](https://img.shields.io/badge/pre%C3%A7o-gr%C3%A1tis-brightgreen)

Bootstrap Admin / Laravel é a implementação em Laravel do layout admin Bootstrap: 5 templates irmãos compartilham as mesmas 25 telas e a mesma identidade visual, um por stack. Este aqui é feito com Laravel 11 e Blade, estilizado com Bootstrap 5.3 compilado a partir do Sass. Autenticação e dados são fictícios, então a aplicação inteira roda sem backend. Vem com tema claro e escuro, três idiomas e pipeline de assets com Vite.

Demonstração ao vivo: https://template.dev.br/preview/bootstrap-admin-laravel/

## Páginas incluídas

25 views Blade em `resources/views/pages/`:

- Landing: página pública de marketing com hero, recursos e planos
- Login: formulário de acesso com validação e credenciais fictícias
- Register: formulário de criação de conta
- ForgotPassword: pedido de link de redefinição
- ResetPassword: formulário para definir a nova senha
- Dashboard: cartões de KPI com sparklines, gráficos e atividade recente
- Charts: página de analytics com gráficos de barra, área e rosca (ApexCharts)
- Forms: inputs, selects, date picker, upload de arquivos e validação inline
- Tables: tabela com ordenação, filtros, paginação e seleção de linhas
- Components: catálogo dos componentes de UI base
- UiAdvanced: modais, abas, toasts e outros widgets compostos
- Typography: escala tipográfica, títulos e utilitários de texto
- Integrations: cartões de serviços externos com liga/desliga
- Profile: página do usuário com dados pessoais e atividade
- Pricing: comparativo de planos
- Settings: preferências do app, tema e idioma
- Inbox: tela estilo webmail com pastas e lista de mensagens
- FileManager: listagem de arquivos com pastas e ações
- Gallery: grade de imagens
- Invoice: detalhe de fatura pronto para impressão
- Billing: formas de pagamento e histórico de faturas
- Documentation: página de referência do template dentro do app
- Maintenance: página isolada de manutenção
- ComingSoon: página isolada de pré-lançamento
- NotFound: página de erro 404

## Stack

- Laravel 11 sobre PHP 8.2 ou mais novo
- Bootstrap 5.3 compilado a partir do Sass
- Templates Blade com layouts, componentes e slots
- Alpine.js 3.14 com o plugin collapse para o comportamento no cliente
- Vite 6 via `laravel-vite-plugin` 1.0
- i18n no cliente, lendo os dicionários JSON de `public/assets/i18n/` (en, es, pt-BR)
- ApexCharts 5 carregado por CDN nas páginas de gráfico
- Autenticação fictícia por sessão, com middleware de rota
- PWA instalável: web manifest e service worker offline-first

## Requisitos

- PHP 8.2 ou mais novo
- Composer
- Node.js 18 ou mais novo

Não precisa de banco: a autenticação é fictícia e o `.env.example` usa os drivers `file` de sessão e cache.

## Como rodar

```bash
composer install
cp .env.example .env
php artisan key:generate
npm install
npm run dev        # Vite (deixe rodando)
php artisan serve  # http://localhost:8000
```

Credenciais de demonstração, definidas em `app/Support/MockUsers.php`:

- `admin@template.com` / `admin123`
- `user@template.com` / `user123`

## Build de produção

```bash
npm run build
```

O Vite grava os assets com hash em `public/build/`. O deploy é igual ao de qualquer app Laravel 11: aponte o servidor web para `public/`.

## Estrutura do projeto

```
app/
├── Http/              controllers e o middleware de autenticação
└── Support/           MockUsers.php, MenuRegistry.php e dados fictícios
public/
├── assets/i18n/       en.json, es.json, pt-BR.json
├── manifest.webmanifest, sw.js, pwa-*.png
resources/
├── css/               app.scss
├── js/                app.js, i18n.js, pwa.js
└── views/
    ├── components/    componentes Blade (cards, tabelas, campos)
    ├── layouts/       app.blade.php e blank.blade.php
    └── pages/         25 views de página
routes/web.php         tabela de rotas
```

## Tema e personalização

O `resources/css/app.scss` sobrescreve as variáveis Sass do Bootstrap antes do `@import "bootstrap/scss/bootstrap"`: `$primary` (#465fff), as cores de estado, `$font-family-sans-serif` (Outfit), a escala de raio e `$enable-shadows: false`. Abaixo ficam os tokens de design em tempo de execução, declarados como custom properties: a rampa da marca (`--color-brand-25` até `--color-brand-950`, com o 500 como primária #465fff), as cores de estado e os tokens semânticos de superfície sob o prefixo `--tx-` (sidebar, header, card, borda, texto). O modo escuro troca os valores `--tx-` em tempo de execução, a partir de uma classe no elemento raiz. Para trocar a marca, altere a rampa e os valores `--tx-` juntos. Mudar `$primary` recompila os componentes do framework; mudar a rampa da marca atualiza tudo o que é guiado por tokens, então mantenha os dois em sincronia.

## Internacionalização

Três idiomas em `public/assets/i18n/`: inglês, espanhol e português do Brasil. O `resources/js/i18n.js` busca o dicionário JSON, traduz cada nó `[data-i18n]` e guarda a escolha no `localStorage`. O texto escrito nas views Blade é o fallback, então uma chave sem tradução ainda renderiza.

## O mesmo layout em outras stacks

Este repositório é uma de 5 implementações do mesmo layout admin Bootstrap. Todas têm as mesmas 25 telas e a mesma identidade visual, e todas são gratuitas:

- React 19: https://github.com/danilo62x/bootstrap-admin-react
- Vue 3: https://github.com/danilo62x/bootstrap-admin-vue3
- Angular 19: https://github.com/danilo62x/bootstrap-admin-angular
- Static HTML: https://github.com/danilo62x/bootstrap-admin-html

O catálogo completo de templates gratuitos e pagos está em https://template.dev.br

## Apoie o projeto

Este template é gratuito e licenciado sob MIT. Se ele te poupar tempo, você pode apoiar o trabalho com uma doação em https://template.dev.br/doar?template=bootstrap-admin-laravel

## Licença

[MIT](./LICENSE), copyright 2026 Danilo Quinelato.
