@extends('layouts.app')

@section('content')
    <div class="d-flex flex-column gap-4">
      <div class="d-flex flex-column gap-3 flex-sm-row align-items-sm-end justify-content-sm-between">
        <div>
          <h1 class="fw-bold text-heading" style="font-size:30px;">Dashboard</h1>
          <p class="mt-1 small text-muted-tx">Visão geral do desempenho dos últimos 30 dias.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
          <select class="form-select surface-card border-themed text-body" style="height:2.5rem; width:auto;">
            <option>Últimos 30 dias</option>
            <option>Últimos 7 dias</option>
            <option>Este mês</option>
          </select>
          <button class="btn btn-brand d-inline-flex align-items-center gap-2 px-4 fw-medium" style="height:2.5rem;">Novo relatório</button>
        </div>
      </div>

      <!-- Stats -->
      <div id="stats-grid" class="row g-4"></div>

      <!-- Revenue + Traffic -->
      <div class="row g-4">
        <section class="col-12 col-xl-8">
          <div class="surface-card rounded-4 border shadow-theme-sm h-100">
            <header class="border-bottom border-themed px-4 py-3 px-md-4">
              <h3 class="fs-6 fw-semibold text-heading m-0">Receita mensal</h3>
              <p class="mt-1 text-muted-tx m-0" style="font-size:12px;">Comparativo do trimestre</p>
            </header>
            <div id="revenue-list" class="d-flex flex-column gap-4 p-4"></div>
          </div>
        </section>

        <section class="col-12 col-xl-4">
          <div class="surface-card rounded-4 border shadow-theme-sm h-100">
            <header class="border-bottom border-themed px-4 py-3 px-md-4">
              <h3 class="fs-6 fw-semibold text-heading m-0">Origens de tráfego</h3>
              <p class="mt-1 text-muted-tx m-0" style="font-size:12px;">Top 5 canais</p>
            </header>
            <ul id="traffic-list" class="d-flex flex-column gap-4 p-4 list-unstyled m-0"></ul>
          </div>
        </section>
      </div>

      <!-- Recent activity -->
      <section class="surface-card rounded-4 border shadow-theme-sm">
        <header class="border-bottom border-themed px-4 py-3 px-md-4">
          <h3 class="fs-6 fw-semibold text-heading m-0">Atividade recente</h3>
          <p class="mt-1 text-muted-tx m-0" style="font-size:12px;">Últimas transações registradas</p>
        </header>
        <div class="table-responsive p-4">
          <table class="table align-middle text-body mb-0">
            <thead class="border-bottom border-themed text-uppercase text-muted-tx" style="font-size:12px; letter-spacing:.03em;">
              <tr>
                <th class="fw-medium border-0">Cliente</th>
                <th class="fw-medium border-0">Produto</th>
                <th class="fw-medium border-0">Valor</th>
                <th class="fw-medium border-0">Status</th>
                <th class="fw-medium border-0">Data</th>
              </tr>
            </thead>
            <tbody id="activity-rows"></tbody>
          </table>
        </div>
      </section>
    </div>
@endsection

