@extends('layouts.app', ['pageTitle' => 'Cobrança'])

@section('content')
    <div class="d-flex flex-column gap-4">
      <div>
        <h1 class="fw-bold text-heading" style="font-size:30px;">Cobrança</h1>
        <p class="mt-1 small text-muted-tx">Gerencie seu plano, forma de pagamento e histórico de faturas.</p>
      </div>

      <!-- Plan + payment method -->
      <div class="row g-4">
        <section class="col-12 col-lg-8">
          <div class="surface-card rounded-4 border shadow-theme-sm h-100">
            <header class="d-flex align-items-center gap-3 border-bottom border-themed px-4 py-3 px-md-4">
              <span class="d-flex align-items-center justify-content-center rounded-2 bg-brand-subtle text-brand" style="height:2.25rem; width:2.25rem;" data-icon="rocket" data-size="18"></span>
              <div>
                <h3 class="fs-6 fw-semibold text-heading m-0">Plano atual</h3>
                <p class="mt-1 text-muted-tx m-0" style="font-size:12px;">Detalhes da sua assinatura</p>
              </div>
            </header>
            <div class="p-4">
              <div class="d-flex flex-column gap-4 flex-sm-row align-items-sm-start justify-content-sm-between">
                <div>
                  <div class="d-flex align-items-center gap-2">
                    <h3 class="fs-4 fw-bold text-heading m-0">Plano Pro</h3>
                    <span class="rounded-pill bg-brand-subtle px-2 py-1 fw-semibold text-brand" style="font-size:12px;">Ativo</span>
                  </div>
                  <p class="mt-2 d-flex align-items-baseline gap-1 m-0">
                    <span class="small text-muted-tx">R$</span>
                    <span class="fs-2 fw-bold text-heading">129</span>
                    <span class="small text-muted-tx">/mês</span>
                  </p>
                  <p class="mt-2 d-flex align-items-center gap-2 small text-muted-tx m-0">
                    <span class="text-brand" data-icon="info" data-size="16"></span>
                    Renova em <span class="fw-medium text-body">28/06/2026</span>
                  </p>
                </div>
                <div class="d-flex flex-column gap-2 align-items-sm-end">
                  <button type="button" data-toast="Upgrade de plano iniciado!" class="btn btn-brand d-inline-flex align-items-center justify-content-center gap-2 px-4 fw-medium" style="height:2.5rem;">
                    <span data-icon="trending-up" data-size="16"></span> Fazer upgrade
                  </button>
                  <button type="button" data-toast="Abrindo gerenciamento do plano..." class="btn btn-light border border-themed d-inline-flex align-items-center justify-content-center gap-2 px-4 fw-medium text-body" style="height:2.5rem;">
                    <span data-icon="settings" data-size="16"></span> Gerenciar
                  </button>
                </div>
              </div>

              <div class="mt-4 row g-4 border-top border-themed pt-4">
                <div class="col-6 col-sm-4">
                  <p class="text-uppercase text-muted-tx m-0" style="font-size:12px; letter-spacing:.05em;">Usuários</p>
                  <p class="mt-1 small fw-semibold text-heading m-0">12 / 15</p>
                </div>
                <div class="col-6 col-sm-4">
                  <p class="text-uppercase text-muted-tx m-0" style="font-size:12px; letter-spacing:.05em;">Armazenamento</p>
                  <p class="mt-1 small fw-semibold text-heading m-0">68 / 100 GB</p>
                </div>
                <div class="col-6 col-sm-4">
                  <p class="text-uppercase text-muted-tx m-0" style="font-size:12px; letter-spacing:.05em;">Próx. cobrança</p>
                  <p class="mt-1 small fw-semibold text-heading m-0">R$ 129,00</p>
                </div>
              </div>
            </div>
          </div>
        </section>

        <section class="col-12 col-lg-4">
          <div class="surface-card rounded-4 border shadow-theme-sm h-100">
            <header class="d-flex align-items-center gap-3 border-bottom border-themed px-4 py-3 px-md-4">
              <span class="d-flex align-items-center justify-content-center rounded-2 bg-brand-subtle text-brand" style="height:2.25rem; width:2.25rem;" data-icon="dollar" data-size="18"></span>
              <div>
                <h3 class="fs-6 fw-semibold text-heading m-0">Forma de pagamento</h3>
                <p class="mt-1 text-muted-tx m-0" style="font-size:12px;">Cartão principal</p>
              </div>
            </header>
            <div class="p-4">
              <div class="position-relative overflow-hidden rounded-4 p-4 text-white shadow-theme-md" style="background:linear-gradient(135deg,var(--color-brand-600),var(--color-brand-700));">
                <div class="position-absolute rounded-circle" style="right:-2rem; top:-2rem; height:7rem; width:7rem; background:rgba(255,255,255,.1);"></div>
                <div class="position-absolute rounded-circle" style="bottom:-2.5rem; left:-1.5rem; height:7rem; width:7rem; background:rgba(255,255,255,.05);"></div>
                <div class="position-relative d-flex align-items-center justify-content-between">
                  <span class="small fw-medium" style="opacity:.9;">Acme Tecnologia</span>
                  <span style="opacity:.9;" data-icon="dollar" data-size="20"></span>
                </div>
                <div class="position-relative mt-4 d-flex align-items-center justify-content-center rounded-2" style="height:1.75rem; width:2.75rem; background:rgba(255,255,255,.25);">
                  <div class="rounded-1" style="height:1rem; width:1.75rem; background:rgba(255,255,255,.4);"></div>
                </div>
                <p class="position-relative mt-3 font-monospace fs-5" style="letter-spacing:.2em;">•••• •••• •••• 4242</p>
                <div class="position-relative mt-3 d-flex align-items-end justify-content-between">
                  <div>
                    <p class="text-uppercase m-0" style="font-size:10px; opacity:.7;">Titular</p>
                    <p class="small fw-medium m-0">Marina Costa</p>
                  </div>
                  <div class="text-end">
                    <p class="text-uppercase m-0" style="font-size:10px; opacity:.7;">Validade</p>
                    <p class="small fw-medium m-0">09/28</p>
                  </div>
                </div>
              </div>

              <button type="button" data-toast="Atualização da forma de pagamento iniciada!" class="btn btn-light border border-themed mt-3 d-inline-flex w-100 align-items-center justify-content-center gap-2 fw-medium text-body" style="height:2.5rem;">
                <span data-icon="edit" data-size="16"></span> Atualizar
              </button>
            </div>
          </div>
        </section>
      </div>

      <!-- Usage stats -->
      <div id="stats" class="row g-4"></div>

      <!-- Billing history -->
      <section class="surface-card rounded-4 border shadow-theme-sm">
        <header class="d-flex align-items-center gap-3 border-bottom border-themed px-4 py-3 px-md-4">
          <span class="d-flex align-items-center justify-content-center rounded-2 bg-brand-subtle text-brand" style="height:2.25rem; width:2.25rem;" data-icon="tables" data-size="18"></span>
          <div>
            <h3 class="fs-6 fw-semibold text-heading m-0">Histórico de cobrança</h3>
            <p class="mt-1 text-muted-tx m-0" style="font-size:12px;">Faturas e pagamentos recentes</p>
          </div>
        </header>
        <div class="table-responsive p-4">
          <table class="table align-middle text-body mb-0">
            <thead class="border-bottom border-themed text-uppercase text-muted-tx" style="font-size:12px; letter-spacing:.03em;">
              <tr>
                <th class="fw-medium border-0">Data</th>
                <th class="fw-medium border-0">Descrição</th>
                <th class="fw-medium border-0">Valor</th>
                <th class="fw-medium border-0">Status</th>
                <th class="fw-medium border-0 text-end">Fatura</th>
              </tr>
            </thead>
            <tbody id="history"></tbody>
          </table>
        </div>
      </section>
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

    // Render inline icons declared via data-icon
    document.querySelectorAll('[data-icon]').forEach((el) => {
      el.innerHTML = icon(el.dataset.icon, { size: Number(el.dataset.size) || 20 });
    });

    // Stats row
    const STATS = [
      { title: 'Gasto este mês', value: 'R$ 1.752,90', icon: 'dollar', accent: 'brand', trend: 'up', trendValue: '6,2%' },
      { title: 'Faturas pagas', value: '18', icon: 'check', accent: 'success', trend: 'up', trendValue: '2' },
      { title: 'Pendente', value: 'R$ 1.752,90', icon: 'tag', accent: 'warning' },
      { title: 'Créditos', value: 'R$ 90,00', icon: 'trending-up', accent: 'info', trend: 'up', trendValue: '100%' },
    ];
    const ACCENT_BG = { brand: 'rgba(70,95,255,.1)', success: 'rgba(18,183,106,.1)', warning: 'rgba(247,144,9,.1)', error: 'rgba(240,68,56,.1)', info: 'rgba(11,165,236,.1)' };
    const ACCENT_COL = { brand: 'var(--color-brand-500)', success: 'var(--color-success-500)', warning: 'var(--color-warning-500)', error: 'var(--color-error-500)', info: 'var(--color-blue-light-500)' };
    document.getElementById('stats').innerHTML = STATS.map((s) => `
      <div class="col-12 col-sm-6 col-xl-3">
        <div class="surface-card rounded-4 border p-4 shadow-theme-sm h-100">
          <div class="d-flex align-items-center justify-content-between">
            <span class="d-flex align-items-center justify-content-center rounded-3" style="height:2.75rem; width:2.75rem; background:${ACCENT_BG[s.accent] || ACCENT_BG.brand}; color:${ACCENT_COL[s.accent] || ACCENT_COL.brand}">${icon(s.icon, { size: 20 })}</span>
            ${s.trend ? `<span class="d-inline-flex align-items-center gap-1 rounded-pill px-2 py-1 fw-medium" style="font-size:12px; background:rgba(18,183,106,.1); color:var(--color-success-500);">${icon('trending-up', { size: 13 })} ${s.trendValue}</span>` : ''}
          </div>
          <p class="mt-3 small text-muted-tx m-0">${s.title}</p>
          <p class="mt-1 fs-5 fw-bold text-heading m-0">${s.value}</p>
        </div>
      </div>`).join('');

    // Billing history
    const HISTORY = [
      { id: '2026-0042', date: '28/05/2026', desc: 'Plano Pro — assinatura anual', amount: '1.752,90', status: 'Pendente' },
      { id: '2026-0031', date: '28/04/2026', desc: 'Usuários adicionais (5 assentos)', amount: '145,00', status: 'Pago' },
      { id: '2026-0024', date: '28/03/2026', desc: 'Plano Pro — mensalidade', amount: '129,00', status: 'Pago' },
      { id: '2026-0018', date: '28/02/2026', desc: 'Armazenamento extra (250 GB)', amount: '98,00', status: 'Pago' },
      { id: '2026-0009', date: '28/01/2026', desc: 'Plano Pro — mensalidade', amount: '129,00', status: 'Pago' },
      { id: '2025-0312', date: '28/12/2025', desc: 'Plano Start — mensalidade', amount: '79,00', status: 'Reembolsado' },
    ];
    function statusStyle(status) {
      if (status === 'Pago') return 'background:rgba(18,183,106,.1); color:var(--color-success-500)';
      if (status === 'Pendente') return 'background:rgba(247,144,9,.1); color:var(--color-warning-500)';
      return 'background:rgba(240,68,56,.1); color:var(--color-error-500)';
    }
    document.getElementById('history').innerHTML = HISTORY.map((row) => `
      <tr class="text-body">
        <td class="text-muted-tx">${row.date}</td>
        <td class="fw-medium text-heading">${row.desc}</td>
        <td>R$ ${row.amount}</td>
        <td><span class="d-inline-flex rounded-pill px-2 py-1 fw-medium" style="font-size:12px; ${statusStyle(row.status)}">${row.status}</span></td>
        <td>
          <div class="d-flex justify-content-end">
            <button type="button" data-invoice="${row.id}" class="btn btn-sm d-inline-flex align-items-center gap-1 px-2 py-1 fw-medium text-brand" style="font-size:12px;">
              ${icon('download', { size: 14 })} #${row.id}
            </button>
          </div>
        </td>
      </tr>`).join('');

    document.querySelectorAll('[data-toast]').forEach((b) => b.addEventListener('click', () => toast(b.dataset.toast)));
    document.querySelectorAll('[data-invoice]').forEach((b) => b.addEventListener('click', () => toast(`Baixando fatura #${b.dataset.invoice}...`)));
  </script>
@endverbatim
@endpush
