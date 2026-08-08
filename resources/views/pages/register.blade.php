@extends('layouts.blank', ['pageTitle' => 'Criar conta'])

@section('content')
    <div class="position-relative d-flex align-items-center justify-content-center px-4 py-5" style="min-height:100vh; background:linear-gradient(135deg,#ecf3ff,#fff 50%,#dde9ff);">
        <div class="position-absolute top-0 start-0 end-0 bottom-0 overflow-hidden" style="z-index:-1;">
            <div class="position-absolute rounded-circle" style="top:-8rem; right:-8rem; height:24rem; width:24rem; background:rgba(194,214,255,.4); filter:blur(64px);"></div>
            <div class="position-absolute rounded-circle" style="bottom:-8rem; left:-8rem; height:24rem; width:24rem; background:rgba(254,240,199,.6); filter:blur(64px);"></div>
        </div>

        <div class="w-100" style="max-width:28rem;">
            <div class="mb-4 d-flex flex-column align-items-center">
                <span class="d-flex align-items-center justify-content-center rounded-4 bg-brand text-white shadow-theme-md" style="height:3.5rem; width:3.5rem;">
                    <span class="fs-3 fw-bold">A</span>
                </span>
                <h1 class="mt-4 fw-bold text-heading" style="font-size:30px;">Criar conta</h1>
                <p class="mt-2 small text-muted-tx">Preencha os dados para começar</p>
            </div>

            <div class="surface-card rounded-4 border p-4 p-md-5 shadow-theme-lg">
                <form id="register-form" method="POST" action="{{ route('register.submit') }}" class="d-flex flex-column gap-4">
                    @csrf
                    <div>
                        <label class="mb-2 d-block small fw-medium text-heading" for="name">Nome</label>
                        <div class="position-relative">
                            <span id="ic-user" class="position-absolute top-50 translate-middle-y text-muted-tx" style="left:.75rem; pointer-events:none;"></span>
                            <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" placeholder="Seu nome completo" class="form-control border-themed text-body ps-5 focus-ring" style="height:2.75rem; background:var(--tx-border-subtle);" />
                        </div>
                        @error('name')<p class="mt-1 text-danger" style="font-size:12px;">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="mb-2 d-block small fw-medium text-heading" for="email">E-mail</label>
                        <div class="position-relative">
                            <span id="ic-mail" class="position-absolute top-50 translate-middle-y text-muted-tx" style="left:.75rem; pointer-events:none;"></span>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" placeholder="seu@email.com" class="form-control border-themed text-body ps-5 focus-ring" style="height:2.75rem; background:var(--tx-border-subtle);" />
                        </div>
                        @error('email')<p class="mt-1 text-danger" style="font-size:12px;">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="mb-2 d-block small fw-medium text-heading" for="password">Senha</label>
                        <div class="position-relative">
                            <span id="ic-lock" class="position-absolute top-50 translate-middle-y text-muted-tx" style="left:.75rem; pointer-events:none;"></span>
                            <input id="password" name="password" type="password" autocomplete="new-password" placeholder="••••••••" class="form-control border-themed text-body ps-5 pe-5 focus-ring" style="height:2.75rem; background:var(--tx-border-subtle);" />
                            <button type="button" id="toggle-pwd" class="btn btn-link position-absolute top-50 translate-middle-y text-muted-tx p-0" style="right:.75rem;"></button>
                        </div>
                        <p class="mt-1 text-muted-tx" style="font-size:12px;">Mínimo de 8 caracteres</p>
                        @error('password')<p class="mt-1 text-danger" style="font-size:12px;">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="mb-2 d-block small fw-medium text-heading" for="confirmPassword">Confirmar senha</label>
                        <div class="position-relative">
                            <span id="ic-lock2" class="position-absolute top-50 translate-middle-y text-muted-tx" style="left:.75rem; pointer-events:none;"></span>
                            <input id="confirmPassword" name="password_confirmation" type="password" autocomplete="new-password" placeholder="••••••••" class="form-control border-themed text-body ps-5 focus-ring" style="height:2.75rem; background:var(--tx-border-subtle);" />
                        </div>
                    </div>

                    <div class="d-flex flex-column gap-1">
                        <label class="d-flex align-items-start gap-2 small text-body m-0">
                            <input id="acceptTerms" name="acceptTerms" value="1" type="checkbox" class="form-check-input mt-1 m-0" />
                            Li e aceito os termos de uso e a política de privacidade
                        </label>
                        @error('acceptTerms')<p class="text-danger m-0" style="font-size:12px;">{{ $message }}</p>@enderror
                    </div>

                    <button id="submit-btn" type="submit" class="btn btn-brand d-flex w-100 align-items-center justify-content-center fw-medium focus-ring" style="height:2.75rem;">Criar conta</button>
                </form>
            </div>

            <p class="mt-4 text-center small text-muted-tx">
                Já tem uma conta?
                <a href="{{ route('login') }}" class="fw-medium text-brand text-decoration-none">Entrar</a>
            </p>
        </div>
    </div>
@endsection

@push('scripts')
@verbatim
    <script>
        document.getElementById('ic-user').innerHTML = icon('user', { size: 18 });
        document.getElementById('ic-mail').innerHTML = icon('mail', { size: 18 });
        document.getElementById('ic-lock').innerHTML = icon('lock', { size: 18 });
        document.getElementById('ic-lock2').innerHTML = icon('lock', { size: 18 });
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
