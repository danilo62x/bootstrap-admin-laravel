@extends('layouts.app')

@section('content')
    <div class="d-flex flex-column gap-4">
      <!-- Page heading -->
      <div class="d-flex flex-column gap-3 flex-sm-row align-items-sm-end justify-content-sm-between">
        <div>
          <h1 class="fw-bold text-heading" style="font-size:30px;">Integrações &amp; Bibliotecas</h1>
          <p class="mt-1 small text-muted-tx">
            Demonstração das bibliotecas integradas ao template — gráficos, tabelas, formulários e mais.
          </p>
        </div>
      </div>

      <!-- a) ApexCharts ------------------------------------------------ -->
      <section class="d-flex flex-column gap-3">
        <div class="d-flex flex-wrap align-items-center gap-3">
          <h2 class="fs-6 fw-semibold text-heading m-0">Gráficos</h2>
          <span class="d-inline-flex align-items-center gap-1 rounded-pill bg-brand-subtle px-2 py-1 fw-medium text-brand" style="font-size:12px;">
            <span class="lib-tag-icon"></span> ApexCharts
          </span>
          <p class="small text-muted-tx m-0">Gráficos interativos e responsivos com tema claro/escuro automático.</p>
        </div>

        <div class="row g-4">
          <section class="col-12">
            <div class="surface-card rounded-4 border shadow-theme-sm">
              <header class="d-flex align-items-center gap-3 border-bottom border-themed px-4 py-3 px-md-4">
                <span class="text-brand" data-icon="chart"></span>
                <div>
                  <h3 class="fs-6 fw-semibold text-heading m-0">Receita x Despesas</h3>
                  <p class="mt-1 text-muted-tx m-0" style="font-size:12px;">Área · 12 meses</p>
                </div>
              </header>
              <div class="p-4"><div id="chart-area"></div></div>
            </div>
          </section>

          <section class="col-12 col-xl-6">
            <div class="surface-card rounded-4 border shadow-theme-sm h-100">
              <header class="d-flex align-items-center gap-3 border-bottom border-themed px-4 py-3 px-md-4">
                <span class="text-brand" data-icon="package"></span>
                <div>
                  <h3 class="fs-6 fw-semibold text-heading m-0">Vendas por produto</h3>
                  <p class="mt-1 text-muted-tx m-0" style="font-size:12px;">Barras</p>
                </div>
              </header>
              <div class="p-4"><div id="chart-bar"></div></div>
            </div>
          </section>

          <section class="col-12 col-xl-6">
            <div class="surface-card rounded-4 border shadow-theme-sm h-100">
              <header class="d-flex align-items-center gap-3 border-bottom border-themed px-4 py-3 px-md-4">
                <span class="text-brand" data-icon="globe"></span>
                <div>
                  <h3 class="fs-6 fw-semibold text-heading m-0">Fontes de tráfego</h3>
                  <p class="mt-1 text-muted-tx m-0" style="font-size:12px;">Rosca</p>
                </div>
              </header>
              <div class="p-4"><div id="chart-donut"></div></div>
            </div>
          </section>
        </div>
      </section>

      <!-- b) Data table ------------------------------------------------ -->
      <section class="d-flex flex-column gap-3">
        <div class="d-flex flex-wrap align-items-center gap-3">
          <h2 class="fs-6 fw-semibold text-heading m-0">Tabela de dados</h2>
          <span class="d-inline-flex align-items-center gap-1 rounded-pill bg-brand-subtle px-2 py-1 fw-medium text-brand" style="font-size:12px;">
            <span class="lib-tag-icon"></span> Vanilla JS
          </span>
          <p class="small text-muted-tx m-0">Ordenação, busca global e paginação no cliente.</p>
        </div>

        <section class="surface-card rounded-4 border shadow-theme-sm">
          <header class="d-flex flex-wrap align-items-center justify-content-between gap-3 border-bottom border-themed px-4 py-3 px-md-4">
            <div>
              <h3 class="fs-6 fw-semibold text-heading m-0">Usuários</h3>
              <p class="mt-1 text-muted-tx m-0" style="font-size:12px;">Clique nos cabeçalhos para ordenar</p>
            </div>
            <input id="dt-search" placeholder="Buscar..."
              class="form-control form-control-sm focus-ring border-themed text-body" style="width:12rem; background:var(--tx-border-subtle);" />
          </header>
          <div class="table-responsive p-4">
            <table class="table align-middle text-body mb-0">
              <thead class="border-bottom border-themed text-uppercase text-muted-tx" style="font-size:12px; letter-spacing:.03em;">
                <tr id="dt-head"></tr>
              </thead>
              <tbody id="dt-rows"></tbody>
            </table>
          </div>
          <footer class="d-flex flex-wrap align-items-center justify-content-between gap-3 border-top border-themed px-4 py-3 text-muted-tx" style="font-size:12px;">
            <span><span id="dt-count">0</span> registro(s)</span>
            <div class="d-flex align-items-center gap-2">
              <button id="dt-prev" class="btn btn-sm focus-ring border border-themed px-2 py-1 text-body">Anterior</button>
              <span id="dt-page" class="text-body"></span>
              <button id="dt-next" class="btn btn-sm focus-ring border border-themed px-2 py-1 text-body">Próximo</button>
            </div>
          </footer>
        </section>
      </section>

      <!-- c) Form validation  /  d) Rich text -------------------------- -->
      <div class="row g-4">
        <section class="col-12 col-xl-6 d-flex flex-column gap-3">
          <div class="d-flex flex-wrap align-items-center gap-3">
            <h2 class="fs-6 fw-semibold text-heading m-0">Formulário validado</h2>
            <span class="d-inline-flex align-items-center gap-1 rounded-pill bg-brand-subtle px-2 py-1 fw-medium text-brand" style="font-size:12px;">
              <span class="lib-tag-icon"></span> Validação nativa
            </span>
          </div>
          <section class="surface-card rounded-4 border shadow-theme-sm">
            <header class="d-flex align-items-center gap-3 border-bottom border-themed px-4 py-3 px-md-4">
              <span class="text-brand" data-icon="forms"></span>
              <div>
                <h3 class="fs-6 fw-semibold text-heading m-0">Cadastro</h3>
                <p class="mt-1 text-muted-tx m-0" style="font-size:12px;">Validação inline</p>
              </div>
            </header>
            <div class="p-4">
              <form id="contact-form" novalidate class="d-flex flex-column gap-3">
                <div>
                  <label for="f-nome" class="mb-1 d-block small fw-medium text-body">Nome completo</label>
                  <input id="f-nome" name="nome" type="text" placeholder="Seu nome"
                    class="form-control focus-ring border-themed text-body" style="height:2.5rem; background:var(--tx-border-subtle);" />
                  <p class="mt-1 d-none" style="font-size:12px; color:var(--color-error-500);" data-err="nome"></p>
                </div>
                <div>
                  <label for="f-email" class="mb-1 d-block small fw-medium text-body">E-mail</label>
                  <input id="f-email" name="email" type="email" placeholder="voce&#64;empresa.com"
                    class="form-control focus-ring border-themed text-body" style="height:2.5rem; background:var(--tx-border-subtle);" />
                  <p class="mt-1 d-none" style="font-size:12px; color:var(--color-error-500);" data-err="email"></p>
                </div>
                <div>
                  <label for="f-plano" class="mb-1 d-block small fw-medium text-body">Plano</label>
                  <select id="f-plano" name="plano"
                    class="form-select focus-ring border-themed text-body" style="height:2.5rem; background:var(--tx-border-subtle);">
                    <option value="">Selecione…</option>
                    <option value="start">Start</option>
                    <option value="pro">Pro</option>
                    <option value="enterprise">Enterprise</option>
                  </select>
                  <p class="mt-1 d-none" style="font-size:12px; color:var(--color-error-500);" data-err="plano"></p>
                </div>
                <div>
                  <label class="d-flex align-items-start gap-2 small text-body">
                    <input id="f-termos" name="termos" type="checkbox" class="form-check-input mt-1" />
                    <span>Aceito os termos de uso</span>
                  </label>
                  <p class="mt-1 d-none" style="font-size:12px; color:var(--color-error-500);" data-err="termos"></p>
                </div>
                <div id="form-success" class="d-none rounded-2 px-3 py-2 small fw-medium" style="background:rgba(18,183,106,.1); color:var(--color-success-500);"></div>
                <button type="submit"
                  class="btn btn-brand focus-ring d-inline-flex align-items-center gap-2 px-4 fw-medium align-self-start" style="height:2.5rem;">
                  <span data-icon="check" data-icon-size="16"></span> Enviar
                </button>
              </form>
            </div>
          </section>
        </section>

        <!-- d) Rich text -->
        <section class="col-12 col-xl-6 d-flex flex-column gap-3">
          <div class="d-flex flex-wrap align-items-center gap-3">
            <h2 class="fs-6 fw-semibold text-heading m-0">Editor de texto rico</h2>
            <span class="d-inline-flex align-items-center gap-1 rounded-pill bg-brand-subtle px-2 py-1 fw-medium text-brand" style="font-size:12px;">
              <span class="lib-tag-icon"></span> Quill
            </span>
          </div>
          <section class="surface-card rounded-4 border shadow-theme-sm">
            <header class="d-flex align-items-center gap-3 border-bottom border-themed px-4 py-3 px-md-4">
              <span class="text-brand" data-icon="type"></span>
              <div>
                <h3 class="fs-6 fw-semibold text-heading m-0">Conteúdo</h3>
                <p class="mt-1 text-muted-tx m-0" style="font-size:12px;">Negrito, listas, títulos e citações</p>
              </div>
            </header>
            <div class="p-4">
              <div id="editor" style="min-height:200px;"></div>
            </div>
          </section>
        </section>
      </div>

      <!-- e) Date picker  /  f) Upload --------------------------------- -->
      <div class="row g-4">
        <section class="col-12 col-xl-6 d-flex flex-column gap-3">
          <div class="d-flex flex-wrap align-items-center gap-3">
            <h2 class="fs-6 fw-semibold text-heading m-0">Seletor de data</h2>
            <span class="d-inline-flex align-items-center gap-1 rounded-pill bg-brand-subtle px-2 py-1 fw-medium text-brand" style="font-size:12px;">
              <span class="lib-tag-icon"></span> flatpickr
            </span>
          </div>
          <section class="surface-card rounded-4 border shadow-theme-sm">
            <header class="d-flex align-items-center gap-3 border-bottom border-themed px-4 py-3 px-md-4">
              <span class="text-brand" data-icon="dashboard"></span>
              <div>
                <h3 class="fs-6 fw-semibold text-heading m-0">Datas</h3>
                <p class="mt-1 text-muted-tx m-0" style="font-size:12px;">Apenas data e data + hora</p>
              </div>
            </header>
            <div class="d-flex flex-column gap-3 p-4">
              <div>
                <label for="dp-date" class="mb-1 d-block small fw-medium text-body">Data</label>
                <input id="dp-date" type="text" placeholder="Selecione a data"
                  class="form-control focus-ring border-themed text-body" style="height:2.5rem; background:var(--tx-border-subtle);" />
              </div>
              <div>
                <label for="dp-datetime" class="mb-1 d-block small fw-medium text-body">Data e hora</label>
                <input id="dp-datetime" type="text" placeholder="Selecione data e hora"
                  class="form-control focus-ring border-themed text-body" style="height:2.5rem; background:var(--tx-border-subtle);" />
              </div>
            </div>
          </section>
        </section>

        <!-- f) Upload -->
        <section class="col-12 col-xl-6 d-flex flex-column gap-3">
          <div class="d-flex flex-wrap align-items-center gap-3">
            <h2 class="fs-6 fw-semibold text-heading m-0">Upload de arquivos</h2>
            <span class="d-inline-flex align-items-center gap-1 rounded-pill bg-brand-subtle px-2 py-1 fw-medium text-brand" style="font-size:12px;">
              <span class="lib-tag-icon"></span> Drag &amp; drop nativo
            </span>
          </div>
          <section class="surface-card rounded-4 border shadow-theme-sm">
            <header class="d-flex align-items-center gap-3 border-bottom border-themed px-4 py-3 px-md-4">
              <span class="text-brand" data-icon="download"></span>
              <div>
                <h3 class="fs-6 fw-semibold text-heading m-0">Enviar arquivos</h3>
                <p class="mt-1 text-muted-tx m-0" style="font-size:12px;">Arraste e solte ou clique</p>
              </div>
            </header>
            <div class="p-4">
              <div id="dropzone"
                class="d-flex flex-column align-items-center justify-content-center gap-2 rounded-3 px-4 py-5 text-center" style="border:2px dashed var(--tx-border); cursor:pointer; transition:border-color .15s, background .15s;">
                <span class="text-muted-tx" data-icon="download" data-icon-size="28"></span>
                <p class="small fw-medium text-heading m-0">Arraste arquivos aqui ou <span class="text-brand">clique para procurar</span></p>
                <p class="text-muted-tx m-0" style="font-size:12px;">PNG, JPG ou PDF · até 5 MB cada</p>
                <input id="file-input" type="file" multiple accept="image/png,image/jpeg,application/pdf" class="d-none" />
              </div>
              <ul id="file-list" class="mt-4 d-flex flex-column gap-2 list-unstyled m-0"></ul>
            </div>
          </section>
        </section>
      </div>
    </div>
