@extends('layouts.app', ['pageTitle' => 'Documentação'])

@section('content')
    <div class="d-flex flex-column gap-4">
      <div>
        <h1 class="fw-bold text-heading" style="font-size:30px;">Documentação</h1>
        <p class="mt-1 small text-muted-tx">Guia completo de uso do template e da API.</p>
      </div>

      <div class="row g-4">
        <!-- Sidebar TOC -->
        <aside class="col-12 col-lg-3">
          <div class="doc-toc-sticky">
            <div class="surface-card rounded-4 border p-3 shadow-theme-sm">
              <div class="position-relative mb-3">
                <span class="position-absolute top-50 translate-middle-y text-muted-tx" data-icon="search" data-size="16" style="left:.75rem; pointer-events:none;"></span>
                <input id="doc-search" placeholder="Buscar na documentação..." class="form-control form-control-sm border-themed text-body ps-5 focus-ring" style="background:var(--tx-border-subtle);" />
              </div>
              <p class="px-2 pb-2 fw-semibold text-uppercase text-muted-tx" style="font-size:12px; letter-spacing:.05em;">Nesta página</p>
              <nav id="toc" class="d-flex flex-column gap-1"></nav>
              <p id="toc-empty" class="d-none px-3 py-2 small text-muted-tx">Nenhuma seção encontrada.</p>
            </div>
          </div>
        </aside>

        <!-- Main content -->
        <article class="col-12 col-lg-9">
          <div class="surface-card rounded-4 border p-4 p-md-5 shadow-theme-sm">
            <div class="d-flex flex-column gap-5">
              <!-- Introdução -->
              <section class="d-flex flex-column gap-3">
                <h2 id="introducao" class="border-bottom border-themed pb-2 fs-4 fw-bold text-heading" style="scroll-margin-top:6rem;">Introdução</h2>
                <p class="small text-body" style="line-height:1.6;">
                  Bem-vindo à documentação do <strong class="text-heading">Bootstrap Admin Template</strong>. Este guia
                  cobre desde a instalação até o uso avançado dos componentes e da API. O template é construído com
                  Laravel 11, Vite 6, Bootstrap 5.3 e Alpine.js, priorizando performance e suporte completo a modo
                  escuro.
                </p>
                <div class="rounded-3 p-3" style="border:1px solid rgba(70,95,255,.3); background:rgba(70,95,255,.08);">
                  <div class="d-flex align-items-start gap-3">
                    <span class="mt-1 text-brand" data-icon="info" data-size="18"></span>
                    <div>
                      <p class="small fw-semibold text-brand m-0">Dica</p>
                      <p class="mt-1 small text-brand m-0">
                        Recomendamos usar Node.js 20 ou superior para garantir compatibilidade total com o Vite 6.
                      </p>
                    </div>
                  </div>
                </div>
              </section>

              <!-- Instalação -->
              <section class="d-flex flex-column gap-3">
                <h2 id="instalacao" class="border-bottom border-themed pb-2 fs-4 fw-bold text-heading" style="scroll-margin-top:6rem;">Instalação</h2>
                <p class="small text-body" style="line-height:1.6;">
                  Clone o repositório e instale as dependências usando seu gerenciador de pacotes preferido:
                </p>
                <div class="doc-code position-relative my-2 overflow-hidden rounded-3" style="background:#101828;">
                  <button type="button" data-copy class="doc-copy btn position-absolute d-inline-flex align-items-center gap-1 rounded-2 px-2 py-1 fw-medium" style="right:.75rem; top:.75rem; font-size:12px; background:rgba(255,255,255,.1); color:#d0d5dd;">
                    <span data-icon="copy" data-size="13"></span> Copiar
                  </button>
                  <pre class="overflow-x-auto p-3 small m-0" style="line-height:1.6; color:#f2f4f7;"><code># Clonar o projeto
git clone https://github.com/acme/admin-template.git
cd admin-template

# Instalar dependências
npm install

