@extends('layouts.blank', ['pageTitle' => 'Redefinir senha'])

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
                <h1 class="mt-4 fw-bold text-heading" style="font-size:30px;">Redefinir senha</h1>
                <p class="mt-2 text-center small text-muted-tx">Defina uma nova senha para sua conta.</p>
            </div>

            <div class="surface-card rounded-4 border p-4 p-md-5 shadow-theme-lg">
                <div id="invalid-token" class="mb-4 d-none rounded-2 px-4 py-2 text-center small" style="background:rgba(247,144,9,.1); color:var(--color-warning-500);">
                    Link inválido ou expirado. Solicite um novo link de redefinição.
                </div>

                <form id="reset-form" method="POST" action="{{ route('password.update') }}" class="d-flex flex-column gap-4">
                    @csrf
                    <input type="hidden" name="token" value="{{ request('token') }}" />
                    <div>
                        <label class="mb-2 d-block small fw-medium text-heading" for="password">Nova senha</label>
                        <div class="position-relative">
                            <span id="ic-lock-pwd" class="position-absolute top-50 translate-middle-y text-muted-tx" style="left:.75rem; pointer-events:none;"></span>
                            <input id="password" name="password" type="password" autocomplete="new-password" placeholder="••••••••" class="form-control border-themed text-body ps-5 pe-5 focus-ring" style="height:2.75rem; background:var(--tx-border-subtle);" />
                            <button type="button" id="toggle-pwd" class="btn btn-link position-absolute top-50 translate-middle-y text-muted-tx p-0" style="right:.75rem;"></button>
                        </div>
                        <p class="mt-1 text-muted-tx" style="font-size:12px;">Use 8+ caracteres, com letras, números e símbolos</p>
                        @error('password')<p class="mt-1 text-danger" style="font-size:12px;">{{ $message }}</p>@enderror
                    </div>

                    <div id="strength" class="d-none d-flex flex-column gap-1">
                        <div class="d-flex gap-1">
                            <span data-bar="0" class="flex-fill rounded-pill" style="height:6px; background:var(--tx-border);"></span>
                            <span data-bar="1" class="flex-fill rounded-pill" style="height:6px; background:var(--tx-border);"></span>
                            <span data-bar="2" class="flex-fill rounded-pill" style="height:6px; background:var(--tx-border);"></span>
                            <span data-bar="3" class="flex-fill rounded-pill" style="height:6px; background:var(--tx-border);"></span>
                        </div>
                        <p id="strength-label" class="fw-medium m-0" style="font-size:12px;"></p>
                    </div>

                    <div>
                        <label class="mb-2 d-block small fw-medium text-heading" for="confirmPassword">Confirmar senha</label>
                        <div class="position-relative">
                            <span id="ic-lock2" class="position-absolute top-50 translate-middle-y text-muted-tx" style="left:.75rem; pointer-events:none;"></span>
                            <input id="confirmPassword" name="password_confirmation" type="password" autocomplete="new-password" placeholder="••••••••" class="form-control border-themed text-body ps-5 focus-ring" style="height:2.75rem; background:var(--tx-border-subtle);" />
                        </div>
                    </div>

                    <button id="submit-btn" type="submit" class="btn btn-brand d-flex w-100 align-items-center justify-content-center fw-medium focus-ring" style="height:2.75rem;">Redefinir senha</button>
                </form>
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
        document.getElementById('ic-lock-pwd').innerHTML = icon('lock', { size: 18 });
        document.getElementById('ic-lock2').innerHTML = icon('lock', { size: 18 });
        document.getElementById('toggle-pwd').innerHTML = icon('eye', { size: 18 });

        let showPwd = false;
        document.getElementById('toggle-pwd').addEventListener('click', () => {
            showPwd = !showPwd;
            document.getElementById('password').type = showPwd ? 'text' : 'password';
            document.getElementById('toggle-pwd').innerHTML = icon(showPwd ? 'eye-off' : 'eye', { size: 18 });
        });

        const STRENGTH = [
            { label: 'Muito fraca', bar: 'var(--color-error-500)', text: 'var(--color-error-500)' },
            { label: 'Fraca', bar: 'var(--color-error-500)', text: 'var(--color-error-500)' },
            { label: 'Razoável', bar: 'var(--color-warning-500)', text: 'var(--color-warning-500)' },
            { label: 'Boa', bar: 'var(--color-success-500)', text: 'var(--color-success-500)' },
            { label: 'Forte', bar: 'var(--color-success-500)', text: 'var(--color-success-500)' },
        ];

        function passwordScore(pw) {
            let score = 0;
            if (pw.length >= 8) score++;
            if (/[A-Z]/.test(pw) && /[a-z]/.test(pw)) score++;
            if (/\d/.test(pw)) score++;
            if (/[^A-Za-z0-9]/.test(pw)) score++;
            return score;
        }

        const strengthWrap = document.getElementById('strength');
        const strengthLabel = document.getElementById('strength-label');
        const bars = Array.from(document.querySelectorAll('[data-bar]'));

        document.getElementById('password').addEventListener('input', (e) => {
            const pw = e.target.value;
            if (!pw) { strengthWrap.classList.add('d-none'); return; }
            strengthWrap.classList.remove('d-none');
            const score = passwordScore(pw);
            const info = STRENGTH[score];
            bars.forEach((bar, i) => {
                bar.style.background = i < score ? info.bar : 'var(--tx-border)';
            });
            strengthLabel.style.color = info.text;
            strengthLabel.textContent = 'Força da senha: ' + info.label;
        });
    </script>
@endverbatim
@endpush
