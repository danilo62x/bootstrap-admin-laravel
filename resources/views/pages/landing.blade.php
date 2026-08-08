@extends('layouts.blank', ['pageTitle' => 'Início'])

@section('content')
    <div style="min-height:100vh; background:var(--tx-card-bg);">
        <!-- ===== Sticky top nav ===== -->
        <header id="landing-nav" class="sticky-top w-100 border-bottom" style="z-index:50; border-color:transparent !important; transition:background-color .2s, box-shadow .2s;">
            <div class="mx-auto d-flex align-items-center justify-content-between px-4 px-lg-5" style="height:4rem; max-width:80rem;">
                <a href="#hero" data-scroll="hero" class="d-flex align-items-center gap-2 rounded-2 text-decoration-none focus-ring">
                    <span class="d-flex align-items-center justify-content-center rounded-3 bg-brand fs-5 fw-bold text-white shadow-theme-md" style="height:2.25rem; width:2.25rem;">A</span>
                    <span class="fs-5 fw-bold text-heading">Bootstrap Admin</span>
                </a>

                <nav class="d-none d-md-flex align-items-center gap-1">
                    <a href="#features" data-scroll="features" class="rounded-2 px-3 py-2 small fw-medium text-body text-decoration-none">Recursos</a>
                    <a href="#pricing" data-scroll="pricing" class="rounded-2 px-3 py-2 small fw-medium text-body text-decoration-none">Preços</a>
                    <a href="#faq" data-scroll="faq" class="rounded-2 px-3 py-2 small fw-medium text-body text-decoration-none">FAQ</a>
                    <a href="#contact" data-scroll="contact" class="rounded-2 px-3 py-2 small fw-medium text-body text-decoration-none">Contato</a>
                </nav>

                <div class="d-flex align-items-center gap-2">
                    <button type="button" id="theme-toggle" aria-label="Alternar tema"
                        class="btn d-flex align-items-center justify-content-center rounded-circle border border-themed text-body p-0" style="height:2.5rem; width:2.5rem;"></button>

                    <a href="{{ route('login') }}" class="btn d-none d-sm-inline-flex align-items-center px-4 small fw-medium text-body" style="height:2.5rem;">Entrar</a>
                    <a href="{{ route('register') }}" class="btn btn-brand d-none d-sm-inline-flex align-items-center px-4 small fw-medium focus-ring" style="height:2.5rem;">Começar agora</a>

                    <button type="button" id="menu-toggle" aria-label="Abrir menu" aria-expanded="false"
                        class="btn d-flex d-md-none align-items-center justify-content-center rounded-circle border border-themed text-body p-0" style="height:2.5rem; width:2.5rem;"></button>
                </div>
            </div>

            <!-- mobile menu -->
            <div id="mobile-menu" class="surface-card d-none border-top border-themed d-md-none">
                <nav class="mx-auto d-flex flex-column gap-1 px-4 py-4" style="max-width:80rem;">
                    <a href="#features" data-scroll="features" class="rounded-2 px-3 py-2 text-start small fw-medium text-body text-decoration-none">Recursos</a>
                    <a href="#pricing" data-scroll="pricing" class="rounded-2 px-3 py-2 text-start small fw-medium text-body text-decoration-none">Preços</a>
                    <a href="#faq" data-scroll="faq" class="rounded-2 px-3 py-2 text-start small fw-medium text-body text-decoration-none">FAQ</a>
                    <a href="#contact" data-scroll="contact" class="rounded-2 px-3 py-2 text-start small fw-medium text-body text-decoration-none">Contato</a>
                    <div class="mt-2 d-flex flex-column gap-2 border-top border-themed pt-3">
                        <a href="{{ route('login') }}" class="btn btn-light border border-themed d-flex align-items-center justify-content-center small fw-medium text-body" style="height:2.75rem;">Entrar</a>
                        <a href="{{ route('register') }}" class="btn btn-brand d-flex align-items-center justify-content-center small fw-medium" style="height:2.75rem;">Começar agora</a>
                    </div>
                </nav>
            </div>
        </header>

        <main>
            <!-- ===== Hero ===== -->
            <section id="hero" class="position-relative overflow-hidden" style="scroll-margin-top:5rem; background:linear-gradient(135deg,#ecf3ff,#fff 50%,#dde9ff);">
                <div class="position-absolute top-0 start-0 end-0 bottom-0 overflow-hidden" style="z-index:-1;">
                    <div class="position-absolute rounded-circle" style="top:-10rem; right:-8rem; height:24rem; width:24rem; background:rgba(156,185,255,.4); filter:blur(64px);"></div>
                    <div class="position-absolute rounded-circle" style="top:10rem; left:-10rem; height:24rem; width:24rem; background:rgba(254,240,199,.6); filter:blur(64px);"></div>
                </div>

                <div class="mx-auto row align-items-center g-5 px-4 px-lg-5" style="max-width:80rem; padding-top:5rem; padding-bottom:5rem;">
                    <div class="col-12 col-lg-6 text-center text-lg-start">
                        <span class="d-inline-flex align-items-center gap-2 rounded-pill px-3 py-1 fw-medium text-brand" style="font-size:12px; border:1px solid #c2d6ff; background:rgba(70,95,255,.08);">
                            <span id="hero-badge-icon"></span>
                            Laravel 11 + Bootstrap 5.3
                        </span>

                        <h1 class="mt-4 fw-bold text-heading" style="font-size:48px; line-height:1.1;">
                            O template admin que acelera seu próximo produto
                        </h1>
                        <p class="mx-auto mt-4 fs-6 text-muted-tx mx-lg-0" style="max-width:36rem;">
                            Componentes prontos, dark mode, internacionalização e performance de primeira.
                            Lance sua aplicação em dias, não meses.
                        </p>

                        <div class="mt-4 d-flex flex-column align-items-center gap-3 flex-sm-row justify-content-lg-start">
                            <a href="{{ route('register') }}" class="btn btn-brand d-inline-flex w-100 w-sm-auto align-items-center justify-content-center gap-2 px-4 fw-semibold shadow-theme-md focus-ring" style="height:3rem;">
                                <span id="hero-cta-icon"></span>
                                Começar grátis
                            </a>
                            <a href="{{ route('dashboard') }}" class="btn btn-light surface-card border d-inline-flex w-100 w-sm-auto align-items-center justify-content-center gap-2 px-4 fw-semibold text-body shadow-theme-sm" style="height:3rem;">
                                Ver demo
                                <span id="hero-demo-icon"></span>
                            </a>
                        </div>

                        <div class="mt-4 d-flex flex-column align-items-center gap-3 small text-muted-tx flex-sm-row justify-content-lg-start">
                            <div id="hero-avatars" class="d-flex"></div>
                            <span><strong class="text-heading">+2.000 equipes</strong> já constroem com a gente</span>
                        </div>
                    </div>

                    <!-- product mockup -->
                    <div class="col-12 col-lg-6 position-relative">
                        <div class="surface-card rounded-4 border p-4 shadow-theme-lg">
                            <div class="d-flex align-items-center gap-2 border-bottom border-themed pb-3">
                                <span class="rounded-circle" style="height:.75rem; width:.75rem; background:var(--color-error-500);"></span>
                                <span class="rounded-circle" style="height:.75rem; width:.75rem; background:var(--color-warning-500);"></span>
                                <span class="rounded-circle" style="height:.75rem; width:.75rem; background:var(--color-success-500);"></span>
                                <span class="ms-2 text-muted-tx" style="font-size:12px;">app.template.com</span>
                            </div>

                            <div class="mt-3 row g-3">
                                <div class="col-4">
                                    <div class="rounded-3 border border-themed p-2" style="background:var(--tx-border-subtle);">
                                        <p class="text-muted-tx m-0" style="font-size:12px;">Receita</p>
                                        <p class="mt-1 fs-5 fw-bold text-heading m-0">R$ 84.2k</p>
                                        <span class="mt-1 d-inline-flex align-items-center gap-1 fw-medium text-brand" style="font-size:11px;"><span class="trend-ico"></span>+12%</span>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="rounded-3 border border-themed p-2" style="background:var(--tx-border-subtle);">
                                        <p class="text-muted-tx m-0" style="font-size:12px;">Usuários</p>
                                        <p class="mt-1 fs-5 fw-bold text-heading m-0">12.480</p>
                                        <span class="mt-1 d-inline-flex align-items-center gap-1 fw-medium m-0" style="font-size:11px; color:var(--color-success-500);"><span class="trend-ico"></span>+12%</span>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="rounded-3 border border-themed p-2" style="background:var(--tx-border-subtle);">
                                        <p class="text-muted-tx m-0" style="font-size:12px;">Conversão</p>
                                        <p class="mt-1 fs-5 fw-bold text-heading m-0">4,8%</p>
                                        <span class="mt-1 d-inline-flex align-items-center gap-1 fw-medium m-0" style="font-size:11px; color:var(--color-warning-500);"><span class="trend-ico"></span>+12%</span>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-3 rounded-3 border border-themed p-3">
                                <div class="d-flex align-items-center justify-content-between">
                                    <p class="small fw-semibold text-heading m-0">Visão geral</p>
                                    <span class="rounded-pill bg-brand-subtle px-2 py-1 fw-medium text-brand" style="font-size:11px;">7 dias</span>
                                </div>
                                <div class="mt-3 d-flex align-items-end gap-2" style="height:8rem;">
                                    <div class="flex-fill rounded-top-2" style="height:42%; background:linear-gradient(to top,var(--color-brand-200),var(--color-brand-500));"></div>
                                    <div class="flex-fill rounded-top-2" style="height:68%; background:linear-gradient(to top,var(--color-brand-200),var(--color-brand-500));"></div>
                                    <div class="flex-fill rounded-top-2" style="height:55%; background:linear-gradient(to top,var(--color-brand-200),var(--color-brand-500));"></div>
                                    <div class="flex-fill rounded-top-2" style="height:80%; background:linear-gradient(to top,var(--color-brand-200),var(--color-brand-500));"></div>
                                    <div class="flex-fill rounded-top-2" style="height:62%; background:linear-gradient(to top,var(--color-brand-200),var(--color-brand-500));"></div>
                                    <div class="flex-fill rounded-top-2" style="height:95%; background:linear-gradient(to top,var(--color-brand-200),var(--color-brand-500));"></div>
                                    <div class="flex-fill rounded-top-2" style="height:74%; background:linear-gradient(to top,var(--color-brand-200),var(--color-brand-500));"></div>
                                </div>
                            </div>
                        </div>

                        <div class="position-absolute d-none d-sm-block rounded-3 border border-themed surface-card p-2 shadow-theme-lg" style="bottom:-1rem; left:-1rem;">
                            <div class="d-flex align-items-center gap-2">
                                <span class="d-flex align-items-center justify-content-center rounded-2" style="height:2.25rem; width:2.25rem; background:rgba(18,183,106,.1); color:var(--color-success-500);">
                                    <span id="hero-check-icon"></span>
                                </span>
                                <div>
                                    <p class="fw-semibold text-heading m-0" style="font-size:12px;">Deploy pronto</p>
                                    <p class="text-muted-tx m-0" style="font-size:11px;">build otimizado</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ===== Features ===== -->
            <section id="features" class="py-5" style="scroll-margin-top:5rem;">
                <div class="mx-auto px-4 px-lg-5" style="max-width:80rem;">
                    <div class="mx-auto text-center" style="max-width:42rem;">
                        <span class="small fw-semibold text-uppercase text-brand" style="letter-spacing:.05em;">Recursos</span>
                        <h2 class="mt-2 fw-bold text-heading" style="font-size:36px;">Tudo que você precisa para construir</h2>
                        <p class="mt-3 fs-6 text-muted-tx">Uma base sólida e moderna para o seu próximo painel administrativo ou SaaS.</p>
                    </div>

                    <div id="features-grid" class="mt-5 row g-4"></div>
                </div>
            </section>

            <!-- ===== Pricing ===== -->
            <section id="pricing" class="py-5" style="scroll-margin-top:5rem; background:var(--tx-border-subtle);">
                <div class="mx-auto px-4 px-lg-5" style="max-width:80rem;">
                    <div class="mx-auto text-center" style="max-width:42rem;">
                        <span class="small fw-semibold text-uppercase text-brand" style="letter-spacing:.05em;">Preços</span>
                        <h2 class="mt-2 fw-bold text-heading" style="font-size:36px;">Planos para cada estágio</h2>
                        <p class="mt-3 fs-6 text-muted-tx">Sem taxas ocultas. Cancele quando quiser.</p>

                        <div class="surface-card mt-4 d-inline-flex align-items-center gap-3 rounded-pill border p-1">
                            <button type="button" id="bill-monthly" class="btn btn-brand rounded-pill px-4 py-1 small fw-medium">Mensal</button>
                            <button type="button" id="bill-annual" class="btn d-flex align-items-center gap-2 rounded-pill px-4 py-1 small fw-medium text-body">
                                Anual
                                <span class="rounded-pill px-2 fw-bold" style="font-size:10px; background:rgba(18,183,106,.15); color:var(--color-success-500);">-20%</span>
                            </button>
                        </div>
                    </div>

                    <div id="pricing-grid" class="mt-5 row g-4"></div>
                </div>
            </section>

            <!-- ===== FAQ ===== -->
            <section id="faq" class="py-5" style="scroll-margin-top:5rem;">
                <div class="mx-auto px-4 px-lg-5" style="max-width:48rem;">
                    <div class="text-center">
                        <span class="small fw-semibold text-uppercase text-brand" style="letter-spacing:.05em;">FAQ</span>
                        <h2 class="mt-2 fw-bold text-heading" style="font-size:36px;">Perguntas frequentes</h2>
                        <p class="mt-3 fs-6 text-muted-tx">Tudo o que você precisa saber antes de começar.</p>
                    </div>

                    <ul id="faq-list" class="mt-5 d-flex flex-column gap-3 list-unstyled"></ul>
                </div>
            </section>

            <!-- ===== Contact ===== -->
            <section id="contact" class="py-5" style="scroll-margin-top:5rem; background:var(--tx-border-subtle);">
                <div class="mx-auto px-4 px-lg-5" style="max-width:80rem;">
                    <div class="mx-auto text-center" style="max-width:42rem;">
                        <span class="small fw-semibold text-uppercase text-brand" style="letter-spacing:.05em;">Contato</span>
                        <h2 class="mt-2 fw-bold text-heading" style="font-size:36px;">Fale com a gente</h2>
                        <p class="mt-3 fs-6 text-muted-tx">Tem dúvidas? Envie uma mensagem e nossa equipe responde rapidinho.</p>
                    </div>

                    <div class="mt-5 row g-5">
                        <div class="col-12 col-lg-6 d-flex flex-column justify-content-center gap-4">
                            <div class="d-flex align-items-start gap-3">
                                <span class="d-flex flex-shrink-0 align-items-center justify-content-center rounded-3 bg-brand-subtle text-brand" style="height:3rem; width:3rem;"><span class="ci" data-icon="mail"></span></span>
                                <div>
                                    <p class="small fw-semibold text-heading m-0">Email</p>
                                    <p class="mt-1 small text-muted-tx m-0">contato&#64;template.com</p>
                                </div>
                            </div>
                            <div class="d-flex align-items-start gap-3">
                                <span class="d-flex flex-shrink-0 align-items-center justify-content-center rounded-3 bg-brand-subtle text-brand" style="height:3rem; width:3rem;"><span class="ci" data-icon="bell"></span></span>
                                <div>
                                    <p class="small fw-semibold text-heading m-0">Telefone</p>
                                    <p class="mt-1 small text-muted-tx m-0">+55 (11) 4002-8922</p>
                                </div>
                            </div>
                            <div class="d-flex align-items-start gap-3">
                                <span class="d-flex flex-shrink-0 align-items-center justify-content-center rounded-3 bg-brand-subtle text-brand" style="height:3rem; width:3rem;"><span class="ci" data-icon="globe"></span></span>
                                <div>
                                    <p class="small fw-semibold text-heading m-0">Endereço</p>
                                    <p class="mt-1 small text-muted-tx m-0">Av. Paulista, 1000 — São Paulo, SP</p>
                                </div>
                            </div>

                            <div class="surface-card mt-2 rounded-4 border p-4">
                                <div class="d-flex align-items-center gap-2" style="color:var(--color-success-500);">
                                    <span id="contact-check-icon"></span>
                                    <p class="small fw-semibold text-heading m-0">Resposta em até 24h</p>
                                </div>
                                <p class="mt-2 small text-muted-tx m-0">Atendimento de segunda a sexta, das 9h às 18h (horário de Brasília).</p>
                            </div>
                        </div>

                        <form id="contact-form" class="col-12 col-lg-6 surface-card rounded-4 border p-4 p-md-5 shadow-theme-sm">
                            <div class="d-flex flex-column gap-4">
                                <div>
                                    <label class="mb-2 d-block small fw-medium text-heading" for="contact-nome">Nome</label>
                                    <input id="contact-nome" type="text" required placeholder="Seu nome" class="form-control border-themed text-body focus-ring" style="height:2.75rem; background:var(--tx-border-subtle);" />
                                </div>
                                <div>
                                    <label class="mb-2 d-block small fw-medium text-heading" for="contact-email">Email</label>
                                    <input id="contact-email" type="email" required placeholder="seu@email.com" class="form-control border-themed text-body focus-ring" style="height:2.75rem; background:var(--tx-border-subtle);" />
                                </div>
                                <div>
                                    <label class="mb-2 d-block small fw-medium text-heading" for="contact-mensagem">Mensagem</label>
                                    <textarea id="contact-mensagem" required rows="4" placeholder="Como podemos ajudar?" class="form-control border-themed text-body focus-ring" style="resize:none; background:var(--tx-border-subtle);"></textarea>
                                </div>
                                <p id="contact-success" class="d-none align-items-center gap-2 rounded-2 px-4 py-2 small fw-medium" style="background:rgba(18,183,106,.1); color:var(--color-success-500);">Mensagem enviada!</p>
                                <button type="submit" class="btn btn-brand d-flex w-100 align-items-center justify-content-center gap-2 fw-medium focus-ring" style="height:2.75rem;">
                                    <span id="contact-submit-icon"></span>
                                    Enviar mensagem
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </section>
        </main>

        <!-- ===== Footer ===== -->
        <footer class="border-top border-themed" style="background:var(--tx-card-bg);">
            <div class="mx-auto px-4 px-lg-5" style="max-width:80rem; padding-top:3.5rem; padding-bottom:3.5rem;">
                <div class="row g-4">
                    <div class="col-12 col-md-5">
                        <div class="d-flex align-items-center gap-2">
                            <span class="d-flex align-items-center justify-content-center rounded-3 bg-brand fs-5 fw-bold text-white shadow-theme-md" style="height:2.25rem; width:2.25rem;">A</span>
                            <span class="fs-5 fw-bold text-heading">Bootstrap Admin</span>
                        </div>
                        <p class="mt-3 small text-muted-tx" style="max-width:20rem;">O template admin moderno para acelerar o desenvolvimento do seu próximo produto.</p>
                        <div id="footer-social" class="mt-4 d-flex gap-2"></div>
                    </div>

                    <div class="col-6 col-md">
                        <h3 class="small fw-semibold text-heading">Produto</h3>
                        <ul class="mt-3 d-flex flex-column gap-3 list-unstyled">
                            <li><a href="#features" data-scroll="features" class="small text-muted-tx text-decoration-none">Recursos</a></li>
                            <li><a href="#pricing" data-scroll="pricing" class="small text-muted-tx text-decoration-none">Preços</a></li>
                            <li><a href="#" class="small text-muted-tx text-decoration-none">Integrações</a></li>
                            <li><a href="#" class="small text-muted-tx text-decoration-none">Changelog</a></li>
                        </ul>
                    </div>
                    <div class="col-6 col-md">
                        <h3 class="small fw-semibold text-heading">Empresa</h3>
                        <ul class="mt-3 d-flex flex-column gap-3 list-unstyled">
                            <li><a href="#" class="small text-muted-tx text-decoration-none">Sobre</a></li>
                            <li><a href="#" class="small text-muted-tx text-decoration-none">Blog</a></li>
                            <li><a href="#" class="small text-muted-tx text-decoration-none">Carreiras</a></li>
                            <li><a href="#contact" data-scroll="contact" class="small text-muted-tx text-decoration-none">Contato</a></li>
                        </ul>
                    </div>
                    <div class="col-6 col-md">
                        <h3 class="small fw-semibold text-heading">Legal</h3>
                        <ul class="mt-3 d-flex flex-column gap-3 list-unstyled">
                            <li><a href="#" class="small text-muted-tx text-decoration-none">Privacidade</a></li>
                            <li><a href="#" class="small text-muted-tx text-decoration-none">Termos</a></li>
                            <li><a href="#" class="small text-muted-tx text-decoration-none">Cookies</a></li>
                            <li><a href="#" class="small text-muted-tx text-decoration-none">Licença</a></li>
                        </ul>
                    </div>
                </div>

                <div class="mt-5 d-flex flex-column align-items-center justify-content-between gap-3 border-top border-themed pt-4 flex-sm-row">
                    <p class="small text-muted-tx m-0">© 2026 Bootstrap Admin Template. Todos os direitos reservados.</p>
                    <p class="d-flex align-items-center gap-1 small text-muted-tx m-0">
                        Feito com <span id="footer-zap" class="text-brand"></span> em Laravel 11 + Bootstrap 5.3
                    </p>
                </div>
            </div>
        </footer>
    </div>
