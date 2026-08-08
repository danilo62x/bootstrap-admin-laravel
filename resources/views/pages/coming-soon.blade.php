@extends('layouts.blank', ['pageTitle' => 'Em breve'])

@section('content')
    <div class="position-relative d-flex align-items-center justify-content-center px-4" style="min-height:100vh; background:linear-gradient(135deg,#ecf3ff,#fff 50%,#dde9ff);">
        <div class="position-absolute top-0 start-0 end-0 bottom-0 overflow-hidden" style="z-index:-1;">
            <div class="position-absolute rounded-circle" style="top:-8rem; right:-8rem; height:24rem; width:24rem; background:rgba(194,214,255,.4); filter:blur(64px);"></div>
            <div class="position-absolute rounded-circle" style="bottom:-8rem; left:-8rem; height:24rem; width:24rem; background:rgba(254,240,199,.6); filter:blur(64px);"></div>
        </div>

        <div class="w-100 text-center" style="max-width:36rem;">
            <span id="ic-rocket" class="mx-auto d-flex align-items-center justify-content-center rounded-4 bg-brand text-white shadow-theme-md" style="height:5rem; width:5rem;"></span>

            <h1 class="mt-4 fw-bold text-heading" style="font-size:36px;">Em breve</h1>

            <p class="mx-auto mt-3 small text-muted-tx" style="max-width:28rem;">
                Estamos preparando algo incrível para você. Inscreva-se abaixo e seja o primeiro a saber
                quando lançarmos.
            </p>

            <div class="mt-4 row g-3">
                <div class="col-3">
                    <div class="surface-card d-flex flex-column align-items-center rounded-4 border px-2 py-3 shadow-theme-sm">
                        <span id="cd-days" class="fw-bold text-heading" style="font-size:30px; font-variant-numeric:tabular-nums;">00</span>
                        <span class="mt-1 fw-medium text-uppercase text-muted-tx" style="font-size:12px; letter-spacing:.03em;">Dias</span>
                    </div>
                </div>
                <div class="col-3">
                    <div class="surface-card d-flex flex-column align-items-center rounded-4 border px-2 py-3 shadow-theme-sm">
                        <span id="cd-hours" class="fw-bold text-heading" style="font-size:30px; font-variant-numeric:tabular-nums;">00</span>
                        <span class="mt-1 fw-medium text-uppercase text-muted-tx" style="font-size:12px; letter-spacing:.03em;">Horas</span>
                    </div>
                </div>
                <div class="col-3">
                    <div class="surface-card d-flex flex-column align-items-center rounded-4 border px-2 py-3 shadow-theme-sm">
                        <span id="cd-minutes" class="fw-bold text-heading" style="font-size:30px; font-variant-numeric:tabular-nums;">00</span>
                        <span class="mt-1 fw-medium text-uppercase text-muted-tx" style="font-size:12px; letter-spacing:.03em;">Minutos</span>
                    </div>
                </div>
                <div class="col-3">
                    <div class="surface-card d-flex flex-column align-items-center rounded-4 border px-2 py-3 shadow-theme-sm">
                        <span id="cd-seconds" class="fw-bold text-heading" style="font-size:30px; font-variant-numeric:tabular-nums;">00</span>
                        <span class="mt-1 fw-medium text-uppercase text-muted-tx" style="font-size:12px; letter-spacing:.03em;">Segundos</span>
                    </div>
                </div>
            </div>

            <form id="subscribe-form" class="mx-auto mt-4 d-flex w-100 flex-column gap-3 flex-sm-row" style="max-width:28rem;">
                <div class="position-relative flex-fill">
                    <span id="ic-mail" class="position-absolute top-50 translate-middle-y text-muted-tx" style="left:.75rem; pointer-events:none;"></span>
                    <input id="subscribe-email" type="email" required placeholder="seu@email.com" class="form-control border-themed surface-card text-body ps-5 focus-ring" style="height:2.75rem;" />
                </div>
                <button type="submit" class="btn btn-brand d-inline-flex align-items-center justify-content-center gap-2 px-4 fw-medium focus-ring" style="height:2.75rem;">
                    <span id="ic-bell"></span>
                    Avise-me
                </button>
            </form>

            <p id="subscribe-success" class="d-none mx-auto mt-3 rounded-2 px-4 py-2 text-center small fw-medium" style="max-width:28rem; background:rgba(18,183,106,.1); color:var(--color-success-500);">
                Você será avisado!
            </p>
        </div>
    </div>
@endsection

@push('scripts')
@verbatim
    <script>
        document.getElementById('ic-rocket').innerHTML = icon('rocket', { size: 40 });
        document.getElementById('ic-mail').innerHTML = icon('mail', { size: 18 });
        document.getElementById('ic-bell').innerHTML = icon('bell', { size: 18 });

        // Alvo fixo: ~30 dias a partir do carregamento da página.
        var target = Date.now() + 30 * 24 * 60 * 60 * 1000;

        function pad(n) { return String(n).padStart(2, '0'); }

        function tick() {
            var diff = Math.max(0, target - Date.now());
            var totalSeconds = Math.floor(diff / 1000);
            document.getElementById('cd-days').textContent = pad(Math.floor(totalSeconds / 86400));
            document.getElementById('cd-hours').textContent = pad(Math.floor((totalSeconds % 86400) / 3600));
            document.getElementById('cd-minutes').textContent = pad(Math.floor((totalSeconds % 3600) / 60));
            document.getElementById('cd-seconds').textContent = pad(totalSeconds % 60);
        }

        tick();
        setInterval(tick, 1000);

        document.getElementById('subscribe-form').addEventListener('submit', function (e) {
            e.preventDefault();
            var success = document.getElementById('subscribe-success');
            success.classList.remove('d-none');
            document.getElementById('subscribe-email').value = '';
        });
    </script>
@endverbatim
@endpush
