@extends('layouts.app', ['pageTitle' => 'Fatura'])

@section('content')
    <div class="d-flex flex-column gap-4">
      <div class="d-flex flex-column gap-3 flex-sm-row align-items-sm-center justify-content-sm-between d-print-none">
        <div>
          <h1 class="fw-bold text-heading" style="font-size:30px;">Fatura</h1>
          <p class="mt-1 small text-muted-tx">Detalhamento da cobrança e itens do pedido.</p>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2">
          <button type="button" data-toast="Download da fatura iniciado!" class="btn btn-brand d-inline-flex align-items-center gap-2 px-4 fw-medium" style="height:2.5rem;">
            <span data-icon="download" data-size="16"></span> Baixar PDF
          </button>
          <button type="button" data-print="1" class="btn btn-light border border-themed d-inline-flex align-items-center gap-2 px-4 fw-medium text-body" style="height:2.5rem;">
            <span data-icon="copy" data-size="16"></span> Imprimir
          </button>
          <button type="button" data-toast="Fatura enviada por email!" class="btn btn-light border border-themed d-inline-flex align-items-center gap-2 px-4 fw-medium text-body" style="height:2.5rem;">
            <span data-icon="mail" data-size="16"></span> Enviar
          </button>
        </div>
      </div>

      <div class="surface-card mx-auto w-100 rounded-4 border shadow-theme-sm" style="max-width:56rem;">
        <div class="d-flex flex-column gap-5 p-4 p-md-5">
          <!-- Header -->
          <div class="d-flex flex-column gap-4 border-bottom border-themed pb-4 flex-sm-row align-items-sm-start justify-content-sm-between">
            <div class="d-flex align-items-center gap-3">
              <div class="d-flex align-items-center justify-content-center rounded-3 bg-brand text-white" style="height:3rem; width:3rem;">
                <span data-icon="zap" data-size="24"></span>
              </div>
              <div>
                <p class="fs-5 fw-bold text-heading m-0">Acme Tecnologia Ltda.</p>
                <p class="text-muted-tx m-0" style="font-size:12px;">contato&#64;acme.com.br</p>
              </div>
            </div>
            <div class="text-start text-sm-end">
              <h2 class="fs-5 fw-bold text-heading m-0">FATURA #2026-0042</h2>
              <p class="mt-1 small text-muted-tx m-0">Emissão: 28/05/2026</p>
              <p class="small text-muted-tx m-0">Vencimento: 12/06/2026</p>
              <span class="mt-2 d-inline-flex rounded-pill px-3 py-1 fw-semibold" style="font-size:12px; background:rgba(247,144,9,.1); color:var(--color-warning-500);">
                Pendente
              </span>
            </div>
          </div>

          <!-- Bill from / to -->
          <div class="row g-4">
            <div class="col-12 col-sm-6">
              <p class="fw-semibold text-uppercase text-muted-tx m-0" style="font-size:12px; letter-spacing:.05em;">De</p>
              <p class="mt-2 small fw-semibold text-heading m-0">Acme Tecnologia Ltda.</p>
              <p class="mt-1 small text-body m-0">CNPJ: 12.345.678/0001-90</p>
              <p class="small text-body m-0">Av. Paulista, 1000 — Sala 142</p>
              <p class="small text-body m-0">São Paulo, SP — 01310-100</p>
            </div>
            <div class="col-12 col-sm-6 text-sm-end">
              <p class="fw-semibold text-uppercase text-muted-tx m-0" style="font-size:12px; letter-spacing:.05em;">Para</p>
              <p class="mt-2 small fw-semibold text-heading m-0">Marina Costa — Studio MC</p>
              <p class="mt-1 small text-body m-0">CNPJ: 98.765.432/0001-21</p>
              <p class="small text-body m-0">Rua das Flores, 250 — Conj. 8</p>
              <p class="small text-body m-0">Belo Horizonte, MG — 30140-071</p>
            </div>
          </div>

          <!-- Line items -->
          <div class="table-responsive">
            <table class="table align-middle text-body mb-0">
              <thead>
                <tr class="border-bottom border-themed text-uppercase text-muted-tx" style="font-size:12px; letter-spacing:.03em;">
                  <th class="fw-medium border-0">Descrição</th>
                  <th class="fw-medium border-0 text-center">Qtd.</th>
                  <th class="fw-medium border-0 text-end">Preço unit.</th>
                  <th class="fw-medium border-0 text-end">Total</th>
                </tr>
              </thead>
              <tbody id="items"></tbody>
            </table>
          </div>

          <!-- Summary -->
          <div class="d-flex justify-content-end">
            <div class="w-100 d-flex flex-column gap-3" style="max-width:20rem;">
              <div class="d-flex align-items-center justify-content-between small">
                <span class="text-muted-tx">Subtotal</span>
                <span id="sum-subtotal" class="fw-medium text-heading"></span>
              </div>
              <div class="d-flex align-items-center justify-content-between small">
                <span class="text-muted-tx">Desconto</span>
                <span id="sum-discount" class="fw-medium" style="color:var(--color-success-500);"></span>
              </div>
              <div class="d-flex align-items-center justify-content-between small">
                <span class="text-muted-tx">Impostos (5%)</span>
                <span id="sum-tax" class="fw-medium text-heading"></span>
              </div>
              <div class="d-flex align-items-center justify-content-between border-top border-themed pt-3">
                <span class="small fw-semibold text-heading">Total</span>
                <span id="sum-total" class="fs-5 fw-bold text-brand"></span>
              </div>
            </div>
          </div>

          <!-- Note -->
          <div class="rounded-3 border border-themed p-3" style="background:var(--tx-border-subtle);">
            <div class="d-flex align-items-start gap-3">
              <span class="mt-1 text-brand"><span data-icon="info" data-size="18"></span></span>
              <div>
                <p class="small fw-medium text-heading m-0">Observações</p>
                <p class="mt-1 small text-body m-0">
                  Pagamento via PIX, boleto ou cartão de crédito. Em caso de atraso, será aplicada multa
                  de 2% acrescida de juros de 1% ao mês. Obrigado pela preferência!
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
@endsection

