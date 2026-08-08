@props(['pageTitle' => 'Dashboard'])

<div class="d-flex overflow-hidden" style="height:100vh; background-color: var(--tx-body-bg)" x-data>
    <x-layout.app-sidebar />

    {{-- Mobile backdrop --}}
    <div
        x-show="$store.ui.sidebarMobileOpen"
        x-transition.opacity
        class="position-fixed top-0 start-0 end-0 bottom-0 d-lg-none"
        style="z-index:40; background-color:rgba(16,24,40,.5); display: none;"
        @click="$store.ui.toggleSidebarMobile(false)"
    ></div>

    <div class="position-relative d-flex flex-fill flex-column overflow-x-hidden overflow-y-auto">
        <x-layout.app-header :pageTitle="$pageTitle" />

        <main class="flex-fill">
            <div class="mx-auto w-100 p-4 p-md-5" style="max-width:1536px;">
                {{ $slot }}
            </div>
        </main>

        <x-layout.footer-bar />
    </div>

    {{-- Toast notifications --}}
    <div class="position-fixed d-flex flex-column gap-3" style="bottom:1.5rem; right:1.5rem; z-index:60; width:20rem; max-width:90vw;">
        <template x-for="notif in $store.ui.notifications" :key="notif.id">
            <div
                class="surface-card d-flex align-items-start gap-3 rounded-3 border px-4 py-3 shadow-theme-lg border-start border-4"
                :style="
                    notif.type === 'success' ? 'border-left-color:var(--color-success-500) !important' :
                    notif.type === 'error'   ? 'border-left-color:var(--color-error-500) !important' :
                    notif.type === 'warning' ? 'border-left-color:var(--color-warning-500) !important' :
                                               'border-left-color:var(--color-brand-500) !important'
                "
            >
                <span class="flex-fill small text-body" x-text="notif.message"></span>
                <button class="btn btn-link p-0 text-muted-tx text-decoration-none" @click="$store.ui.dismissNotification(notif.id)">
                    <x-icon name="x" :size="16" />
                </button>
            </div>
        </template>
    </div>

    <x-ui.cookie-banner />
</div>
