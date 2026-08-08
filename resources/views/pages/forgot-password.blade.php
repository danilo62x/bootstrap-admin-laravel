@extends('layouts.blank', ['pageTitle' => 'Recuperar senha'])

@section('content')
    <div class="position-relative d-flex align-items-center justify-content-center px-4 py-5" style="min-height:100vh; background:linear-gradient(135deg,#ecf3ff,#fff 50%,#dde9ff);">
        <div class="position-absolute top-0 start-0 end-0 bottom-0 overflow-hidden" style="z-index:-1;">
            <div class="position-absolute rounded-circle" style="top:-8rem; right:-8rem; height:24rem; width:24rem; background:rgba(194,214,255,.4); filter:blur(64px);"></div>
            <div class="position-absolute rounded-circle" style="bottom:-8rem; left:-8rem; height:24rem; width:24rem; background:rgba(254,240,199,.6); filter:blur(64px);"></div>
        </div>

        <div class="w-100" style="max-width:28rem;">
            <div class="mb-4 d-flex flex-column align-items-center">
                <span class="d-flex align-items-center justify-content-center rounded-4 bg-brand text-white shadow-theme-md" style="height:3.5rem; width:3.5rem;">
                    <span id="ic-lock"></span>
                </span>
                <h1 class="mt-4 fw-bold text-heading" style="font-size:30px;">Esqueci a senha</h1>
                <p class="mt-2 text-center small text-muted-tx">Informe seu e-mail e enviaremos um link para redefinir sua senha.</p>
            </div>

            <div class="surface-card rounded-4 border p-4 p-md-5 shadow-theme-lg">
                <form id="forgot-form" method="POST" action="{{ route('password.email') }}" class="d-flex flex-column gap-4 @if (session('sentTo')) d-none @endif">
                    @csrf
                    <div>
                        <label class="mb-2 d-block small fw-medium text-heading" for="email">E-mail</label>
                        <div class="position-relative">
                            <span id="ic-mail" class="position-absolute top-50 translate-middle-y text-muted-tx" style="left:.75rem; pointer-events:none;"></span>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" placeholder="seu@email.com" class="form-control border-themed text-body ps-5 focus-ring" style="height:2.75rem; background:var(--tx-border-subtle);" />
                        </div>
                        @error('email')<p class="mt-1 text-danger" style="font-size:12px;">{{ $message }}</p>@enderror
                    </div>

                    <button id="submit-btn" type="submit" class="btn btn-brand d-flex w-100 align-items-center justify-content-center fw-medium focus-ring" style="height:2.75rem;">Enviar link de redefinição</button>
                </form>

                <div id="success-state" class="@if (session('sentTo')) d-flex @else d-none @endif flex-column align-items-center text-center">
                    <span class="d-flex align-items-center justify-content-center rounded-circle" style="height:3.5rem; width:3.5rem; background:rgba(18,183,106,.1); color:var(--color-success-500);">
                        <span id="ic-check"></span>
                    </span>
                    <h2 class="mt-3 fs-6 fw-semibold text-heading">Link enviado para seu e-mail</h2>
                    <p class="mt-2 small text-muted-tx">
                        Enviamos um link de redefinição para
                        <span class="fw-medium text-body">{{ session('sentTo') }}</span>. Verifique sua caixa de entrada e o spam.
                    </p>
                    <div class="mt-3 w-100 rounded-2 border border-dashed border-themed p-3 text-muted-tx" style="font-size:12px; background:var(--tx-border-subtle);">
                        Não recebeu?
                        <a href="{{ route('password.request') }}" class="fw-medium text-brand text-decoration-none">Tentar outro e-mail</a>
                    </div>
                </div>
            </div>

            <p class="mt-4 text-center small text-muted-tx">
                <a href="{{ route('login') }}" class="fw-medium text-brand text-decoration-none">Voltar — Entrar</a>
            </p>
        </div>
    </div>
@endsection

@push('scripts')
@verbatim
    <script>
        document.getElementById('ic-lock').innerHTML = icon('lock', { size: 26 });
        document.getElementById('ic-mail').innerHTML = icon('mail', { size: 18 });
        document.getElementById('ic-check').innerHTML = icon('check', { size: 28 });
    </script>
@endverbatim
@endpush
