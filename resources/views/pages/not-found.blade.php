@extends('layouts.blank', ['pageTitle' => '404'])

@section('content')
    <div class="position-relative d-flex align-items-center justify-content-center px-4" style="min-height:100vh; background:linear-gradient(135deg,#ecf3ff,#fff 50%,#dde9ff);">
        <div class="position-absolute top-0 start-0 end-0 bottom-0 overflow-hidden" style="z-index:-1;">
            <div class="position-absolute rounded-circle" style="top:-8rem; right:-8rem; height:24rem; width:24rem; background:rgba(194,214,255,.4); filter:blur(64px);"></div>
            <div class="position-absolute rounded-circle" style="bottom:-8rem; left:-8rem; height:24rem; width:24rem; background:rgba(254,240,199,.6); filter:blur(64px);"></div>
        </div>

        <div class="w-100 text-center" style="max-width:32rem;">
            <span class="d-block fw-bold text-brand" style="font-size:8rem; line-height:1;">404</span>

            <h1 class="mt-4 fw-bold text-heading" style="font-size:36px;">Página não encontrada</h1>

            <p class="mx-auto mt-3 small text-muted-tx" style="max-width:28rem;">
                A página que você está procurando não existe, foi removida ou mudou de endereço.
                Verifique o link ou volte para um lugar seguro.
            </p>

            <div class="mt-4 d-flex flex-column align-items-center justify-content-center gap-3 flex-sm-row">
                <a href="{{ route('dashboard') }}" class="btn btn-brand d-inline-flex w-100 w-sm-auto align-items-center justify-content-center gap-2 px-4 fw-medium focus-ring" style="height:2.75rem;">
                    <span id="ic-dashboard"></span>
                    Ir para o dashboard
                </a>
                <a href="{{ route('landing') }}" class="btn btn-light border border-themed d-inline-flex w-100 w-sm-auto align-items-center justify-content-center gap-2 px-4 fw-medium text-body shadow-theme-sm focus-ring" style="height:2.75rem;">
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
        document.getElementById('ic-dashboard').innerHTML = icon('dashboard', { size: 18 });
        document.getElementById('ic-back').innerHTML = icon('arrow-up', { size: 18 }).replace('<svg', '<svg style="transform:rotate(-90deg)"');
    </script>
@endverbatim
@endpush
