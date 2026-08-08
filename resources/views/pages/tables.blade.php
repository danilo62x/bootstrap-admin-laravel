@extends('layouts.app')

@section('content')
    <div class="d-flex flex-column gap-4">
      <div>
        <h1 class="fw-bold text-heading" style="font-size:30px;">Tabelas</h1>
        <p class="mt-1 small text-muted-tx">Listagens com filtros, paginação e seleção múltipla.</p>
      </div>

      <section class="surface-card rounded-4 border shadow-theme-sm">
        <header class="d-flex align-items-center justify-content-between gap-3 border-bottom border-themed px-4 py-3 px-md-4">
          <div>
            <h3 class="fs-6 fw-semibold text-heading m-0">Pedidos</h3>
            <p class="mt-1 text-muted-tx m-0" style="font-size:12px;">Filtre por status e pesquise por cliente</p>
          </div>
          <div class="d-flex align-items-center gap-2">
            <input id="search" placeholder="Buscar..." class="form-control form-control-sm border-themed text-body" style="width:11rem; background:var(--tx-border-subtle);" />
            <select id="status-filter" class="form-select form-select-sm surface-card border-themed text-body" style="width:auto;">
              <option value="">Todos</option>
              <option>Pago</option>
              <option>Pendente</option>
              <option>Cancelado</option>
            </select>
          </div>
        </header>
        <div class="table-responsive p-4">
          <table class="table align-middle text-body mb-0">
            <thead class="border-bottom border-themed text-uppercase text-muted-tx" style="font-size:12px; letter-spacing:.03em;">
              <tr>
                <th class="border-0" style="width:3rem;"><input type="checkbox" id="select-all" class="form-check-input" /></th>
                <th class="fw-medium border-0">Pedido</th>
                <th class="fw-medium border-0">Cliente</th>
                <th class="fw-medium border-0">Valor</th>
                <th class="fw-medium border-0">Status</th>
                <th class="fw-medium border-0">Data</th>
                <th class="fw-medium border-0 text-end">Ações</th>
              </tr>
            </thead>
            <tbody id="rows"></tbody>
          </table>
        </div>
        <footer class="border-top border-themed px-4 py-3 text-muted-tx" style="font-size:12px;">
          Mostrando <span id="row-count">0</span> pedidos
        </footer>
      </section>
    </div>
@endsection

@push('scripts')
@verbatim
  <script>
    const ROWS = [
      { id: '1', customer: 'Marina Costa', amount: '299,00', status: 'Pago', date: '25/05/2026' },
      { id: '2', customer: 'Lucas Pereira', amount: '79,00', status: 'Pendente', date: '24/05/2026' },
      { id: '3', customer: 'Aline Souza', amount: '299,00', status: 'Pago', date: '24/05/2026' },
      { id: '4', customer: 'Rafael Lima', amount: '1.290,00', status: 'Cancelado', date: '23/05/2026' },
      { id: '5', customer: 'Bianca Rocha', amount: '79,00', status: 'Pago', date: '22/05/2026' },
      { id: '6', customer: 'Pedro Alves', amount: '129,00', status: 'Pendente', date: '21/05/2026' },
      { id: '7', customer: 'Carla Mendes', amount: '299,00', status: 'Pago', date: '20/05/2026' },
    ];
    function statusStyle(s) {
      if (s === 'Pago') return 'background:rgba(18,183,106,.1); color:var(--color-success-500)';
      if (s === 'Pendente') return 'background:rgba(247,144,9,.1); color:var(--color-warning-500)';
      return 'background:rgba(240,68,56,.1); color:var(--color-error-500)';
    }
    function render() {
      const q = document.getElementById('search').value.toLowerCase();
      const sf = document.getElementById('status-filter').value;
      const filtered = ROWS.filter((r) => (!q || r.customer.toLowerCase().includes(q)) && (!sf || r.status === sf));
      document.getElementById('rows').innerHTML = filtered.length ? filtered.map((r) => `
        <tr class="text-body">
          <td><input type="checkbox" class="form-check-input" /></td>
          <td class="font-monospace text-muted-tx" style="font-size:12px;">#${r.id.padStart(5, '0')}</td>
          <td class="fw-medium text-heading">${r.customer}</td>
          <td>R$ ${r.amount}</td>
          <td><span class="d-inline-flex rounded-pill px-2 py-1 fw-medium" style="font-size:12px; ${statusStyle(r.status)}">${r.status}</span></td>
          <td class="text-muted-tx">${r.date}</td>
          <td>
            <div class="d-flex align-items-center justify-content-end gap-1">
              <button class="btn btn-sm p-1 text-muted-tx">${icon('eye', { size: 16 })}</button>
              <button class="btn btn-sm p-1 text-muted-tx">${icon('edit', { size: 16 })}</button>
              <button class="btn btn-sm p-1 text-muted-tx">${icon('trash', { size: 16 })}</button>
            </div>
          </td>
        </tr>`).join('') : '<tr><td colspan="7" class="py-5 text-center small text-muted-tx">Nenhum registro encontrado.</td></tr>';
      document.getElementById('row-count').textContent = filtered.length;
    }
    document.getElementById('search').addEventListener('input', render);
    document.getElementById('status-filter').addEventListener('change', render);
    render();
  </script>
@endverbatim
@endpush