# Iniciar o servidor de desenvolvimento
npm run dev</code></pre>
                </div>
                <p class="small text-body" style="line-height:1.6;">
                  A aplicação ficará disponível em
                  <code class="rounded px-2 py-1 font-monospace text-brand" style="font-size:12px; background:var(--tx-border-subtle);">http://localhost:5173</code>.
                </p>
              </section>

              <!-- Configuração -->
              <section class="d-flex flex-column gap-3">
                <h2 id="configuracao" class="border-bottom border-themed pb-2 fs-4 fw-bold text-heading" style="scroll-margin-top:6rem;">Configuração</h2>
                <p class="small text-body" style="line-height:1.6;">
                  As variáveis de ambiente são definidas em um arquivo
                  <code class="rounded px-2 py-1 font-monospace text-brand" style="font-size:12px; background:var(--tx-border-subtle);">.env</code> na raiz do projeto:
                </p>
                <div class="doc-code position-relative my-2 overflow-hidden rounded-3" style="background:#101828;">
                  <button type="button" data-copy class="doc-copy btn position-absolute d-inline-flex align-items-center gap-1 rounded-2 px-2 py-1 fw-medium" style="right:.75rem; top:.75rem; font-size:12px; background:rgba(255,255,255,.1); color:#d0d5dd;">
                    <span data-icon="copy" data-size="13"></span> Copiar
                  </button>
                  <pre class="overflow-x-auto p-3 small m-0" style="line-height:1.6; color:#f2f4f7;"><code>VITE_API_URL=https://api.acme.com.br
VITE_APP_NAME="Bootstrap Admin Template"
VITE_ENABLE_ANALYTICS=true</code></pre>
                </div>
                <div class="rounded-3 p-3" style="border:1px solid rgba(247,144,9,.3); background:rgba(247,144,9,.08);">
                  <div class="d-flex align-items-start gap-3">
                    <span class="mt-1" style="color:var(--color-warning-500);" data-icon="info" data-size="18"></span>
                    <div>
                      <p class="small fw-semibold m-0" style="color:var(--color-warning-500);">Atenção</p>
                      <p class="mt-1 small m-0" style="color:var(--color-warning-500);">
                        Nunca faça commit do arquivo <code class="font-monospace">.env</code> em repositórios públicos.
                        Adicione-o ao <code class="font-monospace">.gitignore</code>.
                      </p>
                    </div>
                  </div>
                </div>
              </section>

              <!-- Componentes -->
              <section class="d-flex flex-column gap-3">
                <h2 id="componentes" class="border-bottom border-themed pb-2 fs-4 fw-bold text-heading" style="scroll-margin-top:6rem;">Componentes</h2>
                <p class="small text-body" style="line-height:1.6;">
                  O template inclui um conjunto de componentes reutilizáveis. A tabela abaixo resume os principais:
                </p>
                <div class="table-responsive">
                  <table class="table align-middle text-body mb-0">
                    <thead class="border-bottom border-themed text-uppercase text-muted-tx" style="font-size:12px; letter-spacing:.03em;">
                      <tr>
                        <th class="fw-medium border-0">Componente</th>
                        <th class="fw-medium border-0">Descrição</th>
                        <th class="fw-medium border-0">Props</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr class="text-body">
                        <td class="font-monospace text-brand" style="font-size:12px;">CardComponent</td>
                        <td>Container de seção com cabeçalho e rodapé.</td>
                        <td class="text-muted-tx">title, icon, footer</td>
                      </tr>
                      <tr class="text-body">
                        <td class="font-monospace text-brand" style="font-size:12px;">StatsCard</td>
                        <td>Cartão de métrica com tendência.</td>
                        <td class="text-muted-tx">value, accent, trend</td>
                      </tr>
                      <tr class="text-body">
                        <td class="font-monospace text-brand" style="font-size:12px;">DataTable</td>
                        <td>Tabela com ordenação e paginação.</td>
                        <td class="text-muted-tx">columns, data</td>
                      </tr>
                      <tr class="text-body">
                        <td class="font-monospace text-brand" style="font-size:12px;">IconBase</td>
                        <td>Renderiza ícones SVG por nome.</td>
                        <td class="text-muted-tx">name, size</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                <p class="small text-body" style="line-height:1.6;">Exemplo de uso do <code class="rounded px-2 py-1 font-monospace text-brand" style="font-size:12px; background:var(--tx-border-subtle);">StatsCard</code>:</p>
                <div class="doc-code position-relative my-2 overflow-hidden rounded-3" style="background:#101828;">
                  <button type="button" data-copy class="doc-copy btn position-absolute d-inline-flex align-items-center gap-1 rounded-2 px-2 py-1 fw-medium" style="right:.75rem; top:.75rem; font-size:12px; background:rgba(255,255,255,.1); color:#d0d5dd;">
                    <span data-icon="copy" data-size="13"></span> Copiar
                  </button>
                  <pre class="overflow-x-auto p-3 small m-0" style="line-height:1.6; color:#f2f4f7;"><code>import StatsCard from '@/components/ui/StatsCard'