@endsection

@push('scripts')
@verbatim
    <script>
        (function () {
            var ic = (typeof window.icon === 'function') ? window.icon : function () { return ''; };
            var store = (window.Alpine && Alpine.store) ? Alpine.store('ui') : null;

            /* ---------- Dark mode (integra com o store Alpine) ---------- */
            function isDark() {
                if (store) return !!store.darkMode;
                return document.documentElement.classList.contains('dark');
            }
            function renderThemeIcon() {
                var btn = document.getElementById('theme-toggle');
                if (btn) btn.innerHTML = ic(isDark() ? 'sun' : 'moon', { size: 18 });
            }
            function setDark(val) {
                if (store && typeof store.setDarkMode === 'function') {
                    store.setDarkMode(val);
                } else {
                    document.documentElement.classList.toggle('dark', val);
                }
                renderThemeIcon();
            }
            renderThemeIcon();
            document.getElementById('theme-toggle').addEventListener('click', function () {
                setDark(!isDark());
            });

            /* ---------- Sticky nav background on scroll ---------- */
            var nav = document.getElementById('landing-nav');
            function onScroll() {
                if (window.scrollY > 8) {
                    nav.className = 'sticky-top w-100 surface-header border-bottom border-themed shadow-theme-sm';
                    nav.style.zIndex = '50';
                } else {
                    nav.className = 'sticky-top w-100 border-bottom';
                    nav.style.zIndex = '50';
                    nav.style.borderColor = 'transparent';
                }
            }
            onScroll();
            window.addEventListener('scroll', onScroll, { passive: true });

            /* ---------- Mobile menu ---------- */
            var menuBtn = document.getElementById('menu-toggle');
            var mobileMenu = document.getElementById('mobile-menu');
            var menuOpen = false;
            function renderMenuIcon() { menuBtn.innerHTML = ic(menuOpen ? 'x' : 'menu', { size: 20 }); }
            function setMenu(open) {
                menuOpen = open;
                mobileMenu.classList.toggle('d-none', !open);
                menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
                renderMenuIcon();
            }
            renderMenuIcon();
            menuBtn.addEventListener('click', function () { setMenu(!menuOpen); });

            /* ---------- Smooth scroll ---------- */
            document.querySelectorAll('[data-scroll]').forEach(function (link) {
                link.addEventListener('click', function (e) {
                    e.preventDefault();
                    setMenu(false);
                    var el = document.getElementById(link.getAttribute('data-scroll'));
                    if (el) el.scrollIntoView({ behavior: 'smooth' });
                });
            });

            /* ---------- Static icons & hero avatars ---------- */
            document.getElementById('hero-badge-icon').innerHTML = ic('zap', { size: 14 });
            document.getElementById('hero-cta-icon').innerHTML = ic('rocket', { size: 18 });
            document.getElementById('hero-demo-icon').innerHTML = ic('chevron-right', { size: 18 });
            document.getElementById('hero-check-icon').innerHTML = ic('check', { size: 18, strokeWidth: 2.5 });
            document.getElementById('contact-check-icon').innerHTML = ic('check', { size: 18, strokeWidth: 2.5 });
            document.getElementById('contact-submit-icon').innerHTML = ic('mail', { size: 18 });
            document.getElementById('footer-zap').innerHTML = ic('zap', { size: 14 });
            document.querySelectorAll('.trend-ico').forEach(function (s) { s.innerHTML = ic('trending-up', { size: 12 }); });
            document.querySelectorAll('.ci').forEach(function (s) { s.innerHTML = ic(s.getAttribute('data-icon'), { size: 22 }); });

            var avatarColors = ['#465fff', '#12b76a', '#f79009', '#0ba5ec'];
            document.getElementById('hero-avatars').innerHTML = avatarColors.map(function (c, i) {
                return '<span class="d-flex align-items-center justify-content-center rounded-circle text-white" style="height:2rem; width:2rem; border:2px solid var(--tx-card-bg); background:' + c + ';' + (i ? 'margin-left:-.5rem;' : '') + '">' + ic('user', { size: 14 }) + '</span>';
            }).join('');

            /* ---------- Features ---------- */
            var FEATURES = [
                { icon: 'zap', color: '#465fff', title: 'Performance de ponta', desc: 'Laravel 11 + Bootstrap 5.3 com Vite. Build enxuto: carregamento rápido e zero atrito.' },
                { icon: 'grid', color: '#0ba5ec', title: 'Componentes prontos', desc: 'Dezenas de componentes Blade acessíveis e reutilizáveis para montar telas em minutos.' },
                { icon: 'globe', color: '#12b76a', title: 'Internacionalização', desc: 'Estrutura preparada para múltiplos idiomas. Troque a língua com JavaScript leve, sem recarregar a página.' },
                { icon: 'moon', color: '#7c3aed', title: 'Dark mode nativo', desc: 'Tema claro e escuro com tokens de design consistentes em toda a interface.' },
                { icon: 'shield', color: '#f79009', title: 'Segurança em primeiro lugar', desc: 'Autenticação, rotas protegidas e boas práticas de segurança já configuradas.' },
                { icon: 'package', color: '#f04438', title: 'PWA pronto', desc: 'Instalável, com suporte offline e cache inteligente para uma experiência de app.' }
            ];
            document.getElementById('features-grid').innerHTML = FEATURES.map(function (f) {
                return '' +
                    '<div class="col-12 col-sm-6 col-lg-4">' +
                      '<div class="surface-card rounded-4 border p-4 shadow-theme-sm h-100">' +
                        '<div class="d-flex align-items-center justify-content-center rounded-3" style="height:3rem; width:3rem; background:' + f.color + '22;color:' + f.color + '">' +
                            ic(f.icon, { size: 24 }) +
                        '</div>' +
                        '<h3 class="mt-4 fs-5 fw-bold text-heading">' + f.title + '</h3>' +
                        '<p class="mt-2 small text-muted-tx" style="line-height:1.6;">' + f.desc + '</p>' +
                      '</div>' +
                    '</div>';
            }).join('');

            /* ---------- Pricing ---------- */
            var PLANS = [
                { name: 'Starter', desc: 'Ideal para começar com o pé direito', icon: 'zap', color: '#0ba5ec', priceMonthly: 49, priceAnnual: 39, cta: 'Começar grátis', featured: false, features: ['Até 3 usuários', '5 GB de armazenamento', 'Suporte por email', 'Relatórios básicos'] },
                { name: 'Pro', desc: 'Para times em crescimento', icon: 'rocket', color: '#465fff', priceMonthly: 129, priceAnnual: 103, cta: 'Assinar Pro', featured: true, features: ['Até 15 usuários', '100 GB de armazenamento', 'Suporte prioritário 24/5', 'Relatórios avançados', 'API access completo'] },
                { name: 'Enterprise', desc: 'Para grandes organizações', icon: 'shield', color: '#7c3aed', priceMonthly: 399, priceAnnual: 319, cta: 'Falar com vendas', featured: false, features: ['Usuários ilimitados', 'Armazenamento ilimitado', 'Suporte dedicado 24/7', 'SSO e audit logs', 'SLA 99,99%'] }
            ];
            var annual = false;
            function renderPricing() {
                document.getElementById('pricing-grid').innerHTML = PLANS.map(function (p) {
                    var price = annual ? p.priceAnnual : p.priceMonthly;
                    var sub = annual ? ('Cobrado anualmente (R$ ' + (p.priceAnnual * 12) + '/ano)') : 'Pagamento mensal';
                    var cardStyle = p.featured ? 'border-color:var(--color-brand-500); box-shadow:0 0 0 1px rgba(70,95,255,.3), var(--shadow-theme-lg);' : '';
                    var cardCls = p.featured ? 'shadow-theme-lg' : 'border-themed shadow-theme-sm';
                    var ctaCls = p.featured ? 'btn-brand' : 'btn-light border border-themed text-body';
                    var badge = p.featured
                        ? '<div class="position-absolute start-50 translate-middle-x rounded-pill bg-brand px-3 py-1 fw-bold text-uppercase text-white" style="top:-.75rem; font-size:10px; letter-spacing:.05em;">Popular</div>'
                        : '';
                    var feats = p.features.map(function (feat) {
                        return '<li class="d-flex align-items-start gap-3 small"><span style="color:var(--color-success-500)">' + ic('check', { size: 16, strokeWidth: 2.5 }) + '</span><span class="text-body">' + feat + '</span></li>';
                    }).join('');
                    return '' +
                        '<div class="col-12 col-md-6 col-xl-4">' +
                          '<div class="surface-card position-relative d-flex flex-column rounded-4 border p-4 h-100 ' + cardCls + '" style="' + cardStyle + '">' +
                            badge +
                            '<div class="d-flex align-items-center justify-content-center rounded-3" style="height:3rem; width:3rem; background:' + p.color + '22;color:' + p.color + '">' + ic(p.icon, { size: 22 }) + '</div>' +
                            '<h3 class="mt-3 fs-4 fw-bold text-heading">' + p.name + '</h3>' +
                            '<p class="mt-1 small text-muted-tx">' + p.desc + '</p>' +
                            '<div class="mt-4 d-flex align-items-baseline gap-1"><span class="small text-muted-tx">R$</span><span class="fw-bold text-heading" style="font-size:2.25rem;">' + price + '</span><span class="small text-muted-tx">/mês</span></div>' +
                            '<p class="mt-1 text-muted-tx" style="font-size:12px;">' + sub + '</p>' +
                            '<a href="/register" class="btn mt-4 d-inline-flex w-100 align-items-center justify-content-center gap-2 fw-medium ' + ctaCls + '" style="height:2.75rem;">' + p.cta + '</a>' +
                            '<ul class="mt-4 d-flex flex-column gap-3 border-top border-themed pt-4 list-unstyled m-0">' + feats + '</ul>' +
                          '</div>' +
                        '</div>';
                }).join('');
            }
            renderPricing();

            var btnMonthly = document.getElementById('bill-monthly');
            var btnAnnual = document.getElementById('bill-annual');
            var DISCOUNT_BADGE = '<span class="rounded-pill px-2 fw-bold" style="font-size:10px; background:rgba(18,183,106,.15); color:var(--color-success-500);">-20%</span>';
            function syncBilling() {
                if (annual) {
                    btnAnnual.className = 'btn btn-brand d-flex align-items-center gap-2 rounded-pill px-4 py-1 small fw-medium';
                    btnMonthly.className = 'btn rounded-pill px-4 py-1 small fw-medium text-body';
                } else {
                    btnMonthly.className = 'btn btn-brand rounded-pill px-4 py-1 small fw-medium';
                    btnAnnual.className = 'btn d-flex align-items-center gap-2 rounded-pill px-4 py-1 small fw-medium text-body';
                }
                btnAnnual.innerHTML = 'Anual ' + DISCOUNT_BADGE;
            }
            btnMonthly.addEventListener('click', function () { annual = false; syncBilling(); renderPricing(); });
            btnAnnual.addEventListener('click', function () { annual = true; syncBilling(); renderPricing(); });

            /* ---------- FAQ ---------- */
            var FAQ = [
                { q: 'O que está incluído no template?', a: 'Você recebe o código-fonte completo em Laravel 11 + Bootstrap 5.3, com dezenas de páginas e componentes Blade prontos, dark mode, internacionalização, autenticação mockada e assets já otimizados via Vite.' },
                { q: 'Preciso saber Laravel para usar?', a: 'Conhecimento básico de Laravel e Blade ajuda, mas o código é bem organizado e documentado, o que facilita a manutenção e a personalização mesmo para quem está começando.' },
                { q: 'O template é responsivo e tem dark mode?', a: 'Sim. Todas as telas são mobile-first e totalmente responsivas, com suporte nativo a tema claro e escuro usando tokens de design consistentes.' },
                { q: 'Recebo atualizações futuras?', a: 'Sim. Todas as licenças incluem atualizações gratuitas com novos componentes, correções e melhorias de performance enquanto o produto estiver ativo.' },
                { q: 'Posso usar em projetos comerciais?', a: 'Com certeza. A licença permite uso em projetos comerciais e produtos para clientes. Consulte os termos completos para limites de revenda.' },
                { q: 'Como funciona o suporte?', a: 'Oferecemos suporte por email para todos os planos e suporte prioritário para os planos Pro e Enterprise, com tempos de resposta reduzidos.' }
            ];
            var faqList = document.getElementById('faq-list');
            var faqOpen = 0;
            faqList.innerHTML = FAQ.map(function (item, i) {
                return '' +
                    '<li class="surface-card overflow-hidden rounded-3 border">' +
                        '<button type="button" data-faq="' + i + '" class="btn d-flex w-100 align-items-center justify-content-between gap-4 px-4 py-3 text-start rounded-0" aria-expanded="false">' +
                            '<span class="small fw-semibold text-heading">' + item.q + '</span>' +
                            '<span class="faq-chev flex-shrink-0 text-muted-tx">' + ic('chevron-down', { size: 20 }) + '</span>' +
                        '</button>' +
                        '<div class="faq-panel">' +
                            '<div class="overflow-hidden"><p class="px-4 pb-3 small text-muted-tx" style="line-height:1.6;">' + item.a + '</p></div>' +
                        '</div>' +
                    '</li>';
            }).join('');
            function renderFaq() {
                faqList.querySelectorAll('button[data-faq]').forEach(function (btn) {
                    var i = parseInt(btn.getAttribute('data-faq'), 10);
                    var isOpen = i === faqOpen;
                    var panel = btn.nextElementSibling;
                    var chev = btn.querySelector('.faq-chev');
                    btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                    panel.className = 'faq-panel' + (isOpen ? ' is-open' : '');
                    chev.style.transform = isOpen ? 'rotate(180deg)' : '';
                    chev.style.transition = 'transform .3s';
                });
            }
            renderFaq();
            faqList.querySelectorAll('button[data-faq]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var i = parseInt(btn.getAttribute('data-faq'), 10);
                    faqOpen = (faqOpen === i) ? -1 : i;
                    renderFaq();
                });
            });

            /* ---------- Footer social ---------- */
            var SOCIAL = ['globe', 'mail', 'users', 'star'];
            document.getElementById('footer-social').innerHTML = SOCIAL.map(function (name) {
                return '<a href="#" aria-label="' + name + '" class="d-flex align-items-center justify-content-center rounded-circle border border-themed text-muted-tx text-decoration-none" style="height:2.5rem; width:2.5rem;">' + ic(name, { size: 18 }) + '</a>';
            }).join('');

            /* ---------- Contact form ---------- */
            var form = document.getElementById('contact-form');
            var success = document.getElementById('contact-success');
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                form.reset();
                success.classList.remove('d-none');
                success.classList.add('d-flex');
                if (store && typeof store.notifySuccess === 'function') store.notifySuccess('Mensagem enviada!');
                setTimeout(function () {
                    success.classList.add('d-none');
                    success.classList.remove('d-flex');
                }, 4000);
            });
        })();
    </script>
@endverbatim
@endpush
