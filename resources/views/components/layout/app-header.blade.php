@props(['pageTitle' => 'Dashboard'])

@php
    $user = $currentUser ?? null;
    $initials = '?';
    if ($user && !empty($user['name'])) {
        $parts = explode(' ', $user['name']);
        $initials = strtoupper(substr($parts[0], 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : ''));
    }
    $mockNotifications = [
        ['id' => 1, 'title' => 'Novo pedido #00231 recebido', 'time' => 'Há 5 min', 'read' => false],
        ['id' => 2, 'title' => 'Pagamento confirmado de Marina Costa', 'time' => 'Há 32 min', 'read' => false],
        ['id' => 3, 'title' => 'Pedro Alves se cadastrou', 'time' => 'Há 1 hora', 'read' => false],
        ['id' => 4, 'title' => 'Backup semanal concluído', 'time' => 'Ontem', 'read' => true],
    ];
@endphp

<header
    class="surface-header sticky-top d-flex w-100 border-bottom"
    style="z-index:30;"
    x-data="{ notifOpen: false, userOpen: false, langOpen: false, showClearData: false }"
>
    <div class="d-flex flex-grow-1 align-items-center justify-content-between gap-4 px-4 py-3 px-md-5">
        <div class="d-flex align-items-center gap-3">
            <button
                type="button"
                class="btn d-flex align-items-center justify-content-center rounded-2 border border-themed text-muted-tx p-0"
                style="height:2.5rem; width:2.5rem;"
                @click="window.innerWidth < 1024 ? $store.ui.toggleSidebarMobile() : $store.ui.toggleSidebar()"
                aria-label="Alternar menu"
            >
                <x-icon name="menu" :size="20" />
            </button>

            <div class="d-none d-md-block">
                <form @submit.prevent>
                    <div class="position-relative">
                        <span class="position-absolute top-50 translate-middle-y text-muted-tx" style="left:.75rem; pointer-events:none;">
                            <x-icon name="search" :size="18" />
                        </span>
                        <input
                            type="text"
                            placeholder="Buscar ou digitar comando..."
                            class="form-control border-themed text-body ps-5 pe-5 focus-ring"
                            style="height:2.5rem; width:260px; background-color:var(--tx-border-subtle);"
                        />
                        <kbd class="position-absolute top-50 translate-middle-y rounded border border-themed surface-card px-2 py-1 small text-muted-tx" style="right:.75rem;">
                            ⌘ K
                        </kbd>
                    </div>
                </form>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2">
            {{-- Language switcher --}}
            <div
                class="position-relative"
                x-data="{
                    lang: (window.I18n && window.I18n.getLang()) || 'pt-BR',
                    langs: (window.I18n && window.I18n.LANGUAGES) || [{ code: 'pt-BR', label: 'Português', flag: '🇧🇷' }],
                    get current() { return this.langs.find(l => l.code === this.lang) || this.langs[0]; },
                    choose(code) { this.lang = code; langOpen = false; if (window.I18n) window.I18n.setLang(code); },
                }"
                @click.outside="langOpen = false"
            >
                <button
                    type="button"
                    class="btn d-flex align-items-center justify-content-center rounded-circle border border-themed p-0"
                    style="height:2.5rem; width:2.5rem;"
                    :title="current.label"
                    aria-label="Idioma"
                    @click="langOpen = !langOpen; notifOpen = false; userOpen = false"
                >
                    <span aria-hidden x-text="current.flag"></span>
                </button>
                <div
                    x-show="langOpen"
                    x-transition
                    class="surface-card position-absolute end-0 mt-2 rounded-3 border py-1 shadow-theme-lg"
                    style="width:11rem; display: none;"
                >
                    <template x-for="l in langs" :key="l.code">
                        <button
                            type="button"
                            class="btn d-flex w-100 align-items-center gap-2 px-4 py-2 small text-start rounded-0"
                            :class="l.code === lang ? 'fw-medium text-brand' : 'text-body'"
                            @click="choose(l.code)"
                        >
                            <span aria-hidden x-text="l.flag"></span>
                            <span x-text="l.label"></span>
                            <x-icon name="check" :size="14" class="ms-auto" ::style="l.code !== lang && 'visibility:hidden'" />
                        </button>
                    </template>
                </div>
            </div>

            {{-- Dark mode toggle --}}
            <button
                type="button"
                class="btn d-flex align-items-center justify-content-center rounded-circle border border-themed text-muted-tx p-0"
                style="height:2.5rem; width:2.5rem;"
                @click="$store.ui.toggleDarkMode()"
                :aria-label="$store.ui.darkMode ? 'Modo claro' : 'Modo escuro'"
            >
                <template x-if="$store.ui.darkMode"><span><x-icon name="sun" :size="18" /></span></template>
                <template x-if="!$store.ui.darkMode"><span><x-icon name="moon" :size="18" /></span></template>
            </button>

            {{-- Notifications --}}
            <div class="position-relative" @click.outside="notifOpen = false">
                <button
                    type="button"
                    class="btn position-relative d-flex align-items-center justify-content-center rounded-circle border border-themed text-muted-tx p-0"
                    style="height:2.5rem; width:2.5rem;"
                    aria-label="Notificações"
                    @click="notifOpen = !notifOpen; userOpen = false; langOpen = false"
                >
                    <x-icon name="bell" :size="18" />
                    <span class="position-absolute" style="top:.375rem; right:.375rem;">
                        <span class="position-absolute d-inline-flex rounded-circle" style="height:.5rem; width:.5rem; background-color:var(--color-error-500); opacity:.75;"></span>
                        <span class="position-relative d-inline-flex rounded-circle" style="height:.5rem; width:.5rem; background-color:var(--color-error-500);"></span>
                    </span>
                </button>
                <div
                    x-show="notifOpen"
                    x-transition
                    class="surface-card position-absolute end-0 mt-2 rounded-3 border shadow-theme-lg"
                    style="width:20rem; display: none;"
                >
                    <div class="d-flex align-items-center justify-content-between border-bottom border-themed px-4 py-3">
                        <p class="small fw-semibold text-heading m-0">Notificações</p>
                        <span class="rounded-pill bg-brand-subtle px-2 py-1 fw-medium text-brand" style="font-size:10px;">
                            3 novas
                        </span>
                    </div>
                    <ul class="overflow-y-auto list-unstyled m-0" style="max-height:18rem;">
                        @foreach ($mockNotifications as $n)
                            <li class="d-flex gap-3 px-4 py-3 border-bottom border-themed">
                                <span class="mt-1 d-flex flex-shrink-0 rounded-circle" style="height:.5rem; width:.5rem; background-color: {{ $n['read'] ? '#d0d5dd' : 'var(--color-brand-500)' }};"></span>
                                <div class="flex-fill">
                                    <p class="small fw-medium text-heading m-0">{{ $n['title'] }}</p>
                                    <p class="text-muted-tx m-0" style="font-size:12px;">{{ $n['time'] }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                    <div class="border-top border-themed px-4 py-2">
                        <button class="btn btn-link w-100 text-center fw-medium text-brand text-decoration-none" style="font-size:12px;">
                            Ver todas
                        </button>
                    </div>
                </div>
            </div>

            {{-- User dropdown --}}
            <div class="position-relative" @click.outside="userOpen = false">
                <button type="button" class="btn d-flex align-items-center gap-3 ms-1 p-0" @click="userOpen = !userOpen; notifOpen = false; langOpen = false">
                    <span class="d-none d-lg-block text-end">
                        <span class="d-block small fw-medium text-heading">{{ $user['name'] ?? 'Convidado' }}</span>
                        <span class="d-block text-muted-tx" style="font-size:12px;">{{ $user['role'] ?? '—' }}</span>
                    </span>
                    <span class="d-flex align-items-center justify-content-center rounded-circle bg-brand fw-semibold text-white" style="height:2.5rem; width:2.5rem;">{{ $initials }}</span>
                    <x-icon name="chevron-down" :size="16" class="text-muted-tx" />
                </button>

                <div
                    x-show="userOpen"
                    x-transition
                    class="surface-card position-absolute end-0 mt-2 rounded-3 border shadow-theme-lg"
                    style="width:14rem; display: none;"
                >
                    <div class="border-bottom border-themed px-4 py-3">
                        <p class="small fw-medium text-heading m-0">{{ $user['name'] ?? 'Convidado' }}</p>
                        <p class="text-muted-tx m-0" style="font-size:12px;">{{ $user['email'] ?? '' }}</p>
                    </div>
                    <ul class="py-1 list-unstyled m-0">
                        <li>
                            <a href="{{ route('profile') }}" class="d-flex align-items-center gap-2 px-4 py-2 small text-body text-decoration-none" @click="userOpen = false">
                                <x-icon name="user" :size="16" /> Meu perfil
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('settings') }}" class="d-flex align-items-center gap-2 px-4 py-2 small text-body text-decoration-none" @click="userOpen = false">
                                <x-icon name="settings" :size="16" /> Configurações
                            </a>
                        </li>
                        <li>
                            <button type="button" class="btn d-flex w-100 align-items-center gap-2 px-4 py-2 small text-body text-start rounded-0" @click="userOpen = false; $store.ui.openCookieBanner()">
                                <x-icon name="cookie" :size="16" /> Preferências de cookies
                            </button>
                        </li>
                        <li>
                            <button type="button" class="btn d-flex w-100 align-items-center gap-2 px-4 py-2 small text-body text-start rounded-0" @click="userOpen = false; showClearData = true">
                                <x-icon name="trash" :size="16" /> Limpar dados do navegador
                            </button>
                        </li>
                    </ul>
                    <div class="border-top border-themed py-1">
                        <form method="POST" action="{{ route('logout') }}" class="m-0">
                            @csrf
                            <button type="submit" class="btn d-flex w-100 align-items-center gap-2 px-4 py-2 small text-danger text-start rounded-0">
                                <x-icon name="logout" :size="16" /> Sair
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Clear data modal --}}
    <div
        x-show="showClearData"
        x-transition.opacity
        class="position-fixed top-0 start-0 end-0 bottom-0 d-flex align-items-center justify-content-center p-4"
        style="z-index:70; display: none;"
    >
        <div class="position-absolute top-0 start-0 end-0 bottom-0" style="background-color:rgba(16,24,40,.5);" @click="showClearData = false"></div>
        <div class="surface-card position-relative w-100 rounded-3 border shadow-theme-lg" style="max-width:28rem;">
            <div class="border-bottom border-themed px-4 py-3">
                <h3 class="fs-6 fw-semibold text-heading m-0">Limpar dados do navegador</h3>
            </div>
            <div class="d-flex align-items-start gap-4 px-4 py-4">
                <span class="flex-shrink-0" style="color:var(--color-warning-500);"><x-icon name="info" :size="32" /></span>
                <div>
                    <p class="small fw-semibold text-heading m-0">Esta ação não pode ser desfeita.</p>
                    <p class="mt-2 small text-muted-tx m-0">Todos os dados salvos localmente serão removidos.</p>
                </div>
            </div>
            <div class="d-flex justify-content-end gap-3 border-top border-themed px-4 py-3">
                <button class="btn btn-light border border-themed px-4 py-2 small fw-medium text-body" @click="showClearData = false">Cancelar</button>
                <button class="btn d-flex align-items-center gap-2 px-4 py-2 small fw-medium text-white" style="background-color:var(--color-error-500);" @click="window.clearBrowserData()">
                    <x-icon name="trash" :size="16" /> Limpar tudo
                </button>
            </div>
        </div>
    </div>
</header>
