@extends('layouts.app')

@section('content')
    <div class="d-flex flex-column gap-4">
      <div>
        <h1 class="fw-bold text-heading" style="font-size:30px;">Componentes</h1>
        <p class="mt-1 small text-muted-tx">Biblioteca completa de UI: botões, badges, alertas, modais e mais.</p>
      </div>

      <!-- ===== BOTÕES ===== -->
      <section class="surface-card rounded-4 border shadow-theme-sm">
        <header class="border-bottom border-themed px-4 py-3 px-md-4">
          <h3 class="fs-6 fw-semibold text-heading m-0">Botões</h3>
          <p class="mt-1 text-muted-tx m-0" style="font-size:12px;">Variações de cor, tamanho e estado</p>
        </header>
        <div class="p-4 d-flex flex-column gap-4">
          <div class="d-flex flex-wrap gap-3">
            <button class="btn btn-brand d-inline-flex align-items-center gap-2 px-4 fw-medium" style="height:2.5rem;">Primário</button>
            <button class="btn btn-light surface-card border border-themed d-inline-flex align-items-center gap-2 px-4 fw-medium text-body" style="height:2.5rem;">Secundário</button>
            <button class="btn d-inline-flex align-items-center gap-2 px-4 fw-medium text-white" style="height:2.5rem; background:var(--color-success-500);">Sucesso</button>
            <button class="btn d-inline-flex align-items-center gap-2 px-4 fw-medium text-white" style="height:2.5rem; background:var(--color-warning-500);">Aviso</button>
            <button class="btn d-inline-flex align-items-center gap-2 px-4 fw-medium text-white" style="height:2.5rem; background:var(--color-error-500);">Perigo</button>
            <button class="btn d-inline-flex align-items-center gap-2 px-4 fw-medium text-brand" style="height:2.5rem;">Ghost</button>
            <button class="btn d-inline-flex align-items-center gap-2 px-4 fw-medium text-muted-tx" style="height:2.5rem; border:2px dashed #d0d5dd;" data-icon-prefix="plus">Tracejado</button>
            <button class="btn btn-brand d-inline-flex align-items-center gap-2 px-4 fw-medium" style="height:2.5rem; opacity:.6;" disabled>
              <span class="spinner-border spinner-border-sm" role="status"></span>
              Carregando
            </button>
          </div>

          <div class="d-flex flex-wrap align-items-center gap-3 border-top border-themed pt-4">
            <button class="btn btn-brand d-inline-flex align-items-center px-2 fw-medium" style="height:1.75rem; font-size:12px;">XS</button>
            <button class="btn btn-brand d-inline-flex align-items-center px-3 fw-medium small" style="height:2.25rem;">SM</button>
            <button class="btn btn-brand d-inline-flex align-items-center px-4 fw-medium small" style="height:2.5rem;">MD</button>
            <button class="btn btn-brand d-inline-flex align-items-center px-4 fw-medium fs-6" style="height:3rem;">LG</button>
            <button class="btn btn-brand d-inline-flex align-items-center px-4 fw-medium fs-5" style="height:3.5rem;">XL</button>
          </div>

          <div class="d-flex flex-wrap align-items-center gap-3 border-top border-themed pt-4">
            <div class="surface-card d-inline-flex rounded-2 border border-themed p-1">
              <button class="btn btn-brand btn-sm px-3 py-1 fw-medium" style="font-size:12px;">Tab 1</button>
              <button class="btn btn-sm px-3 py-1 fw-medium text-body" style="font-size:12px;">Tab 2</button>
              <button class="btn btn-sm px-3 py-1 fw-medium text-body" style="font-size:12px;">Tab 3</button>
            </div>
            <span class="text-muted-tx" style="font-size:12px;">Button group / tabs</span>
          </div>
        </div>
      </section>

      <!-- ===== BADGES + AVATARES ===== -->
      <div class="row g-4">
        <section class="col-12 col-xl-6">
          <div class="surface-card rounded-4 border shadow-theme-sm h-100">
            <header class="border-bottom border-themed px-4 py-3 px-md-4"><h3 class="fs-6 fw-semibold text-heading m-0">Badges &amp; Tags</h3></header>
            <div class="d-flex flex-column gap-4 p-4">
              <div class="d-flex flex-wrap gap-2">
                <span class="d-inline-flex rounded-pill px-3 py-1 fw-medium text-brand" style="font-size:12px; background:rgba(70,95,255,.1);">Primário</span>
                <span class="d-inline-flex rounded-pill px-3 py-1 fw-medium" style="font-size:12px; background:rgba(18,183,106,.1); color:var(--color-success-500);">Sucesso</span>
                <span class="d-inline-flex rounded-pill px-3 py-1 fw-medium" style="font-size:12px; background:rgba(247,144,9,.1); color:var(--color-warning-500);">Aviso</span>
                <span class="d-inline-flex rounded-pill px-3 py-1 fw-medium" style="font-size:12px; background:rgba(240,68,56,.1); color:var(--color-error-500);">Perigo</span>
                <span class="d-inline-flex rounded-pill px-3 py-1 fw-medium" style="font-size:12px; background:rgba(11,165,236,.1); color:var(--color-blue-light-500);">Info</span>
                <span class="d-inline-flex rounded-pill px-3 py-1 fw-medium text-body" style="font-size:12px; background:var(--tx-border-subtle);">Neutro</span>
              </div>
              <div class="d-flex flex-wrap gap-2">
                <span class="d-inline-flex align-items-center gap-1 rounded-pill px-2 py-1 fw-medium" style="font-size:12px; background:rgba(18,183,106,.1); color:var(--color-success-500);">
                  <span class="rounded-circle" style="height:.375rem; width:.375rem; background:var(--color-success-500);"></span> Online
                </span>
                <span class="d-inline-flex align-items-center gap-1 rounded-pill px-2 py-1 fw-medium" style="font-size:12px; background:rgba(247,144,9,.1); color:var(--color-warning-500);">
                  <span class="rounded-circle" style="height:.375rem; width:.375rem; background:var(--color-warning-500);"></span> Pendente
                </span>
                <span class="d-inline-flex align-items-center gap-1 rounded-pill px-2 py-1 fw-medium text-body" style="font-size:12px; background:var(--tx-border-subtle);">
                  <span class="rounded-circle" style="height:.375rem; width:.375rem; background:#98a2b3;"></span> Offline
                </span>
              </div>
              <div class="d-flex flex-wrap gap-2">
                <span class="d-inline-flex align-items-center gap-1 rounded-2 px-2 fw-medium text-brand" style="height:1.75rem; font-size:12px; border:1px solid #c2d6ff; background:rgba(70,95,255,.08);" data-icon-prefix="star">Premium</span>
                <span class="surface-card d-inline-flex align-items-center rounded-2 border border-themed px-2 fw-medium text-body" style="height:1.75rem; font-size:12px;">v2.0.0</span>
                <span class="d-inline-flex align-items-center gap-1 rounded-2 bg-brand px-2 fw-medium text-white" style="height:1.75rem; font-size:12px;" data-icon-prefix="check">Verificado</span>
              </div>
            </div>
          </div>
        </section>

        <section class="col-12 col-xl-6">
          <div class="surface-card rounded-4 border shadow-theme-sm h-100">
            <header class="border-bottom border-themed px-4 py-3 px-md-4"><h3 class="fs-6 fw-semibold text-heading m-0">Avatares</h3></header>
            <div class="d-flex flex-column gap-4 p-4">
              <div class="d-flex align-items-end gap-3">
                <span class="d-flex align-items-center justify-content-center rounded-circle bg-brand fw-bold text-white" style="height:1.75rem; width:1.75rem; font-size:10px;">XS</span>
                <span class="d-flex align-items-center justify-content-center rounded-circle bg-brand fw-bold text-white" style="height:2.25rem; width:2.25rem; font-size:12px;">SM</span>
                <span class="d-flex align-items-center justify-content-center rounded-circle bg-brand fw-bold text-white" style="height:2.75rem; width:2.75rem; font-size:14px;">MD</span>
                <span class="d-flex align-items-center justify-content-center rounded-circle bg-brand fw-bold text-white" style="height:3.5rem; width:3.5rem; font-size:16px;">LG</span>
                <span class="d-flex align-items-center justify-content-center rounded-circle bg-brand fw-bold text-white" style="height:4rem; width:4rem; font-size:18px;">XL</span>
              </div>
              <div class="d-flex">
                <span class="surface-card d-flex align-items-center justify-content-center rounded-circle bg-brand fw-bold text-white" style="height:2.5rem; width:2.5rem; font-size:12px; border:2px solid var(--tx-card-bg);">MC</span>
                <span class="d-flex align-items-center justify-content-center rounded-circle fw-bold text-white" style="height:2.5rem; width:2.5rem; font-size:12px; margin-left:-.5rem; border:2px solid var(--tx-card-bg); background:var(--color-success-500);">LP</span>
                <span class="d-flex align-items-center justify-content-center rounded-circle fw-bold text-white" style="height:2.5rem; width:2.5rem; font-size:12px; margin-left:-.5rem; border:2px solid var(--tx-card-bg); background:var(--color-warning-500);">AS</span>
                <span class="d-flex align-items-center justify-content-center rounded-circle fw-bold text-white" style="height:2.5rem; width:2.5rem; font-size:12px; margin-left:-.5rem; border:2px solid var(--tx-card-bg); background:var(--color-error-500);">RL</span>
                <span class="d-flex align-items-center justify-content-center rounded-circle fw-bold text-body" style="height:2.5rem; width:2.5rem; font-size:12px; margin-left:-.5rem; border:2px solid var(--tx-card-bg); background:var(--tx-border);">+5</span>
              </div>
              <div class="d-flex align-items-center gap-3">
                <div class="position-relative">
                  <span class="d-flex align-items-center justify-content-center rounded-circle bg-brand fw-bold text-white" style="height:3rem; width:3rem;">DC</span>
                  <span class="position-absolute bottom-0 end-0 rounded-circle" style="height:.75rem; width:.75rem; border:2px solid var(--tx-card-bg); background:var(--color-success-500);"></span>
                </div>
                <div>
                  <p class="small fw-medium text-heading m-0">Daniela Costa</p>
                  <p class="text-muted-tx m-0" style="font-size:12px;">Online · Produto</p>
                </div>
              </div>
            </div>
          </div>
        </section>
      </div>

      <!-- ===== PROGRESS BARS ===== -->
      <section class="surface-card rounded-4 border shadow-theme-sm">
        <header class="border-bottom border-themed px-4 py-3 px-md-4"><h3 class="fs-6 fw-semibold text-heading m-0">Barras de progresso</h3></header>
        <div class="d-flex flex-column gap-4 p-4">
          <div id="progress-list" class="d-flex flex-column gap-4"></div>
          <div class="border-top border-themed pt-4">
            <p class="mb-3 fw-semibold text-uppercase text-muted-tx" style="font-size:12px; letter-spacing:.05em;">Variações circulares</p>
            <div class="d-flex gap-5" id="progress-circles"></div>
          </div>
        </div>
      </section>

      <!-- ===== ALERTAS ===== -->
      <section class="surface-card rounded-4 border shadow-theme-sm">
        <header class="border-bottom border-themed px-4 py-3 px-md-4"><h3 class="fs-6 fw-semibold text-heading m-0">Alertas</h3></header>
        <div class="d-flex flex-column gap-3 p-4">
          <div class="d-flex align-items-start gap-3 rounded-2 p-3" style="border:1px solid rgba(18,183,106,.3); background:rgba(18,183,106,.08);">
            <span class="flex-shrink-0" style="color:var(--color-success-500);" data-icon="check" data-icon-stroke="2.5"></span>
            <div class="flex-fill">
              <p class="small fw-medium m-0" style="color:var(--color-success-500);">Operação concluída</p>
              <p class="small m-0" style="color:var(--color-success-500);">As alterações foram salvas com sucesso.</p>
            </div>
          </div>
          <div class="d-flex align-items-start gap-3 rounded-2 p-3" style="border:1px solid rgba(247,144,9,.3); background:rgba(247,144,9,.08);">
            <span class="flex-shrink-0" style="color:var(--color-warning-500);" data-icon="bell"></span>
            <div class="flex-fill">
              <p class="small fw-medium m-0" style="color:var(--color-warning-500);">Atenção necessária</p>
              <p class="small m-0" style="color:var(--color-warning-500);">Revise os dados antes de continuar.</p>
            </div>
          </div>
          <div class="d-flex align-items-start gap-3 rounded-2 p-3" style="border:1px solid rgba(240,68,56,.3); background:rgba(240,68,56,.08);">
            <span class="flex-shrink-0" style="color:var(--color-error-500);" data-icon="x" data-icon-stroke="2.5"></span>
            <div class="flex-fill">
              <p class="small fw-medium m-0" style="color:var(--color-error-500);">Erro ao processar</p>
              <p class="small m-0" style="color:var(--color-error-500);">Tente novamente em alguns instantes.</p>
            </div>
          </div>
          <div class="d-flex align-items-start gap-3 rounded-2 p-3" style="border:1px solid rgba(11,165,236,.3); background:rgba(11,165,236,.08);">
            <span class="flex-shrink-0" style="color:var(--color-blue-light-500);" data-icon="info"></span>
            <div class="flex-fill">
              <p class="small fw-medium m-0" style="color:var(--color-blue-light-500);">Informação</p>
              <p class="small m-0" style="color:var(--color-blue-light-500);">Esta é uma nota informativa.</p>
            </div>
          </div>
        </div>
      </section>

      <!-- ===== MODAIS ===== -->
      <section class="surface-card rounded-4 border shadow-theme-sm">
        <header class="border-bottom border-themed px-4 py-3 px-md-4">
          <h3 class="fs-6 fw-semibold text-heading m-0">Modais</h3>
          <p class="mt-1 text-muted-tx m-0" style="font-size:12px;">Diálogos sobrepostos com ESC + backdrop click</p>
        </header>
        <div class="p-4">
          <div class="d-flex flex-wrap gap-3">
            <button data-modal-open="basic" class="btn btn-brand d-inline-flex align-items-center px-4 fw-medium" style="height:2.5rem;">Abrir modal</button>
            <button data-modal-open="confirm" class="btn d-inline-flex align-items-center px-4 fw-medium text-white" style="height:2.5rem; background:var(--color-warning-500);">Confirmar ação</button>
            <button data-modal-open="delete" class="btn d-inline-flex align-items-center px-4 fw-medium text-white" style="height:2.5rem; background:var(--color-error-500);">Confirmação destrutiva</button>
          </div>
        </div>
      </section>

      <!-- ===== TOASTS ===== -->
      <section class="surface-card rounded-4 border shadow-theme-sm">
        <header class="border-bottom border-themed px-4 py-3 px-md-4"><h3 class="fs-6 fw-semibold text-heading m-0">Toasts &amp; Notificações</h3></header>
        <div class="d-flex flex-wrap gap-3 p-4">
          <button data-toast="success" class="btn px-4 py-2 fw-medium text-white" style="background:var(--color-success-500);">Sucesso</button>
          <button data-toast="error" class="btn px-4 py-2 fw-medium text-white" style="background:var(--color-error-500);">Erro</button>
          <button data-toast="warning" class="btn px-4 py-2 fw-medium text-white" style="background:var(--color-warning-500);">Aviso</button>
          <button data-toast="info" class="btn px-4 py-2 fw-medium text-white" style="background:var(--color-blue-light-500);">Info</button>
        </div>
      </section>

      <!-- ===== DROPDOWNS + TOOLTIP ===== -->
      <section class="surface-card rounded-4 border shadow-theme-sm">
        <header class="border-bottom border-themed px-4 py-3 px-md-4"><h3 class="fs-6 fw-semibold text-heading m-0">Dropdowns &amp; Tooltips</h3></header>
        <div class="d-flex flex-wrap gap-4 p-4">
          <div class="position-relative" id="dd-wrap">
            <button id="dd-btn" type="button" class="btn btn-light border border-themed d-inline-flex align-items-center gap-2 px-4 fw-medium text-body" style="height:2.5rem;">
              Ações <span data-icon="chevron-down" data-icon-size="14"></span>
            </button>
            <div id="dd-menu" class="surface-card position-absolute start-0 mt-2 rounded-3 border shadow-theme-lg d-none" style="width:12rem; z-index:20;">
              <ul class="py-1 small list-unstyled m-0">
                <li><button class="btn d-flex w-100 align-items-center gap-2 px-4 py-2 text-body text-start rounded-0"><span data-icon="edit" data-icon-size="14"></span> Editar</button></li>
                <li><button class="btn d-flex w-100 align-items-center gap-2 px-4 py-2 text-body text-start rounded-0"><span data-icon="copy" data-icon-size="14"></span> Duplicar</button></li>
                <li><button class="btn d-flex w-100 align-items-center gap-2 px-4 py-2 text-body text-start rounded-0"><span data-icon="download" data-icon-size="14"></span> Exportar</button></li>
                <li class="border-top border-themed"><button class="btn d-flex w-100 align-items-center gap-2 px-4 py-2 text-danger text-start rounded-0"><span data-icon="trash" data-icon-size="14"></span> Excluir</button></li>
              </ul>
            </div>
          </div>

          <div class="position-relative tooltip-hover">
            <button class="btn btn-light border border-themed d-inline-flex align-items-center justify-content-center rounded-2 text-muted-tx p-0" style="height:2.5rem; width:2.5rem;">
              <span data-icon="info" data-icon-size="16"></span>
            </button>
            <div class="tooltip-bubble position-absolute start-50 top-100 mt-2 translate-middle-x text-nowrap rounded-2 px-2 py-1 fw-medium text-white" style="font-size:12px; background:#101828; opacity:0; transition:opacity .15s; pointer-events:none; z-index:10;">
              Tooltip — passe o mouse aqui
              <span class="position-absolute start-50 translate-middle-x" style="top:-.25rem; height:.5rem; width:.5rem; transform:translateX(-50%) rotate(45deg); background:#101828;"></span>
            </div>
          </div>

          <div class="surface-card d-flex align-items-center gap-2 rounded-2 border border-themed px-3 py-1 small text-body">
            <span>Filtros</span>
            <span class="rounded-pill bg-brand px-2 text-white" style="font-size:12px;">3</span>
            <span data-icon="filter" data-icon-size="14"></span>
          </div>
        </div>
      </section>
    </div>

    <!-- ===== MODAL CONTAINERS (rendered outside content tree) ===== -->
    <div id="modal-basic" class="position-fixed top-0 start-0 end-0 bottom-0 align-items-center justify-content-center p-4 d-none" style="z-index:80; background:rgba(16,24,40,.6);">
      <div class="surface-card position-relative w-100 overflow-hidden rounded-4 border shadow-theme-lg" style="max-width:28rem;">
        <header class="d-flex align-items-center justify-content-between border-bottom border-themed px-4 py-3">
          <div>
            <h3 class="fs-6 fw-semibold text-heading m-0">Editar perfil</h3>
            <p class="mt-1 text-muted-tx m-0" style="font-size:12px;">Atualize suas informações</p>
          </div>
          <button data-modal-close type="button" class="btn btn-link p-0 text-muted-tx text-decoration-none"><span data-icon="x" data-icon-size="20"></span></button>
        </header>
        <div class="px-4 py-4 d-flex flex-column gap-3">
          <div>
            <label class="mb-2 d-block small fw-medium text-heading">Nome</label>
            <input value="João da Silva" class="form-control surface-card border-themed text-body" style="height:2.75rem;" />
          </div>
          <div>
            <label class="mb-2 d-block small fw-medium text-heading">Email</label>
            <input type="email" placeholder="email@@exemplo.com" class="form-control surface-card border-themed text-body" style="height:2.75rem;" />
          </div>
        </div>
        <footer class="d-flex align-items-center justify-content-end gap-2 border-top border-themed px-4 py-3">
          <button data-modal-close class="btn btn-light border border-themed px-3 small text-body" style="height:2.25rem;">Cancelar</button>
          <button data-modal-save class="btn btn-brand px-3 small fw-medium" style="height:2.25rem;">Salvar</button>
        </footer>
      </div>
    </div>

    <div id="modal-confirm" class="position-fixed top-0 start-0 end-0 bottom-0 align-items-center justify-content-center p-4 d-none" style="z-index:80; background:rgba(16,24,40,.6);">
      <div class="surface-card position-relative w-100 overflow-hidden rounded-4 border shadow-theme-lg" style="max-width:24rem;">
        <header class="d-flex align-items-center justify-content-between border-bottom border-themed px-4 py-3">
          <h3 class="fs-6 fw-semibold text-heading m-0">Confirmar ação</h3>
          <button data-modal-close type="button" class="btn btn-link p-0 text-muted-tx text-decoration-none"><span data-icon="x" data-icon-size="20"></span></button>
        </header>
        <div class="px-4 py-4"><p class="small text-body m-0">Deseja realmente prosseguir? Esta ação enviará uma notificação ao time.</p></div>
        <footer class="d-flex align-items-center justify-content-end gap-2 border-top border-themed px-4 py-3">
          <button data-modal-close class="btn btn-light border border-themed px-3 small text-body" style="height:2.25rem;">Cancelar</button>
          <button data-modal-close class="btn btn-brand px-3 small fw-medium" style="height:2.25rem;">Confirmar</button>
        </footer>
      </div>
    </div>

    <div id="modal-delete" class="position-fixed top-0 start-0 end-0 bottom-0 align-items-center justify-content-center p-4 d-none" style="z-index:80; background:rgba(16,24,40,.6);">
      <div class="surface-card position-relative w-100 overflow-hidden rounded-4 border shadow-theme-lg" style="max-width:24rem;">
        <header class="d-flex align-items-center justify-content-between border-bottom border-themed px-4 py-3">
          <div>
            <h3 class="fs-6 fw-semibold text-heading m-0">Excluir item</h3>
            <p class="mt-1 text-muted-tx m-0" style="font-size:12px;">Esta ação não pode ser desfeita</p>
          </div>
          <button data-modal-close type="button" class="btn btn-link p-0 text-muted-tx text-decoration-none"><span data-icon="x" data-icon-size="20"></span></button>
        </header>
        <div class="px-4 py-4"><p class="small text-body m-0">Você está prestes a remover este item permanentemente. Todos os dados associados serão perdidos.</p></div>
        <footer class="d-flex align-items-center justify-content-end gap-2 border-top border-themed px-4 py-3">
          <button data-modal-close class="btn btn-light border border-themed px-3 small text-body" style="height:2.25rem;">Cancelar</button>
          <button data-modal-delete class="btn px-3 small fw-medium text-white" style="height:2.25rem; background:var(--color-error-500);">Excluir definitivamente</button>
        </footer>
      </div>
    </div>
