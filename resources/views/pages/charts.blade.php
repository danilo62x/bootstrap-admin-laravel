@extends('layouts.app')

@section('content')
    <div class="d-flex flex-column gap-4">
      <div>
        <h1 class="fw-bold text-heading" style="font-size:30px;">Gráficos & Analytics</h1>
        <p class="mt-1 small text-muted-tx">Visualizações SVG puras, leves e sem dependências.</p>
      </div>

      <div id="spark-grid" class="row g-4"></div>

      <section class="surface-card rounded-4 border shadow-theme-sm">
        <header class="border-bottom border-themed px-4 py-3 px-md-4">
          <h3 class="fs-6 fw-semibold text-heading m-0">Receita mensal 2026</h3>
          <p class="mt-1 text-muted-tx m-0" style="font-size:12px;">Comparativo trimestral</p>
        </header>
        <div id="bar-chart" class="overflow-x-auto p-4"></div>
      </section>

      <section class="surface-card rounded-4 border shadow-theme-sm">
        <header class="border-bottom border-themed px-4 py-3 px-md-4"><h3 class="fs-6 fw-semibold text-heading m-0">Funil de conversão</h3></header>
        <div id="funnel" class="d-flex flex-column gap-3 p-4"></div>
      </section>
    </div>
@endsection

@push('scripts')
@verbatim
  <script>
    function buildSpark(values) {
      const w = 64, h = 36;
      const max = Math.max(...values), min = Math.min(...values), range = max - min || 1;
      const stepX = w / (values.length - 1);
      const pts = values.map((v, i) => ({ x: i * stepX, y: h - 4 - ((v - min) / range) * (h - 8) }));
      const linePath = pts.map((p, i) => `${i === 0 ? 'M' : 'L'} ${p.x} ${p.y}`).join(' ');
      return { linePath, areaPath: `${linePath} L ${w} ${h} L 0 ${h} Z` };
    }
    const SPARKS = [
      { key: 'rev', icon: 'dollar', label: 'Receita', value: 'R$ 128k', delta: '12,4%', up: true, color: '#465fff', ...buildSpark([18, 22, 19, 25, 28, 24, 30, 35, 32, 38, 36, 42]) },
      { key: 'ord', icon: 'shopping-bag', label: 'Pedidos', value: '2.481', delta: '8,1%', up: true, color: '#12b76a', ...buildSpark([12, 18, 15, 22, 20, 28, 26, 32, 28, 36, 34, 40]) },
      { key: 'cli', icon: 'users', label: 'Clientes', value: '948', delta: '3,2%', up: false, color: '#f79009', ...buildSpark([22, 25, 20, 28, 30, 26, 24, 28, 26, 24, 22, 20]) },
      { key: 'cvr', icon: 'trending-up', label: 'Conversão', value: '3,87%', delta: '15,8%', up: true, color: '#0ba5ec', ...buildSpark([8, 10, 12, 11, 14, 16, 15, 18, 20, 22, 24, 26]) },
    ];
    document.getElementById('spark-grid').innerHTML = SPARKS.map((s) => `
      <div class="col-12 col-sm-6 col-xl-3">
        <div class="surface-card d-flex align-items-center gap-4 rounded-4 border p-3 shadow-theme-sm h-100">
          <div class="d-flex flex-shrink-0 align-items-center justify-content-center rounded-3" style="height:2.75rem; width:2.75rem; background:${s.color}22; color:${s.color}">${icon(s.icon, { size: 20 })}</div>
          <div class="flex-fill">
            <p class="fs-5 fw-bold text-heading m-0">${s.value}</p>
            <p class="text-muted-tx m-0" style="font-size:12px;">${s.label}</p>
            <p class="mt-1 fw-medium m-0" style="font-size:12px; color:${s.up ? 'var(--color-success-500)' : 'var(--color-error-500)'}">${s.up ? '▲' : '▼'} ${s.delta}</p>
          </div>
          <svg width="64" height="36" viewBox="0 0 64 36">
            <defs><linearGradient id="grad-${s.key}" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="${s.color}" stop-opacity="0.4"/><stop offset="100%" stop-color="${s.color}" stop-opacity="0"/></linearGradient></defs>
            <path d="${s.areaPath}" fill="url(#grad-${s.key})"/>
            <path d="${s.linePath}" fill="none" stroke="${s.color}" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </div>
      </div>`).join('');

    // Bar chart
    const months = ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'];
    const values = [42, 58, 35, 72, 88, 65, 80, 95, 70, 102, 85, 110];
    const pl = 36, pt = 20, pb = 30, w = 700, h = 280;
    const chartW = w - pl - 10, chartH = h - pt - pb, max = 120, slot = chartW / months.length, bw = slot * 0.6;
    const bars = values.map((v, i) => ({ x: pl + slot * i + (slot - bw) / 2, y: pt + chartH - (v / max) * chartH, w: bw, h: (v / max) * chartH, month: months[i], value: v }));
    const grid = [0, 30, 60, 90, 120].map((v) => ({ y: pt + chartH - (v / max) * chartH, label: v + 'k' }));
    document.getElementById('bar-chart').innerHTML = `
      <svg width="100%" viewBox="0 0 700 280" style="min-width:500px">
        ${grid.map((g) => `<line x1="${pl}" y1="${g.y}" x2="690" y2="${g.y}" stroke="var(--tx-border)" stroke-width="1" stroke-dasharray="4 4"/><text x="${pl - 8}" y="${g.y + 4}" text-anchor="end" font-size="10" fill="var(--tx-text-muted)">${g.label}</text>`).join('')}
        ${bars.map((b) => `<rect x="${b.x}" y="${b.y}" width="${b.w}" height="${b.h}" fill="var(--color-brand-500)" opacity="0.9" rx="4"/><text x="${b.x + b.w / 2}" y="270" text-anchor="middle" font-size="10" fill="var(--tx-text-muted)">${b.month}</text>`).join('')}
      </svg>`;

    // Funnel
    const FUNNEL = [
      { label: 'Visitantes', value: 24800, pct: 100 },
      { label: 'Visualizações de produto', value: 18650, pct: 75 },
      { label: 'Carrinho', value: 8240, pct: 33 },
      { label: 'Checkout iniciado', value: 4120, pct: 17 },
      { label: 'Compra concluída', value: 2480, pct: 10 },
    ];
    document.getElementById('funnel').innerHTML = FUNNEL.map((step, i) => `
      <div class="d-flex align-items-center gap-3">
        <span class="fw-semibold text-muted-tx" style="width:1.5rem; font-size:12px;">${i + 1}</span>
        <div class="flex-fill">
          <div class="mb-1 d-flex align-items-center justify-content-between" style="font-size:12px;">
            <span class="fw-medium text-heading">${step.label}</span>
            <span class="text-muted-tx">${step.value.toLocaleString('pt-BR')} · ${step.pct}%</span>
          </div>
          <div class="overflow-hidden rounded-pill" style="height:.75rem; background:var(--tx-border-subtle);">
            <div class="h-100 rounded-pill" style="width: ${step.pct}%; background: var(--color-brand-500)"></div>
          </div>
        </div>
      </div>`).join('');
  </script>
@endverbatim
@endpush
