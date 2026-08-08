@extends('layouts.app')

@section('content')
    <div class="d-flex flex-column gap-4">
      <div>
        <h1 class="fw-bold text-heading" style="font-size:30px;">Componentes avançados</h1>
        <p class="mt-1 small text-muted-tx">
          Abas, acordeão, tooltips, etapas, avaliação, badges, avatares e mais.
        </p>
      </div>

      <!-- ===== BREADCRUMB ===== -->
      <section class="surface-card rounded-4 border shadow-theme-sm">
        <header class="d-flex align-items-center gap-3 border-bottom border-themed px-4 py-3 px-md-4">
          <span class="d-flex align-items-center justify-content-center rounded-2 bg-brand-subtle text-brand" style="height:2.25rem; width:2.25rem;" data-icon="chevron-right"></span>
          <div>
            <h3 class="fs-6 fw-semibold text-heading m-0">Breadcrumb</h3>
            <p class="mt-1 text-muted-tx m-0" style="font-size:12px;">Trilha de navegação</p>
          </div>
        </header>
        <div class="p-4">
          <nav aria-label="Breadcrumb">
            <ol class="d-flex flex-wrap align-items-center gap-2 small list-unstyled m-0">
              <li class="d-flex align-items-center gap-2">
                <a href="#" class="d-inline-flex align-items-center gap-2 text-muted-tx text-decoration-none">
                  <span data-icon="dashboard" data-icon-size="15"></span>Início
                </a>
                <span class="text-muted-tx" data-icon="chevron-right" data-icon-size="14"></span>
              </li>
              <li class="d-flex align-items-center gap-2">
                <a href="#" class="d-inline-flex align-items-center gap-2 text-muted-tx text-decoration-none">Componentes</a>
                <span class="text-muted-tx" data-icon="chevron-right" data-icon-size="14"></span>
              </li>
              <li class="d-flex align-items-center gap-2">
                <span aria-current="page" class="d-inline-flex align-items-center gap-2 fw-medium text-heading">Avançados</span>
              </li>
            </ol>
          </nav>
        </div>
      </section>

      <!-- ===== TABS ===== -->
      <section class="surface-card rounded-4 border shadow-theme-sm">
        <header class="d-flex align-items-center gap-3 border-bottom border-themed px-4 py-3 px-md-4">
          <span class="d-flex align-items-center justify-content-center rounded-2 bg-brand-subtle text-brand" style="height:2.25rem; width:2.25rem;" data-icon="grid"></span>
          <div>
            <h3 class="fs-6 fw-semibold text-heading m-0">Abas</h3>
            <p class="mt-1 text-muted-tx m-0" style="font-size:12px;">Painéis com aba ativa sublinhada</p>
          </div>
        </header>
        <div class="p-4">
          <div data-tabs>
            <div class="d-flex gap-1 overflow-x-auto border-bottom border-themed no-scrollbar" role="tablist">
              <button type="button" role="tab" data-tab="0" class="ua-tab d-inline-flex align-items-center gap-2 text-nowrap px-4 py-2 small fw-medium border-0 bg-transparent" style="border-bottom:2px solid transparent; margin-bottom:-1px;">
                <span data-icon="dashboard" data-icon-size="16"></span>Visão geral
              </button>
              <button type="button" role="tab" data-tab="1" class="ua-tab d-inline-flex align-items-center gap-2 text-nowrap px-4 py-2 small fw-medium border-0 bg-transparent" style="border-bottom:2px solid transparent; margin-bottom:-1px;">
                <span data-icon="bell" data-icon-size="16"></span>Atividade
              </button>
              <button type="button" role="tab" data-tab="2" class="ua-tab d-inline-flex align-items-center gap-2 text-nowrap px-4 py-2 small fw-medium border-0 bg-transparent" style="border-bottom:2px solid transparent; margin-bottom:-1px;">
                <span data-icon="settings" data-icon-size="16"></span>Configurações
              </button>
            </div>
            <div class="pt-4 small text-body" role="tabpanel">
              <div data-panel="0"><p>Resumo geral do projeto, métricas e indicadores principais em um só lugar.</p></div>
              <div data-panel="1" hidden><p>Histórico de eventos recentes, notificações e ações realizadas pela equipe.</p></div>
              <div data-panel="2" hidden><p>Ajuste preferências, integrações e permissões da sua conta.</p></div>
            </div>
          </div>
        </div>
      </section>

      <!-- ===== ACCORDION ===== -->
      <div class="row g-4">
        <section class="col-12 col-xl-6">
          <div class="surface-card rounded-4 border shadow-theme-sm h-100">
            <header class="d-flex align-items-center gap-3 border-bottom border-themed px-4 py-3 px-md-4">
              <span class="d-flex align-items-center justify-content-center rounded-2 bg-brand-subtle text-brand" style="height:2.25rem; width:2.25rem;" data-icon="chevron-down"></span>
              <div>
                <h3 class="fs-6 fw-semibold text-heading m-0">Acordeão</h3>
                <p class="mt-1 text-muted-tx m-0" style="font-size:12px;">Apenas um item aberto</p>
              </div>
            </header>
            <div class="p-4">
              <div class="overflow-hidden rounded-3 border border-themed surface-card" data-accordion>
                <div data-acc-item class="border-bottom border-themed">
                  <button type="button" aria-expanded="true" data-acc-trigger class="btn d-flex w-100 align-items-center justify-content-between gap-3 px-3 py-3 text-start small fw-medium text-heading rounded-0">
                    <span class="d-flex align-items-center gap-2"><span class="text-muted-tx" data-icon="package" data-icon-size="18"></span>O que está incluído?</span>
                    <span class="text-muted-tx" data-acc-chevron data-icon="chevron-down" data-icon-size="18" style="transition:transform .3s; transform:rotate(180deg);"></span>
                  </button>
                  <div class="ua-acc-panel" data-acc-panel style="grid-template-rows: 1fr;">
                    <div class="overflow-hidden"><div class="px-3 pb-3 small text-body">Todos os componentes de UI, temas claro e escuro, e exemplos prontos.</div></div>
                  </div>
                </div>
                <div data-acc-item class="border-bottom border-themed">
                  <button type="button" aria-expanded="false" data-acc-trigger class="btn d-flex w-100 align-items-center justify-content-between gap-3 px-3 py-3 text-start small fw-medium text-heading rounded-0">
                    <span class="d-flex align-items-center gap-2"><span class="text-muted-tx" data-icon="palette" data-icon-size="18"></span>Posso personalizar as cores?</span>
                    <span class="text-muted-tx" data-acc-chevron data-icon="chevron-down" data-icon-size="18" style="transition:transform .3s;"></span>
                  </button>
                  <div class="ua-acc-panel" data-acc-panel style="grid-template-rows: 0fr;">
                    <div class="overflow-hidden"><div class="px-3 pb-3 small text-body">Sim, todas as cores usam tokens de design configuráveis em tempo de execução.</div></div>
                  </div>
                </div>
                <div data-acc-item>
                  <button type="button" aria-expanded="false" data-acc-trigger class="btn d-flex w-100 align-items-center justify-content-between gap-3 px-3 py-3 text-start small fw-medium text-heading rounded-0">
                    <span class="d-flex align-items-center gap-2"><span class="text-muted-tx" data-icon="type" data-icon-size="18"></span>Há suporte a TypeScript?</span>
                    <span class="text-muted-tx" data-acc-chevron data-icon="chevron-down" data-icon-size="18" style="transition:transform .3s;"></span>
                  </button>
                  <div class="ua-acc-panel" data-acc-panel style="grid-template-rows: 0fr;">
                    <div class="overflow-hidden"><div class="px-3 pb-3 small text-body">Completo — todos os componentes possuem props tipadas.</div></div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>

        <section class="col-12 col-xl-6">
          <div class="surface-card rounded-4 border shadow-theme-sm h-100">
            <header class="d-flex align-items-center gap-3 border-bottom border-themed px-4 py-3 px-md-4">
              <span class="d-flex align-items-center justify-content-center rounded-2 bg-brand-subtle text-brand" style="height:2.25rem; width:2.25rem;" data-icon="chevron-down"></span>
              <div>
                <h3 class="fs-6 fw-semibold text-heading m-0">Acordeão múltiplo</h3>
                <p class="mt-1 text-muted-tx m-0" style="font-size:12px;">Vários itens abertos ao mesmo tempo</p>
              </div>
            </header>
            <div class="p-4">
              <div class="overflow-hidden rounded-3 border border-themed surface-card" data-accordion data-multiple>
                <div data-acc-item class="border-bottom border-themed">
                  <button type="button" aria-expanded="true" data-acc-trigger class="btn d-flex w-100 align-items-center justify-content-between gap-3 px-3 py-3 text-start small fw-medium text-heading rounded-0">
                    <span class="d-flex align-items-center gap-2">Entrega</span>
                    <span class="text-muted-tx" data-acc-chevron data-icon="chevron-down" data-icon-size="18" style="transition:transform .3s; transform:rotate(180deg);"></span>
                  </button>
                  <div class="ua-acc-panel" data-acc-panel style="grid-template-rows: 1fr;">
                    <div class="overflow-hidden"><div class="px-3 pb-3 small text-body">Enviamos para todo o Brasil em até 5 dias úteis.</div></div>
                  </div>
                </div>
                <div data-acc-item class="border-bottom border-themed">
                  <button type="button" aria-expanded="true" data-acc-trigger class="btn d-flex w-100 align-items-center justify-content-between gap-3 px-3 py-3 text-start small fw-medium text-heading rounded-0">
                    <span class="d-flex align-items-center gap-2">Trocas e devoluções</span>
                    <span class="text-muted-tx" data-acc-chevron data-icon="chevron-down" data-icon-size="18" style="transition:transform .3s; transform:rotate(180deg);"></span>
                  </button>
                  <div class="ua-acc-panel" data-acc-panel style="grid-template-rows: 1fr;">
                    <div class="overflow-hidden"><div class="px-3 pb-3 small text-body">Você tem até 30 dias para solicitar a troca.</div></div>
                  </div>
                </div>
                <div data-acc-item>
                  <button type="button" aria-expanded="false" data-acc-trigger class="btn d-flex w-100 align-items-center justify-content-between gap-3 px-3 py-3 text-start small fw-medium text-heading rounded-0">
                    <span class="d-flex align-items-center gap-2">Garantia</span>
                    <span class="text-muted-tx" data-acc-chevron data-icon="chevron-down" data-icon-size="18" style="transition:transform .3s;"></span>
                  </button>
                  <div class="ua-acc-panel" data-acc-panel style="grid-template-rows: 0fr;">
                    <div class="overflow-hidden"><div class="px-3 pb-3 small text-body">Todos os produtos têm garantia de 12 meses.</div></div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
      </div>

      <!-- ===== TOOLTIP ===== -->
      <section class="surface-card rounded-4 border shadow-theme-sm">
        <header class="d-flex align-items-center gap-3 border-bottom border-themed px-4 py-3 px-md-4">
          <span class="d-flex align-items-center justify-content-center rounded-2 bg-brand-subtle text-brand" style="height:2.25rem; width:2.25rem;" data-icon="info"></span>
          <div>
            <h3 class="fs-6 fw-semibold text-heading m-0">Tooltips</h3>
            <p class="mt-1 text-muted-tx m-0" style="font-size:12px;">Posicionamento em quatro direções</p>
          </div>
        </header>
        <div class="p-4">
          <div class="d-flex flex-wrap align-items-center gap-4">
            <span class="ua-tip position-relative d-inline-flex">
              <button class="btn btn-light border border-themed d-inline-flex align-items-center px-4 small fw-medium text-body" style="height:2.5rem;">Topo</button>
              <span role="tooltip" class="ua-tip-bubble position-absolute text-nowrap rounded-2 px-2 py-1 fw-medium text-white shadow-theme-md" style="z-index:30; font-size:12px; background:#101828; opacity:0; transition:opacity .15s; pointer-events:none; bottom:100%; left:50%; margin-bottom:.5rem; transform:translateX(-50%);">Dica no topo</span>
            </span>
            <span class="ua-tip position-relative d-inline-flex">
              <button class="btn btn-light border border-themed d-inline-flex align-items-center px-4 small fw-medium text-body" style="height:2.5rem;">Abaixo</button>
              <span role="tooltip" class="ua-tip-bubble position-absolute text-nowrap rounded-2 px-2 py-1 fw-medium text-white shadow-theme-md" style="z-index:30; font-size:12px; background:#101828; opacity:0; transition:opacity .15s; pointer-events:none; top:100%; left:50%; margin-top:.5rem; transform:translateX(-50%);">Dica embaixo</span>
            </span>
            <span class="ua-tip position-relative d-inline-flex">
              <button class="btn btn-light border border-themed d-inline-flex align-items-center px-4 small fw-medium text-body" style="height:2.5rem;">Esquerda</button>
              <span role="tooltip" class="ua-tip-bubble position-absolute text-nowrap rounded-2 px-2 py-1 fw-medium text-white shadow-theme-md" style="z-index:30; font-size:12px; background:#101828; opacity:0; transition:opacity .15s; pointer-events:none; right:100%; top:50%; margin-right:.5rem; transform:translateY(-50%);">Dica à esquerda</span>
            </span>
            <span class="ua-tip position-relative d-inline-flex">
              <button class="btn btn-light border border-themed d-inline-flex align-items-center px-4 small fw-medium text-body" style="height:2.5rem;">Direita</button>
              <span role="tooltip" class="ua-tip-bubble position-absolute text-nowrap rounded-2 px-2 py-1 fw-medium text-white shadow-theme-md" style="z-index:30; font-size:12px; background:#101828; opacity:0; transition:opacity .15s; pointer-events:none; left:100%; top:50%; margin-left:.5rem; transform:translateY(-50%);">Dica à direita</span>
            </span>
            <span class="ua-tip position-relative d-inline-flex">
              <span class="d-inline-flex h-100 align-items-center justify-content-center rounded-2 text-muted-tx" style="height:2.5rem; width:2.5rem;" tabindex="0" data-icon="help" data-icon-size="18"></span>
              <span role="tooltip" class="ua-tip-bubble position-absolute text-nowrap rounded-2 px-2 py-1 fw-medium text-white shadow-theme-md" style="z-index:30; font-size:12px; background:#101828; opacity:0; transition:opacity .15s; pointer-events:none; bottom:100%; left:50%; margin-bottom:.5rem; transform:translateX(-50%);">Mais informações</span>
            </span>
          </div>
        </div>
      </section>

      <!-- ===== STEPS ===== -->
      <section class="surface-card rounded-4 border shadow-theme-sm">
        <header class="d-flex align-items-center gap-3 border-bottom border-themed px-4 py-3 px-md-4">
          <span class="d-flex align-items-center justify-content-center rounded-2 bg-brand-subtle text-brand" style="height:2.25rem; width:2.25rem;" data-icon="check"></span>
          <div>
            <h3 class="fs-6 fw-semibold text-heading m-0">Etapas</h3>
            <p class="mt-1 text-muted-tx m-0" style="font-size:12px;">Stepper horizontal com estados</p>
          </div>
        </header>
        <div class="p-4">
          <ol class="d-flex w-100 align-items-start list-unstyled m-0" data-steps data-current="2"></ol>
          <div class="mt-4 d-flex justify-content-center gap-3">
            <button data-step-prev class="btn btn-light border border-themed d-inline-flex align-items-center px-4 small fw-medium text-body" style="height:2.25rem;">Anterior</button>
            <button data-step-next class="btn btn-brand d-inline-flex align-items-center px-4 small fw-medium" style="height:2.25rem;">Próximo</button>
          </div>
        </div>
      </section>

      <div class="row g-4">
        <!-- ===== RATE ===== -->
        <section class="col-12 col-xl-6">
          <div class="surface-card rounded-4 border shadow-theme-sm h-100">
            <header class="d-flex align-items-center gap-3 border-bottom border-themed px-4 py-3 px-md-4">
              <span class="d-flex align-items-center justify-content-center rounded-2 bg-brand-subtle text-brand" style="height:2.25rem; width:2.25rem;" data-icon="star"></span>
              <div>
                <h3 class="fs-6 fw-semibold text-heading m-0">Avaliação</h3>
                <p class="mt-1 text-muted-tx m-0" style="font-size:12px;">Estrelas com prévia no hover</p>
              </div>
            </header>
            <div class="p-4">
              <div class="d-flex flex-column gap-4">
                <div class="d-flex align-items-center gap-3">
                  <div class="d-inline-flex align-items-center gap-1" role="radiogroup" data-rate data-value="3" data-size="24"></div>
                  <span class="small text-muted-tx" data-rate-label>3 de 5</span>
                </div>
                <div class="d-flex align-items-center gap-3 border-top border-themed pt-4">
                  <span class="small text-body">Somente leitura:</span>
                  <div class="d-inline-flex align-items-center gap-1" role="radiogroup" data-rate data-value="4" data-size="18" data-readonly></div>
                </div>
              </div>
            </div>
          </div>
        </section>

        <!-- ===== TAG INPUT ===== -->
        <section class="col-12 col-xl-6">
          <div class="surface-card rounded-4 border shadow-theme-sm h-100">
            <header class="d-flex align-items-center gap-3 border-bottom border-themed px-4 py-3 px-md-4">
              <span class="d-flex align-items-center justify-content-center rounded-2 bg-brand-subtle text-brand" style="height:2.25rem; width:2.25rem;" data-icon="tag"></span>
              <div>
                <h3 class="fs-6 fw-semibold text-heading m-0">Entrada de tags</h3>
                <p class="mt-1 text-muted-tx m-0" style="font-size:12px;">Digite e pressione Enter</p>
              </div>
            </header>
            <div class="p-4">
              <div class="d-flex flex-wrap align-items-center gap-1 rounded-2 border border-themed px-2 py-1 focus-ring" style="min-height:2.75rem; background:var(--tx-card-bg);" data-taginput>
                <input type="text" placeholder="Adicionar tecnologia…" class="flex-fill bg-transparent border-0 px-1 small text-body" style="height:1.75rem; min-width:6rem; outline:none;" data-tag-field />
              </div>
              <p class="mt-2 text-muted-tx" style="font-size:12px;"><span data-tag-count>0</span> tag(s) · use Backspace para remover a última</p>
            </div>
          </div>
        </section>
      </div>

      <!-- ===== BADGES ===== -->
      <section class="surface-card rounded-4 border shadow-theme-sm">
        <header class="d-flex align-items-center gap-3 border-bottom border-themed px-4 py-3 px-md-4">
          <span class="d-flex align-items-center justify-content-center rounded-2 bg-brand-subtle text-brand" style="height:2.25rem; width:2.25rem;" data-icon="tag"></span>
          <div>
            <h3 class="fs-6 fw-semibold text-heading m-0">Badges</h3>
            <p class="mt-1 text-muted-tx m-0" style="font-size:12px;">Variantes soft e solid</p>
          </div>
        </header>
        <div class="p-4">
          <div class="d-flex flex-column gap-4">
            <div class="d-flex flex-wrap gap-2">
              <span class="d-inline-flex align-items-center gap-2 rounded-pill px-2 py-1 fw-medium text-brand" style="font-size:12px; background:rgba(70,95,255,.1);">Primário</span>
              <span class="d-inline-flex align-items-center gap-2 rounded-pill px-2 py-1 fw-medium" style="font-size:12px; background:rgba(18,183,106,.1); color:var(--color-success-500);">Sucesso</span>
              <span class="d-inline-flex align-items-center gap-2 rounded-pill px-2 py-1 fw-medium" style="font-size:12px; background:rgba(247,144,9,.1); color:var(--color-warning-500);">Aviso</span>
              <span class="d-inline-flex align-items-center gap-2 rounded-pill px-2 py-1 fw-medium" style="font-size:12px; background:rgba(240,68,56,.1); color:var(--color-error-500);">Erro</span>
              <span class="d-inline-flex align-items-center gap-2 rounded-pill px-2 py-1 fw-medium text-body" style="font-size:12px; background:var(--tx-border-subtle);">Neutro</span>
            </div>
            <div class="d-flex flex-wrap gap-2">
              <span class="d-inline-flex align-items-center gap-2 rounded-pill px-2 py-1 fw-medium bg-brand text-white" style="font-size:12px;">Primário</span>
              <span class="d-inline-flex align-items-center gap-2 rounded-pill px-2 py-1 fw-medium text-white" style="font-size:12px; background:var(--color-success-500);">Sucesso</span>
              <span class="d-inline-flex align-items-center gap-2 rounded-pill px-2 py-1 fw-medium text-white" style="font-size:12px; background:var(--color-warning-500);">Aviso</span>
              <span class="d-inline-flex align-items-center gap-2 rounded-pill px-2 py-1 fw-medium text-white" style="font-size:12px; background:var(--color-error-500);">Erro</span>
              <span class="d-inline-flex align-items-center gap-2 rounded-pill px-2 py-1 fw-medium text-white" style="font-size:12px; background:#667085;">Neutro</span>
            </div>
            <div class="d-flex flex-wrap gap-2 border-top border-themed pt-4">
              <span class="d-inline-flex align-items-center gap-2 rounded-pill px-2 py-1 fw-medium" style="font-size:12px; background:rgba(18,183,106,.1); color:var(--color-success-500);"><span class="rounded-circle" style="height:.375rem; width:.375rem; background:var(--color-success-500);"></span>Online</span>
              <span class="d-inline-flex align-items-center gap-2 rounded-pill px-2 py-1 fw-medium" style="font-size:12px; background:rgba(247,144,9,.1); color:var(--color-warning-500);"><span class="rounded-circle" style="height:.375rem; width:.375rem; background:var(--color-warning-500);"></span>Pendente</span>
              <span class="d-inline-flex align-items-center gap-2 rounded-pill px-2 py-1 fw-medium text-body" style="font-size:12px; background:var(--tx-border-subtle);"><span class="rounded-circle" style="height:.375rem; width:.375rem; background:#98a2b3;"></span>Offline</span>
              <span class="d-inline-flex align-items-center gap-2 rounded-pill px-2 py-1 fw-medium text-brand" style="font-size:12px; background:rgba(70,95,255,.1);"><span data-icon="star" data-icon-size="12" data-icon-sw="2.2"></span>Premium</span>
              <span class="d-inline-flex align-items-center gap-2 rounded-pill px-2 py-1 fw-medium" style="font-size:12px; background:rgba(18,183,106,.1); color:var(--color-success-500);"><span data-icon="check" data-icon-size="12" data-icon-sw="2.2"></span>Verificado</span>
            </div>
          </div>
        </div>
      </section>

      <!-- ===== AVATARS ===== -->
      <section class="surface-card rounded-4 border shadow-theme-sm">
        <header class="d-flex align-items-center gap-3 border-bottom border-themed px-4 py-3 px-md-4">
          <span class="d-flex align-items-center justify-content-center rounded-2 bg-brand-subtle text-brand" style="height:2.25rem; width:2.25rem;" data-icon="user"></span>
          <div>
            <h3 class="fs-6 fw-semibold text-heading m-0">Avatares</h3>
            <p class="mt-1 text-muted-tx m-0" style="font-size:12px;">Iniciais, status e grupo empilhado</p>
          </div>
        </header>
        <div class="p-4">
          <div class="d-flex flex-column gap-4">
            <div class="d-flex align-items-end gap-3">
              <span class="d-inline-flex flex-shrink-0 align-items-center justify-content-center rounded-circle bg-brand fw-bold text-white" style="height:1.75rem; width:1.75rem; font-size:10px;">AS</span>
              <span class="d-inline-flex flex-shrink-0 align-items-center justify-content-center rounded-circle bg-brand fw-bold text-white" style="height:2.25rem; width:2.25rem; font-size:12px;">BC</span>
              <span class="d-inline-flex flex-shrink-0 align-items-center justify-content-center rounded-circle bg-brand fw-bold text-white" style="height:2.75rem; width:2.75rem; font-size:14px;">CD</span>
              <span class="d-inline-flex flex-shrink-0 align-items-center justify-content-center rounded-circle bg-brand fw-bold text-white" style="height:3.5rem; width:3.5rem; font-size:16px;">DL</span>
              <span class="d-inline-flex flex-shrink-0 align-items-center justify-content-center rounded-circle bg-brand fw-bold text-white" style="height:4rem; width:4rem; font-size:18px;">EM</span>
            </div>
            <div class="d-flex align-items-center gap-5 border-top border-themed pt-4">
              <div class="d-flex align-items-center gap-3">
                <span class="position-relative d-inline-flex flex-shrink-0">
                  <span class="d-flex align-items-center justify-content-center rounded-circle bg-brand fw-bold text-white" style="height:2.75rem; width:2.75rem; font-size:14px;">MR</span>
                  <span class="position-absolute bottom-0 end-0 rounded-circle" style="height:.75rem; width:.75rem; border:2px solid var(--tx-card-bg); background:var(--color-success-500);"></span>
                </span>
                <div>
                  <p class="small fw-medium text-heading m-0">Marina Reis</p>
                  <p class="text-muted-tx m-0" style="font-size:12px;">Online · Produto</p>
                </div>
              </div>
              <span class="position-relative d-inline-flex flex-shrink-0">
                <span class="d-flex align-items-center justify-content-center rounded-circle bg-brand fw-bold text-white" style="height:2.75rem; width:2.75rem; font-size:14px;">JP</span>
                <span class="position-absolute bottom-0 end-0 rounded-circle" style="height:.75rem; width:.75rem; border:2px solid var(--tx-card-bg); background:var(--color-error-500);"></span>
              </span>
              <span class="position-relative d-inline-flex flex-shrink-0">
                <span class="d-flex align-items-center justify-content-center rounded-circle bg-brand fw-bold text-white" style="height:2.75rem; width:2.75rem; font-size:14px;">LS</span>
                <span class="position-absolute bottom-0 end-0 rounded-circle" style="height:.75rem; width:.75rem; border:2px solid var(--tx-card-bg); background:#98a2b3;"></span>
              </span>
            </div>
            <div class="border-top border-themed pt-4">
              <p class="mb-3 fw-semibold text-uppercase text-muted-tx" style="font-size:12px; letter-spacing:.05em;">Grupo empilhado</p>
              <div class="d-flex">
                <span class="d-flex align-items-center justify-content-center rounded-circle bg-brand fw-bold text-white" style="height:2.75rem; width:2.75rem; font-size:14px; border:2px solid var(--tx-card-bg);">MC</span>
                <span class="d-flex align-items-center justify-content-center rounded-circle bg-brand fw-bold text-white" style="height:2.75rem; width:2.75rem; font-size:14px; border:2px solid var(--tx-card-bg); margin-left:-.5rem;">LP</span>
                <span class="d-flex align-items-center justify-content-center rounded-circle bg-brand fw-bold text-white" style="height:2.75rem; width:2.75rem; font-size:14px; border:2px solid var(--tx-card-bg); margin-left:-.5rem;">AS</span>
                <span class="d-flex align-items-center justify-content-center rounded-circle bg-brand fw-bold text-white" style="height:2.75rem; width:2.75rem; font-size:14px; border:2px solid var(--tx-card-bg); margin-left:-.5rem;">RL</span>
                <span class="d-flex align-items-center justify-content-center rounded-circle fw-bold text-body" style="height:2.75rem; width:2.75rem; font-size:14px; border:2px solid var(--tx-card-bg); margin-left:-.5rem; background:var(--tx-border);">+5</span>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- ===== SKELETON ===== -->
      <section class="surface-card rounded-4 border shadow-theme-sm">
        <header class="d-flex align-items-center justify-content-between gap-3 border-bottom border-themed px-4 py-3 px-md-4">
          <div class="d-flex align-items-center gap-3">
            <span class="d-flex align-items-center justify-content-center rounded-2 bg-brand-subtle text-brand" style="height:2.25rem; width:2.25rem;" data-icon="grid"></span>
            <div>
              <h3 class="fs-6 fw-semibold text-heading m-0">Skeleton</h3>
              <p class="mt-1 text-muted-tx m-0" style="font-size:12px;">Placeholders de carregamento</p>
            </div>
          </div>
          <button data-skeleton-toggle class="btn btn-light border border-themed d-inline-flex align-items-center gap-2 px-3 small fw-medium text-body" style="height:2.25rem;">
            <span data-icon="reset" data-icon-size="15"></span><span data-skeleton-label>Mostrar conteúdo</span>
          </button>
        </header>
        <div class="p-4">
          <div data-skeleton-loading>
            <div class="d-flex flex-column gap-4">
              <div class="d-flex align-items-center gap-3">
                <div class="ua-skeleton rounded-circle" style="width:48px; height:48px;"></div>
                <div class="flex-fill d-flex flex-column gap-2">
                  <div class="ua-skeleton rounded-2" style="width:40%; height:.875rem;"></div>
                  <div class="ua-skeleton rounded-2" style="width:25%; height:.875rem;"></div>
                </div>
              </div>
              <div class="ua-skeleton rounded-3 w-100" style="height:120px;"></div>
              <div class="d-flex flex-column gap-2">
                <div class="ua-skeleton rounded-2 w-100" style="height:.875rem;"></div>
                <div class="ua-skeleton rounded-2" style="width:90%; height:.875rem;"></div>
                <div class="ua-skeleton rounded-2" style="width:75%; height:.875rem;"></div>
              </div>
            </div>
          </div>
          <div data-skeleton-content hidden>
            <div class="d-flex flex-column gap-4">
              <div class="d-flex align-items-center gap-3">
                <span class="d-inline-flex flex-shrink-0 align-items-center justify-content-center rounded-circle bg-brand fw-bold text-white" style="height:3.5rem; width:3.5rem; font-size:16px;">TP</span>
                <div>
                  <p class="small fw-semibold text-heading m-0">Equipe de Produto</p>
                  <p class="text-muted-tx m-0" style="font-size:12px;">12 membros ativos</p>
                </div>
              </div>
              <div class="d-flex align-items-center justify-content-center rounded-3 bg-brand-subtle small fw-medium text-brand" style="height:120px;">Conteúdo carregado</div>
              <p class="small text-body">O conteúdo real substitui os placeholders assim que os dados terminam de carregar, evitando saltos de layout.</p>
            </div>
          </div>
        </div>
      </section>
    </div>