@endsection

@push('scripts')
@verbatim
  <script>
    // Icon hydration (run AFTER layout.js so the DOM is in its final shape)
    document.querySelectorAll('[data-icon]').forEach((el) => {
      const name = el.getAttribute('data-icon');
      const size = +(el.getAttribute('data-icon-size') || 20);
      const stroke = +(el.getAttribute('data-icon-stroke') || 1.8);
      el.innerHTML = icon(name, { size, strokeWidth: stroke });
    });
    document.querySelectorAll('[data-icon-prefix]').forEach((el) => {
      const name = el.getAttribute('data-icon-prefix');
      el.insertAdjacentHTML('afterbegin', icon(name, { size: 12, strokeWidth: 2.5 }) + ' ');
    });

    // Progress bars
    const PROGRESS = [
      { label: 'Vendas mensais', value: 72, color: 'var(--color-brand-500)' },
      { label: 'Meta de novos clientes', value: 45, color: 'var(--color-success-500)' },
      { label: 'Engajamento', value: 88, color: 'var(--color-warning-500)' },
      { label: 'Devoluções', value: 12, color: 'var(--color-error-500)' },
    ];
    document.getElementById('progress-list').innerHTML = PROGRESS.map((p) => `
      <div>
        <div class="mb-1 d-flex align-items-center justify-content-between" style="font-size:12px;">
          <span class="fw-medium text-heading">${p.label}</span>
          <span class="text-muted-tx">${p.value}%</span>
        </div>
        <div class="overflow-hidden rounded-pill" style="height:.5rem; background:var(--tx-border-subtle);">
          <div class="h-100 rounded-pill" style="width: ${p.value}%; background: ${p.color}"></div>
        </div>
      </div>`).join('');
    document.getElementById('progress-circles').innerHTML = [25, 60, 88].map((c) => `
      <div class="d-flex flex-column align-items-center">
        <svg width="80" height="80" viewBox="0 0 80 80">
          <circle cx="40" cy="40" r="32" fill="none" stroke="var(--tx-border)" stroke-width="6"></circle>
          <circle cx="40" cy="40" r="32" fill="none" stroke="var(--color-brand-500)" stroke-width="6" stroke-linecap="round" stroke-dasharray="${(c / 100) * 201} 201" transform="rotate(-90 40 40)"></circle>
          <text x="40" y="45" text-anchor="middle" font-size="14" font-weight="700" fill="var(--tx-text-heading)">${c}%</text>
        </svg>
      </div>`).join('');

    // Modal helpers
    function showModal(id) {
      const m = document.getElementById('modal-' + id);
      if (!m) return;
      m.classList.remove('d-none');
      m.classList.add('d-flex');
      document.body.style.overflow = 'hidden';
    }
    function hideAllModals() {
      document.querySelectorAll('[id^="modal-"]').forEach((m) => {
        m.classList.add('d-none');
        m.classList.remove('d-flex');
      });
      document.body.style.overflow = '';
    }
    document.querySelectorAll('[data-modal-open]').forEach((el) =>
      el.addEventListener('click', () => showModal(el.getAttribute('data-modal-open')))
    );
    // Delegate close/save/delete clicks + backdrop
    document.addEventListener('click', (e) => {
      if (e.target.closest('[data-modal-close]')) { hideAllModals(); return; }
      if (e.target.closest('[data-modal-save]')) { hideAllModals(); notify('Perfil atualizado!', 'success'); return; }
      if (e.target.closest('[data-modal-delete]')) { hideAllModals(); notify('Item excluído com sucesso.', 'error'); return; }
      document.querySelectorAll('[id^="modal-"]:not(.d-none)').forEach((m) => {
        if (e.target === m) hideAllModals();
      });
    });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') hideAllModals(); });

    // Dropdown
    document.getElementById('dd-btn').addEventListener('click', (e) => {
      e.stopPropagation();
      document.getElementById('dd-menu').classList.toggle('d-none');
    });
    document.addEventListener('click', (e) => {
      const wrap = document.getElementById('dd-wrap');
      if (wrap && !wrap.contains(e.target)) document.getElementById('dd-menu').classList.add('d-none');
    });

    // Toast triggers (uses global notify() from layout.js)
    document.querySelectorAll('[data-toast]').forEach((el) =>
      el.addEventListener('click', () => {
        const type = el.getAttribute('data-toast');
        const messages = { success: 'Tudo certo!', error: 'Algo deu errado.', warning: 'Verifique os dados.', info: 'Nova mensagem recebida.' };
        notify(messages[type], type);
      })
    );
  </script>
@endverbatim
@endpush