@push('scripts')
@verbatim
  <script>
    const BRL = new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' });
    const ITEMS = [
      { desc: 'Plano Pro — assinatura anual', detail: '01/06/2026 a 31/05/2027', qty: 1, unit: 1548.0 },
      { desc: 'Usuários adicionais', detail: '5 assentos extras', qty: 5, unit: 29.0 },
      { desc: 'Armazenamento extra', detail: 'Pacote de 250 GB', qty: 2, unit: 49.0 },
      { desc: 'Suporte prioritário 24/7', detail: 'Add-on mensal', qty: 1, unit: 199.0 },
    ];

    // Render inline icons declared via data-icon
    document.querySelectorAll('[data-icon]').forEach((el) => {
      el.innerHTML = icon(el.dataset.icon, { size: Number(el.dataset.size) || 20 });
    });

    // Line items
    document.getElementById('items').innerHTML = ITEMS.map((item) => `
      <tr class="text-body">
        <td>
          <p class="fw-medium text-heading m-0">${item.desc}</p>
          <p class="mt-1 text-muted-tx m-0" style="font-size:12px;">${item.detail}</p>
        </td>
        <td class="text-center">${item.qty}</td>
        <td class="text-end">${BRL.format(item.unit)}</td>
        <td class="text-end fw-medium text-heading">${BRL.format(item.qty * item.unit)}</td>
      </tr>`).join('');

    // Summary
    const subtotal = ITEMS.reduce((s, i) => s + i.qty * i.unit, 0);
    const discount = 90.0;
    const taxBase = subtotal - discount;
    const tax = taxBase * 0.05;
    const total = taxBase + tax;
    document.getElementById('sum-subtotal').textContent = BRL.format(subtotal);
    document.getElementById('sum-discount').textContent = '− ' + BRL.format(discount);
    document.getElementById('sum-tax').textContent = BRL.format(tax);
    document.getElementById('sum-total').textContent = BRL.format(total);

    // Actions
    function toast(msg) {
      if (window.notifySuccess) return window.notifySuccess(msg);
      if (window.notify) return window.notify(msg);
      alert(msg);
    }
    document.querySelectorAll('[data-toast]').forEach((b) => b.addEventListener('click', () => toast(b.dataset.toast)));
    document.querySelectorAll('[data-print]').forEach((b) => b.addEventListener('click', () => window.print()));
  </script>
@endverbatim
@endpush