&lt;StatsCard
  title="Receita"
  value="R$ 89.450"
  icon="dollar"
  accent="brand"
  trend="up"
  trendValue="11,01%"
/&gt;</code></pre>
                </div>
              </section>

              <!-- API -->
              <section class="d-flex flex-column gap-3">
                <h2 id="api" class="border-bottom border-themed pb-2 fs-4 fw-bold text-heading" style="scroll-margin-top:6rem;">API</h2>
                <p class="small text-body" style="line-height:1.6;">
                  A API REST utiliza autenticação via token Bearer. Inclua o cabeçalho
                  <code class="rounded px-2 py-1 font-monospace text-brand" style="font-size:12px; background:var(--tx-border-subtle);">Authorization</code>
                  em todas as requisições autenticadas:
                </p>
                <div class="doc-code position-relative my-2 overflow-hidden rounded-3" style="background:#101828;">
                  <button type="button" data-copy class="doc-copy btn position-absolute d-inline-flex align-items-center gap-1 rounded-2 px-2 py-1 fw-medium" style="right:.75rem; top:.75rem; font-size:12px; background:rgba(255,255,255,.1); color:#d0d5dd;">
                    <span data-icon="copy" data-size="13"></span> Copiar
                  </button>
                  <pre class="overflow-x-auto p-3 small m-0" style="line-height:1.6; color:#f2f4f7;"><code>curl https://api.acme.com.br/v1/users \
  -H "Authorization: Bearer SEU_TOKEN" \
  -H "Content-Type: application/json"</code></pre>
                </div>
                <div class="table-responsive">
                  <table class="table align-middle text-body mb-0">
                    <thead class="border-bottom border-themed text-uppercase text-muted-tx" style="font-size:12px; letter-spacing:.03em;">
                      <tr>
                        <th class="fw-medium border-0">Método</th>
                        <th class="fw-medium border-0">Endpoint</th>
                        <th class="fw-medium border-0">Descrição</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr class="text-body">
                        <td><span class="rounded px-2 py-1 font-monospace fw-semibold" style="font-size:12px; background:rgba(18,183,106,.1); color:var(--color-success-500);">GET</span></td>
                        <td class="font-monospace text-body" style="font-size:12px;">/v1/users</td>
                        <td class="text-muted-tx">Lista todos os usuários.</td>
                      </tr>
                      <tr class="text-body">
                        <td><span class="rounded px-2 py-1 font-monospace fw-semibold text-brand" style="font-size:12px; background:rgba(70,95,255,.1);">POST</span></td>
                        <td class="font-monospace text-body" style="font-size:12px;">/v1/users</td>
                        <td class="text-muted-tx">Cria um novo usuário.</td>
                      </tr>
                      <tr class="text-body">
                        <td><span class="rounded px-2 py-1 font-monospace fw-semibold" style="font-size:12px; background:rgba(240,68,56,.1); color:var(--color-error-500);">DELETE</span></td>
                        <td class="font-monospace text-body" style="font-size:12px;">/v1/users/:id</td>
                        <td class="text-muted-tx">Remove um usuário.</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </section>

              <!-- FAQ -->
              <section class="d-flex flex-column gap-3">
                <h2 id="faq" class="border-bottom border-themed pb-2 fs-4 fw-bold text-heading" style="scroll-margin-top:6rem;">FAQ</h2>
                <div id="faq-list" class="d-flex flex-column gap-3"></div>
              </section>
            </div>
          </div>
        </article>
      </div>
    </div>
