<div
    x-show="$store.ui.showCookieBanner"
    x-transition.opacity
    class="position-fixed bottom-0 start-0 end-0 mx-auto mb-4 d-flex align-items-start gap-4 rounded-3 border border-themed p-4 shadow-theme-lg"
    style="z-index:55; width:min(680px,calc(100% - 2rem)); background-color:var(--tx-card-bg); display: none;"
>
    <span class="flex-shrink-0 text-brand"><x-icon name="cookie" :size="28" /></span>
    <div class="flex-fill">
        <div class="small fw-semibold text-heading">Aviso de Cookies</div>
        <p class="mt-1 small text-muted-tx">
            Este site utiliza cookies para melhorar sua experiência, personalizar conteúdo e analisar o tráfego.
            Ao continuar navegando, você concorda com a nossa
            <a href="#" class="text-brand text-decoration-none" @click.prevent="$store.ui.notify('Abrindo política de privacidade...', 'info')">Política de Privacidade</a>.
        </p>
        <div class="mt-3 d-flex align-items-center gap-2">
            <button class="btn btn-light border border-themed px-3 py-1 fw-medium text-body" style="font-size:12px;" @click="$store.ui.declineCookies()">Recusar</button>
            <button class="btn btn-brand d-flex align-items-center gap-1 px-3 py-1 fw-medium" style="font-size:12px;" @click="$store.ui.acceptCookies()">
                <x-icon name="check" :size="14" /> Aceitar
            </button>
        </div>
    </div>
    <button class="btn btn-link p-0 text-muted-tx text-decoration-none" aria-label="Fechar" @click="$store.ui.closeCookieBanner()">
        <x-icon name="x" :size="18" />
    </button>
</div>
