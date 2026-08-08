@extends('layouts.blank', ['pageTitle' => 'Login'])

@section('content')
    <div class="position-relative d-flex align-items-center justify-content-center px-4" style="min-height:100vh; background:linear-gradient(135deg,#ecf3ff,#fff 50%,#dde9ff);">
        <div class="position-absolute top-0 start-0 end-0 bottom-0 overflow-hidden" style="z-index:-1;">
            <div class="position-absolute rounded-circle" style="top:-8rem; right:-8rem; height:24rem; width:24rem; background:rgba(194,214,255,.4); filter:blur(64px);"></div>
            <div class="position-absolute rounded-circle" style="bottom:-8rem; left:-8rem; height:24rem; width:24rem; background:rgba(254,240,199,.6); filter:blur(64px);"></div>
        </div>

        <div class="w-100" style="max-width:28rem;">
            <div class="mb-4 d-flex flex-column align-items-center">
                <span class="d-flex align-items-center justify-content-center rounded-4 bg-brand text-white shadow-theme-md" style="height:3.5rem; width:3.5rem;">
                    <span class="fs-3 fw-bold">A</span>
                </span>
                <h1 class="mt-4 fw-bold text-heading" style="font-size:30px;">Bem-vindo de volta</h1>
                <p class="mt-2 small text-muted-tx">Faça login para acessar o painel</p>
            </div>

            <div class="surface-card rounded-4 border p-4 p-md-5 shadow-theme-md">
                @if (session('status'))
                    <p class="mb-4 rounded-2 px-4 py-2 text-center small" style="background:rgba(18,183,106,.1); color:var(--color-success-500);">{{ session('status') }}</p>
                @endif

                <form id="login-form" method="POST" action="{{ route('login.submit') }}" class="d-flex flex-column gap-4">
                    @csrf
                    <input type="hidden" name="redirect" value="{{ request('redirect') }}" />

                    <div>
                        <label class="mb-2 d-block small fw-medium text-heading" for="email">Email</label>
                        <div class="position-relative">
                            <span id="ic-mail" class="position-absolute top-50 translate-middle-y text-muted-tx" style="left:.75rem; pointer-events:none;"></span>
                            <input id="email" name="email" type="email" required value="{{ old('email', 'admin@template.com') }}" placeholder="seu@email.com" class="form-control border-themed text-body ps-5 focus-ring" style="height:2.75rem; background:var(--tx-border-subtle);" />
                        </div>
                        @error('email')<p class="mt-1 text-danger" style="font-size:12px;">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="mb-2 d-block small fw-medium text-heading" for="password">Senha</label>
                        <div class="position-relative">
                            <span id="ic-lock" class="position-absolute top-50 translate-middle-y text-muted-tx" style="left:.75rem; pointer-events:none;"></span>
                            <input id="password" name="password" type="password" required value="admin123" placeholder="••••••••" class="form-control border-themed text-body ps-5 pe-5 focus-ring" style="height:2.75rem; background:var(--tx-border-subtle);" />
                            <button type="button" id="toggle-pwd" class="btn btn-link position-absolute top-50 translate-middle-y text-muted-tx p-0" style="right:.75rem;"></button>
                        </div>
                        @error('password')<p class="mt-1 text-danger" style="font-size:12px;">{{ $message }}</p>@enderror
                    </div>

                    <div class="d-flex align-items-center justify-content-between small">
                        <label class="d-flex align-items-center gap-2 text-body m-0">
                            <input type="checkbox" name="remember" checked class="form-check-input m-0" />
                            Lembrar-me
                        </label>
                        <a href="{{ route('password.request') }}" class="fw-medium text-brand text-decoration-none">Esqueceu a senha?</a>
                    </div>

                    <button id="submit-btn" type="submit" class="btn btn-brand d-flex w-100 align-items-center justify-content-center fw-medium" style="height:2.75rem;">Entrar</button>

                    @error('global')
                        <p class="rounded-2 px-4 py-2 text-center small" style="background:rgba(240,68,56,.1); color:var(--color-error-500);">{{ $message }}</p>
                    @enderror
                </form>

                <div class="mt-4 rounded-2 border border-dashed border-themed p-3 text-muted-tx" style="font-size:12px; background:var(--tx-border-subtle);">
                    <p class="fw-medium text-body m-0">Credenciais demo:</p>
                    <p class="m-0">admin&#64;template.com / admin123</p>
                    <p class="m-0">user&#64;template.com / user123</p>
                </div>
            </div>

            <p class="mt-4 text-center small text-muted-tx">
                Ainda não tem conta?
                <a href="{{ route('register') }}" class="fw-medium text-brand text-decoration-none">Criar conta</a>
            </p>
        </div>
    </div>
@endsection

@push('scripts')
@verbatim
    <script>
        document.getElementById('ic-mail').innerHTML = icon('mail', { size: 18 });
        document.getElementById('ic-lock').innerHTML = icon('lock', { size: 18 });
        document.getElementById('toggle-pwd').innerHTML = icon('eye', { size: 18 });

        let showPwd = false;
        document.getElementById('toggle-pwd').addEventListener('click', () => {
            showPwd = !showPwd;
            document.getElementById('password').type = showPwd ? 'text' : 'password';
            document.getElementById('toggle-pwd').innerHTML = icon(showPwd ? 'eye-off' : 'eye', { size: 18 });
        });
    </script>
@endverbatim
@endpush
