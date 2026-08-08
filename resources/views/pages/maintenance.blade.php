@extends('layouts.blank', ['pageTitle' => 'Em manutenção'])

@section('content')
    <div class="position-relative d-flex align-items-center justify-content-center px-4" style="min-height:100vh; background:linear-gradient(135deg,#ecf3ff,#fff 50%,#dde9ff);">
        <div class="position-absolute top-0 start-0 end-0 bottom-0 overflow-hidden" style="z-index:-1;">
            <div class="position-absolute rounded-circle" style="top:-8rem; right:-8rem; height:24rem; width:24rem; background:rgba(194,214,255,.4); filter:blur(64px);"></div>
            <div class="position-absolute rounded-circle" style="bottom:-8rem; left:-8rem; height:24rem; width:24rem; background:rgba(254,240,199,.6); filter:blur(64px);"></div>
        </div>

        <div class="w-100 text-center" style="max-width:32rem;">
            <span id="ic-settings" class="mx-auto d-flex align-items-center justify-content-center rounded-4 bg-brand text-white shadow-theme-md" style="height:5rem; width:5rem;"></span>

            <h1 class="mt-4 fw-bold text-heading" style="font-size:36px;">Estamos em manutenção</h1>

            <p class="mx-auto mt-3 small text-muted-tx" style="max-width:28rem;">
                Nosso sistema está passando por uma atualização programada para melhorar sua experiência.
                Voltaremos em instantes. Agradecemos a sua paciência.
            </p>

            <div class="mt-4 d-inline-flex align-items-center gap-2 rounded-pill border border-themed surface-card px-4 py-2 small fw-medium text-body shadow-theme-sm">
                <span class="rounded-circle" style="height:.5rem; width:.5rem; background:var(--color-warning-500);"></span>
                Tempo estimado: aproximadamente 2 horas
            </div>

            <div class="mt-4">
                <a href="{{ route('dashboard') }}" class="btn btn-brand d-inline-flex align-items-center gap-2 px-4 fw-medium focus-ring" style="height:2.75rem;">
                    <span id="ic-back"></span>
                    Voltar ao início
                </a>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
@verbatim
    <script>
        document.getElementById('ic-settings').innerHTML = icon('settings', { size: 40 });
        document.getElementById('ic-back').innerHTML = icon('arrow-up', { size: 18 }).replace('<svg', '<svg style="transform:rotate(-90deg)"');
    </script>
@endverbatim
@endpush
