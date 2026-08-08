# Bootstrap Admin / Laravel

[Leia em português](./README.pt-BR.md)

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](./LICENSE) ![Free](https://img.shields.io/badge/price-free-brightgreen)

Bootstrap Admin / Laravel is the Laravel implementation of the Bootstrap admin layout: 5 sibling templates share the same 25 screens and the same visual identity, one per stack. This one is built with Laravel 11 and Blade, styled with Bootstrap 5.3 compiled from Sass. Authentication and data are mocked, so the whole application runs without a backend. It ships with a light and a dark theme, three languages and an installable PWA setup.

Live preview: https://template.dev.br/preview/bootstrap-admin-laravel/

## Pages included

25 Blade views in `resources/views/pages/`:

- Landing: public marketing page with hero, feature and pricing sections
- Login: sign-in form with validation and mock credentials
- Register: account creation form
- ForgotPassword: request form for a reset link
- ResetPassword: form to set a new password
- Dashboard: KPI stat cards with sparklines, charts and recent activity
- Charts: analytics page with bar, area and donut charts (ApexCharts)
- Forms: inputs, selects, date picker, file upload and inline validation
- Tables: data table with sorting, filtering, pagination and row selection
- Components: catalog of the base UI components
- UiAdvanced: modals, tabs, toasts and other composite widgets
- Typography: type scale, headings and text helpers
- Integrations: third-party service cards with toggles
- Profile: user page with personal data and activity
- Pricing: plan comparison
- Settings: application preferences, theme and language
- Inbox: mail-style app screen with folders and message list
- FileManager: file listing with folders and file actions
- Gallery: image grid
- Invoice: printable invoice detail
- Billing: payment methods and invoice history
- Documentation: in-app reference page for the template
- Maintenance: standalone downtime page
- ComingSoon: standalone pre-launch page
- NotFound: 404 error page

## Tech stack

- Laravel 11 on PHP 8.2 or newer
- Bootstrap 5.3 compiled from Sass
- Blade templates with layouts, components and slots
- Alpine.js 3.14 with the collapse plugin for client-side behaviour
- Vite 6 through `laravel-vite-plugin` 1.0
- Client-side i18n reading JSON dictionaries from `public/assets/i18n/` (en, es, pt-BR)
- ApexCharts 5 loaded from CDN on the chart pages
- Session-based mock auth with a route middleware
- Installable PWA: web manifest plus an offline-first service worker

## Requirements

- PHP 8.2 or newer
- Composer
- Node.js 18 or newer

No database is needed: auth is mocked and `.env.example` uses the `file` session and cache drivers.

## Getting started

```bash
composer install
cp .env.example .env
php artisan key:generate
npm install
npm run dev        # Vite asset server (keep running)
php artisan serve  # app at http://localhost:8000
```

Demo credentials, defined in `app/Support/MockUsers.php`:

- `admin@template.com` / `admin123`
- `user@template.com` / `user123`

## Build for production

```bash
npm run build
```

Vite writes hashed assets to `public/build/`. Deploy it as any Laravel 11 app, pointing the web server at `public/`.

## Project structure

```
app/
├── Http/              controllers and the auth middleware
└── Support/           MockUsers.php, MenuRegistry.php and mock data
public/
├── assets/i18n/       en.json, es.json, pt-BR.json
├── manifest.webmanifest, sw.js, pwa-*.png
resources/
├── css/               app.scss
├── js/                app.js, i18n.js, pwa.js
└── views/
    ├── components/    Blade components (cards, tables, form fields)
    ├── layouts/       app.blade.php and blank.blade.php
    └── pages/         25 page views
routes/web.php         route table
```

## Theming and customization

`resources/css/app.scss` overrides the Bootstrap Sass variables before `@import "bootstrap/scss/bootstrap"`: `$primary` (#465fff), the state colors, `$font-family-sans-serif` (Outfit), the radius scale and `$enable-shadows: false`. Below that sit the runtime design tokens, declared as CSS custom properties: the brand ramp (`--color-brand-25` through `--color-brand-950`, with 500 as the primary #465fff), the state colors, and semantic surface tokens under the `--tx-` prefix (sidebar, header, card, border, text). Dark mode swaps the `--tx-` values at runtime, driven by a class on the root element. To rebrand the template, change the brand ramp and the `--tx-` values together. Changing `$primary` recompiles the framework components; changing the brand ramp updates everything driven by tokens, so keep the two in sync.

## Internationalization

Three locales ship in `public/assets/i18n/`: English, Spanish and Brazilian Portuguese. `resources/js/i18n.js` fetches the JSON dictionary, translates every `[data-i18n]` node and stores the choice in `localStorage`. The text written in the Blade views is the fallback, so an untranslated key still renders.

## The same layout in other stacks

This repository is one of 5 implementations of the same Bootstrap admin layout. Every one has the same 25 views and the same visual identity, and all of them are free:

- React 19: https://github.com/danilo62x/bootstrap-admin-react
- Vue 3: https://github.com/danilo62x/bootstrap-admin-vue3
- Angular 19: https://github.com/danilo62x/bootstrap-admin-angular
- Static HTML: https://github.com/danilo62x/bootstrap-admin-html

The full catalog of free and paid templates is at https://template.dev.br

## Support this project

This template is free and MIT licensed. If it saves you time, you can support the work with a donation at https://template.dev.br/doar?template=bootstrap-admin-laravel

## License

[MIT](./LICENSE), copyright 2026 Danilo Quinelato.