@push('scripts')
@verbatim
  <script>
    const STATS = [
      { title: 'Clientes', value: '3.782', icon: 'users', accent: 'brand', trend: 'up', delta: '11,01%' },
      { title: 'Pedidos', value: '5.359', icon: 'shopping-bag', accent: 'success', trend: 'up', delta: '9,05%' },
      { title: 'Receita', value: 'R$ 89.450', icon: 'dollar', accent: 'warning', trend: 'down', delta: '2,3%' },
      { title: 'Produtos', value: '1.245', icon: 'package', accent: 'info', trend: 'up', delta: '4,8%' },
    ];
    const ACCENT_BG = { brand: 'rgba(70,95,255,.1)', success: 'rgba(18,183,106,.1)', warning: 'rgba(247,144,9,.1)', error: 'rgba(240,68,56,.1)', info: 'rgba(11,165,236,.1)' };
    const ACCENT_COL = { brand: 'var(--color-brand-500)', success: 'var(--color-success-500)', warning: 'var(--color-warning-500)', error: 'var(--color-error-500)', info: 'var(--color-blue-light-500)' };

    document.getElementById('stats-grid').innerHTML = STATS.map((s) => `
      <div class="col-12 col-sm-6 col-xl-3">
        <div class="surface-card rounded-4 border p-4 shadow-theme-sm h-100">
          <div class="d-flex align-items-center justify-content-center rounded-3" style="height:3rem; width:3rem; background:${ACCENT_BG[s.accent]}">
            <span style="color:${ACCENT_COL[s.accent]}">${icon(s.icon, { size: 22 })}</span>
          </div>
          <div class="mt-4 d-flex align-items-end justify-content-between">
            <div>
              <span class="small text-muted-tx">${s.title}</span>
              <h4 class="mt-2 fw-bold text-heading" style="font-size:30px;">${s.value}</h4>
            </div>
            <span class="d-inline-flex align-items-center gap-1 rounded-pill px-2 py-1 fw-medium" style="font-size:12px; background:${s.trend === 'up' ? 'rgba(18,183,106,.1)' : 'rgba(240,68,56,.1)'}; color:${s.trend === 'up' ? 'var(--color-success-500)' : 'var(--color-error-500)'}">
              ${icon(s.trend === 'up' ? 'arrow-up' : 'arrow-down', { size: 12, strokeWidth: 2.5 })} ${s.delta}
            </span>
          </div>
        </div>
      </div>`).join('');

    const REVENUE = [
      { label: 'Jan', value: 60, amount: '24.580' },
      { label: 'Fev', value: 75, amount: '32.910' },
      { label: 'Mar', value: 45, amount: '18.430' },
      { label: 'Abr', value: 88, amount: '41.220' },
      { label: 'Mai', value: 92, amount: '47.890' },
      { label: 'Jun', value: 70, amount: '29.110' },
    ];
    document.getElementById('revenue-list').innerHTML = REVENUE.map((r) => `
      <div class="d-flex align-items-center gap-4">
        <span class="fw-medium text-muted-tx" style="width:3rem; font-size:12px;">${r.label}</span>
        <div class="d-flex flex-fill overflow-hidden rounded-pill" style="height:.75rem; background:var(--tx-border-subtle)">
          <div class="bg-brand" style="width: ${r.value}%"></div>
        </div>
        <span class="text-end fw-medium text-heading" style="width:5rem;">R$ ${r.amount}</span>
      </div>`).join('');

    const TRAFFIC = [
      { label: 'Google', visitors: '12.450', delta: '+8,4%', col: 'var(--color-brand-500)' },
      { label: 'Direto', visitors: '8.210', delta: '+3,1%', col: 'var(--color-success-500)' },
      { label: 'Instagram', visitors: '4.870', delta: '+15,2%', col: 'var(--color-warning-500)' },
      { label: 'YouTube', visitors: '2.150', delta: '-1,8%', col: 'var(--color-error-500)' },
      { label: 'Email', visitors: '1.320', delta: '+0,9%', col: 'var(--color-blue-light-500)' },
    ];
    document.getElementById('traffic-list').innerHTML = TRAFFIC.map((s) => `
      <li class="d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-3">
          <span class="d-flex align-items-center justify-content-center rounded-2 fw-bold" style="height:2.25rem; width:2.25rem; font-size:12px; background:${s.col}1f; color:${s.col}">${s.label.charAt(0)}</span>
          <div>
            <p class="small fw-medium text-heading m-0">${s.label}</p>
            <p class="text-muted-tx m-0" style="font-size:12px;">${s.visitors} visitantes</p>
          </div>
        </div>
        <span class="fw-semibold" style="font-size:12px; color:${s.delta.startsWith('-') ? 'var(--color-error-500)' : 'var(--color-success-500)'}">${s.delta}</span>
      </li>`).join('');

    const ACTIVITY = [
      { name: 'Marina Costa', initials: 'MC', product: 'Plano Pro', amount: '299,00', status: 'Pago', date: 'Hoje, 09:42' },
      { name: 'Lucas Pereira', initials: 'LP', product: 'Plano Start', amount: '79,00', status: 'Pendente', date: 'Ontem, 18:11' },
      { name: 'Aline Souza', initials: 'AS', product: 'Plano Pro', amount: '299,00', status: 'Pago', date: 'Ontem, 14:25' },
      { name: 'Rafael Lima', initials: 'RL', product: 'Plano Enterprise', amount: '1.290,00', status: 'Recusado', date: '23 mai' },
      { name: 'Bianca Rocha', initials: 'BR', product: 'Plano Start', amount: '79,00', status: 'Pago', date: '22 mai' },
    ];
    function statusStyle(s) {
      if (s === 'Pago') return 'background:rgba(18,183,106,.1); color:var(--color-success-500)';
      if (s === 'Pendente') return 'background:rgba(247,144,9,.1); color:var(--color-warning-500)';
      return 'background:rgba(240,68,56,.1); color:var(--color-error-500)';
    }
    document.getElementById('activity-rows').innerHTML = ACTIVITY.map((r) => `
      <tr class="text-body">
        <td>
          <div class="d-flex align-items-center gap-3">
            <span class="d-flex align-items-center justify-content-center rounded-circle fw-semibold" style="height:2rem; width:2rem; font-size:12px; background:rgba(70,95,255,.1); color:var(--color-brand-500)">${r.initials}</span>
            <span class="text-heading">${r.name}</span>
          </div>
        </td>
        <td>${r.product}</td>
        <td class="fw-medium text-heading">R$ ${r.amount}</td>
        <td><span class="d-inline-flex rounded-pill px-2 py-1 fw-medium" style="font-size:12px; ${statusStyle(r.status)}">${r.status}</span></td>
        <td class="text-muted-tx">${r.date}</td>
      </tr>`).join('');
  </script>
@endverbatim
@endpush