@endsection

@push('scripts')
@verbatim
  <script>
    // ----- Render inline icons via [data-icon] -----
    document.querySelectorAll('[data-icon]').forEach((el) => {
      const name = el.getAttribute('data-icon');
      const size = parseInt(el.getAttribute('data-icon-size') || '20', 10);
      const sw = parseFloat(el.getAttribute('data-icon-sw') || '1.8');
      el.innerHTML = icon(name, { size, strokeWidth: sw });
    });

    // ----- Tabs -----
    document.querySelectorAll('[data-tabs]').forEach((root) => {
      const tabs = root.querySelectorAll('[data-tab]');
      const panels = root.querySelectorAll('[data-panel]');
      function select(idx) {
        tabs.forEach((t) => {
          const active = t.getAttribute('data-tab') === String(idx);
          t.setAttribute('aria-selected', active ? 'true' : 'false');
          t.style.borderBottomColor = active ? 'var(--color-brand-500)' : 'transparent';
          t.style.color = active ? 'var(--color-brand-500)' : 'var(--tx-text-muted)';
        });
        panels.forEach((p) => { p.hidden = p.getAttribute('data-panel') !== String(idx); });
      }
      tabs.forEach((t) => t.addEventListener('click', () => select(t.getAttribute('data-tab'))));
      select(0);
    });

    // ----- Accordion -----
    document.querySelectorAll('[data-accordion]').forEach((root) => {
      const multiple = root.hasAttribute('data-multiple');
      const items = Array.from(root.querySelectorAll('[data-acc-item]'));
      function setOpen(item, open) {
        const trigger = item.querySelector('[data-acc-trigger]');
        const panel = item.querySelector('[data-acc-panel]');
        const chevron = item.querySelector('[data-acc-chevron]');
        trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
        panel.style.gridTemplateRows = open ? '1fr' : '0fr';
        chevron.style.transform = open ? 'rotate(180deg)' : '';
      }
      items.forEach((item) => {
        const trigger = item.querySelector('[data-acc-trigger]');
        trigger.addEventListener('click', () => {
          const isOpen = trigger.getAttribute('aria-expanded') === 'true';
          if (multiple) {
            setOpen(item, !isOpen);
          } else {
            items.forEach((other) => setOpen(other, other === item ? !isOpen : false));
          }
        });
      });
    });

    // ----- Steps -----
    document.querySelectorAll('[data-steps]').forEach((root) => {
      const STEPS = [
        { label: 'Carrinho', description: 'Itens selecionados' },
        { label: 'Endereço', description: 'Entrega' },
        { label: 'Pagamento', description: 'Cartão ou Pix' },
        { label: 'Confirmação', description: 'Pedido feito' },
      ];
      let current = parseInt(root.getAttribute('data-current') || '1', 10);
      const section = root.closest('section');
      const prevBtn = section.querySelector('[data-step-prev]');
      const nextBtn = section.querySelector('[data-step-next]');
      function render() {
        root.innerHTML = STEPS.map((s, i) => {
          const n = i + 1;
          const done = n < current;
          const active = n === current;
          const last = i === STEPS.length - 1;
          const circleStyle = done
            ? 'border-color:var(--color-brand-500); background:var(--color-brand-500); color:#fff;'
            : active
              ? 'border-color:var(--color-brand-500); background:var(--color-brand-50); color:var(--color-brand-600);'
              : 'border-color:var(--tx-border); background:var(--tx-card-bg); color:var(--tx-text-muted);';
          const inner = done ? icon('check', { size: 18, strokeWidth: 2.5 }) : n;
          const labelCls = active || done ? 'text-heading' : 'text-muted-tx';
          const connector = last ? '' : `<div class="mt-4 flex-fill rounded-pill" style="height:2px; background:${done ? 'var(--color-brand-500)' : 'var(--tx-border)'};"></div>`;
          return `<li class="d-flex align-items-start ${last ? '' : 'flex-fill'}">
            <div class="d-flex flex-column align-items-center">
              <button type="button" data-step-n="${n}" class="btn d-flex flex-shrink-0 align-items-center justify-content-center rounded-circle small fw-semibold p-0" style="height:2.5rem; width:2.5rem; border:2px solid; ${circleStyle}">${inner}</button>
              <div class="mt-2 text-center" style="max-width:8rem;">
                <p class="fw-medium ${labelCls} m-0" style="font-size:12px;">${s.label}</p>
                <p class="mt-1 text-muted-tx m-0" style="font-size:11px;">${s.description}</p>
              </div>
            </div>${connector}</li>`;
        }).join('');
        root.querySelectorAll('[data-step-n]').forEach((btn) => {
          btn.addEventListener('click', () => { current = parseInt(btn.getAttribute('data-step-n'), 10); render(); });
        });
        prevBtn.disabled = current === 1;
        nextBtn.disabled = current === STEPS.length;
      }
      prevBtn.addEventListener('click', () => { current = Math.max(1, current - 1); render(); });
      nextBtn.addEventListener('click', () => { current = Math.min(STEPS.length, current + 1); render(); });
      render();
    });

    // ----- Rate -----
    document.querySelectorAll('[data-rate]').forEach((root) => {
      const max = 5;
      const size = parseInt(root.getAttribute('data-size') || '24', 10);
      const readonly = root.hasAttribute('data-readonly');
      let value = parseInt(root.getAttribute('data-value') || '0', 10);
      let hover = 0;
      const section = root.closest('section');
      const label = section ? section.querySelector('[data-rate-label]') : null;
      function render() {
        const display = hover || value;
        root.innerHTML = Array.from({ length: max }, (_, i) => i + 1).map((n) => {
          const filled = n <= display;
          const starColor = filled ? 'var(--color-warning-500)' : '#d0d5dd';
          const cursor = readonly ? 'default' : 'pointer';
          return `<button type="button" data-star="${n}" aria-label="${n} de ${max}" class="btn p-0" style="cursor:${cursor}; color:${starColor};"><span style="display:inline-flex; ${filled ? 'fill:currentColor;' : ''}">${icon('star', { size })}</span></button>`;
        }).join('');
        root.querySelectorAll('[data-star] svg').forEach((svg) => { svg.setAttribute('fill', 'currentColor'); });
        root.querySelectorAll('[data-star]').forEach((btn) => {
          const n = parseInt(btn.getAttribute('data-star'), 10);
          const filled = n <= display;
          const svg = btn.querySelector('svg');
          if (svg) svg.setAttribute('fill', filled ? 'currentColor' : 'transparent');
          if (readonly) return;
          btn.addEventListener('click', () => { value = n; if (label) label.textContent = `${value} de ${max}`; render(); });
          btn.addEventListener('mouseenter', () => { hover = n; render(); });
          btn.addEventListener('mouseleave', () => { hover = 0; render(); });
        });
      }
      render();
    });

    // ----- Tag input -----
    document.querySelectorAll('[data-taginput]').forEach((root) => {
      const field = root.querySelector('[data-tag-field]');
      const section = root.closest('section');
      const counter = section ? section.querySelector('[data-tag-count]') : null;
      let tags = ['HTML', 'Bootstrap', 'JavaScript'];
      function chip(t) {
        return `<span class="d-inline-flex align-items-center gap-1 rounded-2 py-1 ps-2 pe-1 fw-medium text-brand" style="font-size:12px; background:rgba(70,95,255,.1);">${t}<button type="button" data-tag-remove="${t}" aria-label="Remover ${t}" class="btn p-0 d-inline-flex text-brand" style="line-height:1;">${icon('x', { size: 12, strokeWidth: 2.5 })}</button></span>`;
      }
      function render() {
        root.querySelectorAll('[data-tag-chip]').forEach((c) => c.remove());
        tags.forEach((t) => {
          const tpl = document.createElement('template');
          tpl.innerHTML = chip(t).trim();
          const node = tpl.content.firstChild;
          node.setAttribute('data-tag-chip', '');
          root.insertBefore(node, field);
        });
        field.placeholder = tags.length === 0 ? 'Adicionar tecnologia…' : '';
        if (counter) counter.textContent = tags.length;
      }
      function addTag(raw) {
        const t = raw.trim();
        if (!t || tags.includes(t)) return;
        tags.push(t);
        field.value = '';
        render();
      }
      function removeTag(t) { tags = tags.filter((x) => x !== t); render(); }
      field.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ',') {
          e.preventDefault();
          addTag(field.value);
        } else if (e.key === 'Backspace' && field.value === '' && tags.length > 0) {
          removeTag(tags[tags.length - 1]);
        }
      });
      field.addEventListener('blur', () => addTag(field.value));
      root.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-tag-remove]');
        if (btn) removeTag(btn.getAttribute('data-tag-remove'));
      });
      render();
    });

    // ----- Skeleton toggle -----
    document.querySelectorAll('[data-skeleton-toggle]').forEach((btn) => {
      const section = btn.closest('section');
      const loadingEl = section.querySelector('[data-skeleton-loading]');
      const contentEl = section.querySelector('[data-skeleton-content]');
      const label = btn.querySelector('[data-skeleton-label]');
      let loading = true;
      btn.addEventListener('click', () => {
        loading = !loading;
        loadingEl.hidden = !loading;
        contentEl.hidden = loading;
        label.textContent = loading ? 'Mostrar conteúdo' : 'Mostrar loading';
      });
    });
  </script>
@endverbatim
@endpush