@endsection

@push('scripts')
@verbatim
  <script>
    function toast(msg) {
      if (window.notifySuccess) return window.notifySuccess(msg);
      if (window.notify) return window.notify(msg);
      alert(msg);
    }

    const SECTIONS = [
      { id: 'introducao', label: 'Introdução', icon: 'info' },
      { id: 'instalacao', label: 'Instalação', icon: 'download' },
      { id: 'configuracao', label: 'Configuração', icon: 'settings' },
      { id: 'componentes', label: 'Componentes', icon: 'grid' },
      { id: 'api', label: 'API', icon: 'globe' },
      { id: 'faq', label: 'FAQ', icon: 'help' },
    ];

    let active = 'introducao';

    function renderToc(search) {
      const q = (search || '').trim().toLowerCase();
      const filtered = q ? SECTIONS.filter((s) => s.label.toLowerCase().includes(q)) : SECTIONS;
      const toc = document.getElementById('toc');
      const empty = document.getElementById('toc-empty');
      toc.innerHTML = filtered.map((s) => `
        <a href="#${s.id}" data-id="${s.id}" class="d-flex align-items-center gap-3 rounded-2 px-3 py-2 small fw-medium text-decoration-none ${
          active === s.id
            ? 'bg-brand-subtle text-brand'
            : 'text-body'
        }">${icon(s.icon, { size: 16 })} ${s.label}</a>`).join('');
      empty.classList.toggle('d-none', filtered.length !== 0);
      toc.querySelectorAll('a[data-id]').forEach((a) => a.addEventListener('click', () => {
        active = a.dataset.id;
        renderToc(document.getElementById('doc-search').value);
      }));
    }

    // FAQ
    const FAQ = [
      { q: 'Posso usar o template em projetos comerciais?', a: 'Sim. A licença permite uso em projetos comerciais ilimitados após a compra.' },
      { q: 'O template suporta modo escuro?', a: 'Sim, todo o template foi construído com suporte nativo a modo claro e escuro via data-bs-theme e a classe .dark.' },
      { q: 'Como reporto um bug?', a: 'Abra uma issue no repositório do GitHub com passos para reproduzir o problema.' },
    ];
    document.getElementById('faq-list').innerHTML = FAQ.map((item) => `
      <div class="rounded-3 border border-themed p-3">
        <p class="d-flex align-items-center gap-2 small fw-semibold text-heading m-0">
          <span class="text-brand">${icon('help', { size: 16 })}</span>
          ${item.q}
        </p>
        <p class="mt-2 ps-4 small text-body m-0">${item.a}</p>
      </div>`).join('');

    // Render inline icons declared via data-icon
    document.querySelectorAll('[data-icon]').forEach((el) => {
      el.innerHTML = icon(el.dataset.icon, { size: Number(el.dataset.size) || 20 });
    });

    // Copy buttons
    document.querySelectorAll('[data-copy]').forEach((btn) => btn.addEventListener('click', () => {
      const code = btn.parentElement.querySelector('code');
      const text = code ? code.textContent : '';
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(text).then(() => toast('Código copiado!')).catch(() => toast('Código copiado!'));
      } else {
        toast('Código copiado!');
      }
    }));

    // Search filter
    document.getElementById('doc-search').addEventListener('input', (e) => renderToc(e.target.value));
    renderToc('');
  </script>
@endverbatim
@endpush