@endsection

@push('scripts')
  <!-- CDN libraries (this is the only page allowed to use CDNs) -->
  <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" />
  <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
  <link href="https://cdn.jsdelivr.net/npm/quill@2/dist/quill.snow.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/quill@2/dist/quill.js"></script>
@verbatim
  <script>
    (function () {
      /* --- Render icon placeholders (icons.js helper) ------------------ */
      document.querySelectorAll('[data-icon]').forEach((el) => {
        const size = parseInt(el.getAttribute('data-icon-size') || '20', 10);
        el.innerHTML = icon(el.getAttribute('data-icon'), { size });
      });
      document.querySelectorAll('.lib-tag-icon').forEach((el) => {
        el.innerHTML = icon('zap', { size: 12 });
      });

      /* --- Theme helpers ----------------------------------------------- */
      const BRAND = '#465fff';
      const isDark = () => document.documentElement.classList.contains('dark');
      const mutedColor = () => (isDark() ? '#98a2b3' : '#667085');
      const apexTheme = () => ({
        theme: { mode: isDark() ? 'dark' : 'light' },
        chart: { background: 'transparent', fontFamily: 'inherit', toolbar: { show: false } },
        grid: { borderColor: isDark() ? '#1d2939' : '#eaecf0' },
        tooltip: { theme: isDark() ? 'dark' : 'light' },
        legend: { labels: { colors: mutedColor() } },
      });

      /* ================================================================ */
      /* a) ApexCharts                                                    */
      /* ================================================================ */
      const charts = [];
      if (typeof ApexCharts !== 'undefined') {
        const MONTHS = ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'];
        const base = apexTheme();

        const areaEl = document.getElementById('chart-area');
        if (areaEl) {
          const c = new ApexCharts(areaEl, {
            ...base,
            chart: { ...base.chart, type: 'area', height: 320 },
            colors: [BRAND, '#12b76a'],
            series: [
              { name: 'Receita', data: [31, 40, 28, 51, 42, 62, 58, 70, 65, 82, 78, 95] },
              { name: 'Despesas', data: [22, 28, 25, 33, 30, 38, 36, 44, 41, 50, 47, 55] },
            ],
            xaxis: { categories: MONTHS, labels: { style: { colors: mutedColor() } } },
            yaxis: { labels: { style: { colors: mutedColor() } } },
            dataLabels: { enabled: false },
            stroke: { curve: 'smooth', width: 2 },
            fill: { type: 'gradient', gradient: { opacityFrom: 0.4, opacityTo: 0 } },
            legend: { ...base.legend, position: 'top' },
          });
          c.render();
          charts.push(c);
        }

        const barEl = document.getElementById('chart-bar');
        if (barEl) {
          const c = new ApexCharts(barEl, {
            ...base,
            chart: { ...base.chart, type: 'bar', height: 300 },
            colors: [BRAND],
            series: [{ name: 'Vendas', data: [44, 55, 41, 67, 22, 43, 36, 52] }],
            plotOptions: { bar: { borderRadius: 4, columnWidth: '55%' } },
            dataLabels: { enabled: false },
            xaxis: { categories: ['Pro', 'Start', 'Storage', 'Ent.', 'Treino', 'API', 'SMS', 'Extra'], labels: { style: { colors: mutedColor() } } },
            yaxis: { labels: { style: { colors: mutedColor() } } },
          });
          c.render();
          charts.push(c);
        }

        const donutEl = document.getElementById('chart-donut');
        if (donutEl) {
          const c = new ApexCharts(donutEl, {
            ...base,
            chart: { ...base.chart, type: 'donut', height: 300 },
            colors: [BRAND, '#0ba5ec', '#12b76a', '#f79009', '#98a2b3'],
            series: [42, 24, 18, 10, 6],
            labels: ['Google', 'Direto', 'Social', 'Email', 'Outros'],
            legend: { ...base.legend, position: 'bottom' },
            plotOptions: { pie: { donut: { size: '65%' } } },
            dataLabels: { enabled: false },
          });
          c.render();
          charts.push(c);
        }

        // Re-theme charts when the app toggles dark mode
        const obs = new MutationObserver(() => {
          const t = apexTheme();
          charts.forEach((c) =>
            c.updateOptions(
              {
                theme: t.theme,
                grid: t.grid,
                tooltip: t.tooltip,
                legend: { labels: { colors: mutedColor() } },
                xaxis: { labels: { style: { colors: mutedColor() } } },
                yaxis: { labels: { style: { colors: mutedColor() } } },
              },
              false,
              false,
            ),
          );
        });
        obs.observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
      }

      /* ================================================================ */
      /* b) Data table (search + sort + pagination)                       */
      /* ================================================================ */
      const USERS = [
        { nome: 'Marina Costa', email: 'marina@empresa.com', funcao: 'Administradora', status: 'Ativo', valor: 1299.9 },
        { nome: 'Lucas Pereira', email: 'lucas@empresa.com', funcao: 'Editor', status: 'Pendente', valor: 349.5 },
        { nome: 'Aline Souza', email: 'aline@empresa.com', funcao: 'Visualizador', status: 'Ativo', valor: 89.0 },
        { nome: 'Rafael Lima', email: 'rafael@empresa.com', funcao: 'Editor', status: 'Inativo', valor: 0 },
        { nome: 'Bianca Rocha', email: 'bianca@empresa.com', funcao: 'Administradora', status: 'Ativo', valor: 2499.0 },
        { nome: 'Diego Martins', email: 'diego@empresa.com', funcao: 'Visualizador', status: 'Pendente', valor: 159.9 },
      ];
      const COLS = [
        { key: 'nome', label: 'Nome' },
        { key: 'email', label: 'E-mail' },
        { key: 'funcao', label: 'Função' },
        { key: 'status', label: 'Status' },
        { key: 'valor', label: 'Valor' },
      ];
      const PAGE_SIZE = 5;
      const brl = new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' });
      function statusStyle(s) {
        if (s === 'Ativo') return 'background:rgba(18,183,106,.1); color:var(--color-success-500)';
        if (s === 'Pendente') return 'background:rgba(247,144,9,.1); color:var(--color-warning-500)';
        return 'background:rgba(240,68,56,.1); color:var(--color-error-500)';
      }

      let sortKey = 'nome';
      let sortDir = 1;
      let page = 1;
      const headEl = document.getElementById('dt-head');
      const rowsEl = document.getElementById('dt-rows');
      const searchEl = document.getElementById('dt-search');

      function renderHead() {
        headEl.innerHTML = COLS.map((c) => {
          const arrow = sortKey === c.key ? (sortDir === 1 ? ' ▲' : ' ▼') : '';
          return `<th data-sort="${c.key}" class="fw-medium border-0 user-select-none" style="cursor:pointer;">${c.label}${arrow}</th>`;
        }).join('');
        headEl.querySelectorAll('[data-sort]').forEach((th) => {
          th.addEventListener('click', () => {
            const k = th.getAttribute('data-sort');
            if (sortKey === k) sortDir *= -1;
            else { sortKey = k; sortDir = 1; }
            page = 1;
            render();
          });
        });
      }

      function renderTable() {
        const q = (searchEl.value || '').toLowerCase();
        let data = USERS.filter((u) =>
          !q || u.nome.toLowerCase().includes(q) || u.email.toLowerCase().includes(q) || u.funcao.toLowerCase().includes(q),
        );
        data = data.slice().sort((a, b) => {
          let av = a[sortKey], bv = b[sortKey];
          if (typeof av === 'string') { av = av.toLowerCase(); bv = bv.toLowerCase(); }
          if (av < bv) return -1 * sortDir;
          if (av > bv) return 1 * sortDir;
          return 0;
        });

        const total = data.length;
        const pages = Math.max(1, Math.ceil(total / PAGE_SIZE));
        if (page > pages) page = pages;
        const slice = data.slice((page - 1) * PAGE_SIZE, page * PAGE_SIZE);

        rowsEl.innerHTML = slice.length
          ? slice.map((u) => `
            <tr class="text-body">
              <td class="fw-medium text-heading">${u.nome}</td>
              <td class="text-muted-tx">${u.email}</td>
              <td>${u.funcao}</td>
              <td><span class="d-inline-flex rounded-pill px-2 py-1 fw-medium" style="font-size:12px; ${statusStyle(u.status)}">${u.status}</span></td>
              <td class="fw-medium text-heading">${brl.format(u.valor)}</td>
            </tr>`).join('')
          : '<tr><td colspan="5" class="py-5 text-center small text-muted-tx">Nenhum registro encontrado.</td></tr>';

        document.getElementById('dt-count').textContent = total;
        document.getElementById('dt-page').textContent = `${page} / ${pages}`;
        document.getElementById('dt-prev').disabled = page <= 1;
        document.getElementById('dt-next').disabled = page >= pages;
      }

      function render() { renderHead(); renderTable(); }

      searchEl.addEventListener('input', () => { page = 1; render(); });
      document.getElementById('dt-prev').addEventListener('click', () => { if (page > 1) { page--; render(); } });
      document.getElementById('dt-next').addEventListener('click', () => { page++; render(); });
      render();

      /* ================================================================ */
      /* c) Form validation                                               */
      /* ================================================================ */
      const form = document.getElementById('contact-form');
      function showErr(name, msg) {
        const p = form.querySelector(`[data-err="${name}"]`);
        if (!p) return;
        if (msg) { p.textContent = msg; p.classList.remove('d-none'); }
        else { p.textContent = ''; p.classList.add('d-none'); }
      }
      form.addEventListener('submit', (e) => {
        e.preventDefault();
        const nome = form.nome.value.trim();
        const email = form.email.value.trim();
        const plano = form.plano.value;
        const termos = form.termos.checked;
        let ok = true;

        if (nome.length < 3) { showErr('nome', 'Mínimo de 3 caracteres'); ok = false; } else showErr('nome', '');
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) { showErr('email', 'E-mail inválido'); ok = false; } else showErr('email', '');
        if (!plano) { showErr('plano', 'Selecione um plano'); ok = false; } else showErr('plano', '');
        if (!termos) { showErr('termos', 'É preciso aceitar os termos'); ok = false; } else showErr('termos', '');

        const success = document.getElementById('form-success');
        if (ok) {
          success.textContent = `Formulário enviado com sucesso para ${nome}!`;
          success.classList.remove('d-none');
          form.reset();
        } else {
          success.classList.add('d-none');
        }
      });

      /* ================================================================ */
      /* d) Rich text (Quill)                                             */
      /* ================================================================ */
      if (typeof Quill !== 'undefined') {
        new Quill('#editor', {
          theme: 'snow',
          placeholder: 'Comece a escrever o seu conteúdo aqui…',
          modules: {
            toolbar: [
              [{ header: [1, 2, 3, false] }],
              ['bold', 'italic', 'underline'],
              [{ list: 'ordered' }, { list: 'bullet' }],
              ['blockquote', 'link'],
              ['clean'],
            ],
          },
        });
      }

      /* ================================================================ */
      /* e) Date picker (flatpickr)                                       */
      /* ================================================================ */
      if (typeof flatpickr !== 'undefined') {
        flatpickr('#dp-date', { dateFormat: 'd/m/Y', defaultDate: new Date() });
        flatpickr('#dp-datetime', { enableTime: true, dateFormat: 'd/m/Y H:i', time_24hr: true, defaultDate: new Date() });
      }

      /* ================================================================ */
      /* f) Upload (native drag & drop)                                   */
      /* ================================================================ */
      const dropzone = document.getElementById('dropzone');
      const fileInput = document.getElementById('file-input');
      const fileList = document.getElementById('file-list');
      let files = [];

      function fmtSize(bytes) {
        if (bytes < 1024) return bytes + ' B';
        if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
        return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
      }
      function renderFiles() {
        fileList.innerHTML = files.map((f, i) => `
          <li class="d-flex align-items-center justify-content-between gap-3 rounded-2 border border-themed px-3 py-2 small">
            <span class="d-flex align-items-center gap-2" style="min-width:0;">
              <span class="text-brand">${icon('package', { size: 16 })}</span>
              <span class="text-truncate text-body">${f.name}</span>
            </span>
            <span class="d-flex flex-shrink-0 align-items-center gap-3">
              <span class="text-muted-tx" style="font-size:12px;">${fmtSize(f.size)}</span>
              <button type="button" data-rm="${i}" class="btn btn-sm p-1 text-muted-tx">${icon('x', { size: 14 })}</button>
            </span>
          </li>`).join('');
        fileList.querySelectorAll('[data-rm]').forEach((b) => {
          b.addEventListener('click', () => {
            files.splice(parseInt(b.getAttribute('data-rm'), 10), 1);
            renderFiles();
          });
        });
      }
      function addFiles(list) {
        Array.from(list).forEach((f) => files.push(f));
        renderFiles();
      }

      function setDrag(on) {
        dropzone.style.borderColor = on ? 'var(--color-brand-300)' : 'var(--tx-border)';
        dropzone.style.background = on ? 'rgba(70,95,255,.06)' : '';
      }

      dropzone.addEventListener('click', () => fileInput.click());
      fileInput.addEventListener('change', () => { addFiles(fileInput.files); fileInput.value = ''; });
      ['dragenter', 'dragover'].forEach((ev) =>
        dropzone.addEventListener(ev, (e) => {
          e.preventDefault();
          setDrag(true);
        }),
      );
      ['dragleave', 'drop'].forEach((ev) =>
        dropzone.addEventListener(ev, (e) => {
          e.preventDefault();
          setDrag(false);
        }),
      );
      dropzone.addEventListener('drop', (e) => {
        if (e.dataTransfer && e.dataTransfer.files) addFiles(e.dataTransfer.files);
      });
    })();
  </script>
@endverbatim
@endpush
