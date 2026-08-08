@extends('layouts.app')

@section('content')
    <div class="d-flex flex-column gap-4">
      <div>
        <h1 class="fw-bold text-heading" style="font-size:30px;">Tipografia</h1>
        <p class="mt-1 small text-muted-tx">Sistema editorial completo com escala, pesos e cores.</p>
      </div>

      <section class="surface-card rounded-4 border shadow-theme-sm">
        <header class="border-bottom border-themed px-4 py-3 px-md-4">
          <h3 class="fs-6 fw-semibold text-heading m-0">Títulos</h3>
        </header>
        <div class="d-flex flex-column gap-3 p-4">
          <div class="d-flex align-items-baseline justify-content-between border-bottom border-themed pb-3"><h1 class="fw-bold text-heading m-0" style="font-size:36px;">Heading 1</h1><code class="rounded px-2 py-1 text-muted-tx" style="font-size:12px; background:var(--tx-border-subtle);">h1 36px</code></div>
          <div class="d-flex align-items-baseline justify-content-between border-bottom border-themed pb-3"><h2 class="fw-bold text-heading m-0" style="font-size:30px;">Heading 2</h2><code class="rounded px-2 py-1 text-muted-tx" style="font-size:12px; background:var(--tx-border-subtle);">h2 30px</code></div>
          <div class="d-flex align-items-baseline justify-content-between border-bottom border-themed pb-3"><h3 class="fw-bold text-heading m-0 fs-2">Heading 3</h3><code class="rounded px-2 py-1 text-muted-tx" style="font-size:12px; background:var(--tx-border-subtle);">h3.fs-2</code></div>
          <div class="d-flex align-items-baseline justify-content-between border-bottom border-themed pb-3"><h4 class="fw-bold text-heading m-0 fs-3">Heading 4</h4><code class="rounded px-2 py-1 text-muted-tx" style="font-size:12px; background:var(--tx-border-subtle);">h4.fs-3</code></div>
          <div class="d-flex align-items-baseline justify-content-between border-bottom border-themed pb-3"><h5 class="fw-bold text-heading m-0 fs-4">Heading 5</h5><code class="rounded px-2 py-1 text-muted-tx" style="font-size:12px; background:var(--tx-border-subtle);">h5.fs-4</code></div>
          <div class="d-flex align-items-baseline justify-content-between"><h6 class="fw-bold text-heading m-0 fs-6">Heading 6</h6><code class="rounded px-2 py-1 text-muted-tx" style="font-size:12px; background:var(--tx-border-subtle);">h6.fs-6</code></div>
        </div>
      </section>

      <section class="surface-card rounded-4 border shadow-theme-sm">
        <header class="border-bottom border-themed px-4 py-3 px-md-4">
          <h3 class="fs-6 fw-semibold text-heading m-0">Pesos & estilos</h3>
        </header>
        <div class="d-flex flex-column gap-2 p-4 fs-6">
          <p class="fw-light text-heading m-0">Light — 300</p>
          <p class="fw-normal text-heading m-0">Normal — 400</p>
          <p class="fw-medium text-heading m-0">Medium — 500</p>
          <p class="fw-semibold text-heading m-0">Semibold — 600</p>
          <p class="fw-bold text-heading m-0">Bold — 700</p>
          <p class="fst-italic text-body m-0">Texto em itálico</p>
          <p class="text-uppercase text-body m-0">uppercase text</p>
          <p class="text-body m-0">Texto com <mark class="px-1" style="background:var(--color-warning-500); color:#fff;">destaque</mark></p>
        </div>
      </section>

      <section class="surface-card rounded-4 border shadow-theme-sm">
        <header class="border-bottom border-themed px-4 py-3 px-md-4">
          <h3 class="fs-6 fw-semibold text-heading m-0">Cores de texto</h3>
        </header>
        <div class="row g-3 p-4">
          <div class="col-6 col-sm-3"><div class="rounded-2 border border-themed p-3"><p class="fs-6 fw-semibold text-brand m-0">Primary</p></div></div>
          <div class="col-6 col-sm-3"><div class="rounded-2 border border-themed p-3"><p class="fs-6 fw-semibold m-0" style="color:var(--color-success-500);">Success</p></div></div>
          <div class="col-6 col-sm-3"><div class="rounded-2 border border-themed p-3"><p class="fs-6 fw-semibold m-0" style="color:var(--color-warning-500);">Warning</p></div></div>
          <div class="col-6 col-sm-3"><div class="rounded-2 border border-themed p-3"><p class="fs-6 fw-semibold m-0" style="color:var(--color-error-500);">Danger</p></div></div>
          <div class="col-6 col-sm-3"><div class="rounded-2 border border-themed p-3"><p class="fs-6 fw-semibold m-0" style="color:var(--color-blue-light-500);">Info</p></div></div>
          <div class="col-6 col-sm-3"><div class="rounded-2 border border-themed p-3"><p class="fs-6 fw-semibold text-heading m-0">Heading</p></div></div>
          <div class="col-6 col-sm-3"><div class="rounded-2 border border-themed p-3"><p class="fs-6 fw-semibold text-body m-0">Body</p></div></div>
          <div class="col-6 col-sm-3"><div class="rounded-2 border border-themed p-3"><p class="fs-6 fw-semibold text-muted-tx m-0">Muted</p></div></div>
        </div>
      </section>
    </div>
@endsection
