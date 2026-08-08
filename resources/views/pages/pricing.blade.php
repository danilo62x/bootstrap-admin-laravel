@extends('layouts.app')

@section('content')
    <div class="d-flex flex-column gap-5">
      <div class="text-center">
        <h1 class="fw-bold text-heading" style="font-size:36px;">Planos &amp; Preços</h1>
        <p class="mx-auto mt-3 text-muted-tx fs-6" style="max-width:42rem;">Escolha o plano ideal para sua empresa. Sem taxas ocultas.</p>
        <div class="surface-card mt-4 d-inline-flex align-items-center gap-3 rounded-pill border border-themed p-1">
          <button id="toggle-monthly" class="btn btn-brand rounded-pill px-4 py-1 small fw-medium">Mensal</button>
          <button id="toggle-annual" class="btn d-flex align-items-center gap-2 rounded-pill px-4 py-1 small fw-medium text-body">
            Anual
            <span class="rounded-pill px-2 fw-bold" style="font-size:10px; background:rgba(18,183,106,.15); color:var(--color-success-500);">-20%</span>
          </button>
        </div>
      </div>
      <div id="plans-grid" class="row g-4"></div>
    </div>
@endsection

@push('scripts')
@verbatim
  <script>
    let annual = false;
    const PLANS = [
      { name: 'Start', desc: 'Ideal para começar', icon: 'zap', color: '#0ba5ec', m: 49, a: 39, cta: 'Começar grátis', featured: false,
        features: [['Até 3 usuários', 1], ['5 GB de armazenamento', 1], ['Suporte por email', 1], ['API access', 0]] },
      { name: 'Pro', desc: 'Para times em crescimento', icon: 'rocket', color: '#465fff', m: 129, a: 103, cta: 'Assinar Pro', featured: true,
        features: [['Até 15 usuários', 1], ['100 GB de armazenamento', 1], ['Suporte prioritário', 1], ['API access completo', 1]] },
      { name: 'Enterprise', desc: 'Para grandes organizações', icon: 'shield', color: '#7c3aed', m: 399, a: 319, cta: 'Falar com vendas', featured: false,
        features: [['Usuários ilimitados', 1], ['Armazenamento ilimitado', 1], ['Suporte dedicado 24/7', 1], ['SLA 99,99%', 1]] },
    ];

    function render() {
      document.getElementById('plans-grid').innerHTML = PLANS.map((p) => `
        <div class="col-12 col-md-6 col-xl-4">
          <div class="surface-card position-relative d-flex flex-column rounded-4 border p-4 h-100 ${p.featured ? 'shadow-theme-lg' : 'border-themed shadow-theme-sm'}" style="${p.featured ? 'border-color:var(--color-brand-500); box-shadow:0 0 0 1px rgba(70,95,255,.3), var(--shadow-theme-lg);' : ''}">
            ${p.featured ? '<div class="position-absolute start-50 translate-middle-x rounded-pill bg-brand px-3 py-1 fw-bold text-uppercase text-white" style="top:-.75rem; font-size:10px; letter-spacing:.05em;">Mais popular</div>' : ''}
            <div class="d-flex align-items-center justify-content-center rounded-3" style="height:3rem; width:3rem; background:${p.color}22; color:${p.color}">${icon(p.icon, { size: 22 })}</div>
            <h3 class="mt-3 fs-4 fw-bold text-heading">${p.name}</h3>
            <p class="mt-1 small text-muted-tx">${p.desc}</p>
            <div class="mt-4 d-flex align-items-baseline gap-1">
              <span class="small text-muted-tx">R$</span>
              <span class="fw-bold text-heading" style="font-size:2.25rem;">${annual ? p.a : p.m}</span>
              <span class="small text-muted-tx">/mês</span>
            </div>
            <p class="mt-1 text-muted-tx" style="font-size:12px;">${annual ? 'Cobrado anualmente' : 'Pagamento mensal'}</p>
            <button class="btn mt-4 d-inline-flex w-100 align-items-center justify-content-center gap-2 fw-medium ${p.featured ? 'btn-brand' : 'btn-light border border-themed text-body'}" style="height:2.75rem;">${p.cta}</button>
            <ul class="mt-4 d-flex flex-column gap-3 border-top border-themed pt-4 list-unstyled m-0">
              ${p.features.map(([t, inc]) => `<li class="d-flex align-items-start gap-3 small"><span style="color:${inc ? 'var(--color-success-500)' : '#d0d5dd'}">${icon(inc ? 'check' : 'x', { size: 16, strokeWidth: 2.5 })}</span><span class="${inc ? 'text-body' : 'text-muted-tx text-decoration-line-through'}">${t}</span></li>`).join('')}
            </ul>
          </div>
        </div>`).join('');
    }

    const ANNUAL_LABEL = 'Anual <span class="rounded-pill px-2 fw-bold" style="font-size:10px; background:rgba(18,183,106,.15); color:var(--color-success-500);">-20%</span>';

    document.getElementById('toggle-monthly').addEventListener('click', () => {
      annual = false;
      document.getElementById('toggle-monthly').className = 'btn btn-brand rounded-pill px-4 py-1 small fw-medium';
      document.getElementById('toggle-annual').className = 'btn d-flex align-items-center gap-2 rounded-pill px-4 py-1 small fw-medium text-body';
      document.getElementById('toggle-annual').innerHTML = ANNUAL_LABEL;
      render();
    });
    document.getElementById('toggle-annual').addEventListener('click', () => {
      annual = true;
      document.getElementById('toggle-annual').className = 'btn btn-brand d-flex align-items-center gap-2 rounded-pill px-4 py-1 small fw-medium';
      document.getElementById('toggle-annual').innerHTML = ANNUAL_LABEL;
      document.getElementById('toggle-monthly').className = 'btn rounded-pill px-4 py-1 small fw-medium text-body';
      render();
    });
    render();
  </script>
@endverbatim
@endpush
