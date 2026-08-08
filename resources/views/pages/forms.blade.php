@extends('layouts.app')

@section('content')
    <div class="d-flex flex-column gap-4">
      <div>
        <h1 class="fw-bold text-heading" style="font-size:30px;">Formulários</h1>
        <p class="mt-1 small text-muted-tx">Inputs, selects, checkboxes e validação inline.</p>
      </div>

      <div class="row g-4">
        <section class="col-12 col-xl-6">
          <div class="surface-card rounded-4 border shadow-theme-sm h-100">
            <header class="border-bottom border-themed px-4 py-3 px-md-4">
              <h3 class="fs-6 fw-semibold text-heading m-0">Dados pessoais</h3>
              <p class="mt-1 text-muted-tx m-0" style="font-size:12px;">Preencha as informações do cliente</p>
            </header>
            <form id="form-personal" class="d-flex flex-column gap-4 p-4">
              <div class="row g-3">
                <div class="col-12 col-sm-6">
                  <label class="mb-2 d-block small fw-medium text-heading">Nome <span style="color:var(--color-error-500);">*</span></label>
                  <input type="text" placeholder="João da Silva" class="form-control surface-card border-themed text-body" style="height:2.75rem;" />
                </div>
                <div class="col-12 col-sm-6">
                  <label class="mb-2 d-block small fw-medium text-heading">Email</label>
                  <input type="email" placeholder="email@@exemplo.com" class="form-control surface-card border-themed text-body" style="height:2.75rem;" />
                </div>
              </div>
              <div>
                <label class="mb-2 d-block small fw-medium text-heading">País</label>
                <select class="form-select surface-card border-themed text-body" style="height:2.75rem;">
                  <option>Brasil</option><option>Portugal</option><option>Estados Unidos</option>
                </select>
              </div>
              <div>
                <label class="mb-2 d-block small fw-medium text-heading">Mensagem</label>
                <textarea rows="4" placeholder="Escreva aqui..." class="form-control surface-card border-themed text-body"></textarea>
              </div>
              <div class="d-flex justify-content-end gap-2 border-top border-themed pt-4">
                <button type="button" class="btn btn-light border border-themed px-4 fw-medium text-body" style="height:2.5rem;">Cancelar</button>
                <button type="submit" class="btn btn-brand d-inline-flex align-items-center gap-2 px-4 fw-medium" style="height:2.5rem;">Salvar</button>
              </div>
            </form>
          </div>
        </section>

        <section class="col-12 col-xl-6">
          <div class="surface-card rounded-4 border shadow-theme-sm h-100">
            <header class="border-bottom border-themed px-4 py-3 px-md-4">
              <h3 class="fs-6 fw-semibold text-heading m-0">Variações de input</h3>
            </header>
            <div class="d-flex flex-column gap-4 p-4">
              <div>
                <label class="mb-2 d-block small fw-medium text-heading">Padrão</label>
                <input placeholder="Texto..." class="form-control surface-card border-themed" style="height:2.75rem;" />
              </div>
              <div>
                <label class="mb-2 d-block small fw-medium text-heading">Com sucesso</label>
                <input value="João da Silva" class="form-control is-valid" style="height:2.75rem; border-color:var(--color-success-500); background:rgba(18,183,106,.06);" />
                <p class="mt-1 m-0" style="font-size:12px; color:var(--color-success-500);">Tudo certo!</p>
              </div>
              <div>
                <label class="mb-2 d-block small fw-medium text-heading">Com erro</label>
                <input value="invalid@@" class="form-control is-invalid" style="height:2.75rem; border-color:var(--color-error-500); background:rgba(240,68,56,.06);" />
                <p class="mt-1 m-0" style="font-size:12px; color:var(--color-error-500);">Email inválido</p>
              </div>
              <div>
                <label class="mb-2 d-block small fw-medium text-heading">Desabilitado</label>
                <input value="Bloqueado" disabled class="form-control border-themed text-muted-tx" style="height:2.75rem; background:var(--tx-border-subtle); cursor:not-allowed;" />
              </div>
            </div>
          </div>
        </section>
      </div>
    </div>
@endsection

@push('scripts')
@verbatim
  <script>
    document.getElementById('form-personal').addEventListener('submit', (e) => {
      e.preventDefault();
      notify('Formulário salvo com sucesso!', 'success');
    });
  </script>
@endverbatim
@endpush
