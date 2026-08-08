@extends('layouts.app', ['pageTitle' => 'Arquivos'])

@section('content')
    <div class="d-flex flex-column gap-4">
      <!-- Toolbar -->
      <div class="d-flex flex-column gap-4 flex-lg-row align-items-lg-center justify-content-lg-between">
        <div class="d-flex align-items-center gap-2 small">
          <button class="btn btn-link p-0 fw-medium text-body text-decoration-none">Início</button>
          <span id="crumb-icon" class="text-muted-tx"></span>
          <span class="fw-semibold text-heading">Meus arquivos</span>
        </div>
        <div class="d-flex align-items-center gap-2">
          <div class="d-inline-flex rounded-2 border border-themed p-1">
            <button id="view-grid" class="btn d-flex align-items-center justify-content-center rounded-1 p-0" style="height:2rem; width:2rem;" aria-label="Visualização em grade"></button>
            <button id="view-list" class="btn d-flex align-items-center justify-content-center rounded-1 p-0" style="height:2rem; width:2rem;" aria-label="Visualização em lista"></button>
          </div>
          <button id="upload-open" class="btn btn-brand d-inline-flex align-items-center gap-2 px-4 fw-medium" style="height:2.5rem;"></button>
        </div>
      </div>

      <!-- Storage usage -->
      <div class="surface-card rounded-4 border p-4 shadow-theme-sm">
        <div class="d-flex align-items-center justify-content-between">
          <div class="d-flex align-items-center gap-3">
            <span class="d-flex align-items-center justify-content-center rounded-3 bg-brand-subtle text-brand" style="height:2.5rem; width:2.5rem;" id="storage-icon"></span>
            <div>
              <p class="small fw-semibold text-heading m-0">Armazenamento</p>
              <p class="text-muted-tx m-0" style="font-size:12px;" id="storage-text"></p>
            </div>
          </div>
          <span class="small fw-semibold text-heading" id="storage-pct"></span>
        </div>
        <div class="mt-3 overflow-hidden rounded-pill" style="height:.75rem; background:var(--tx-border-subtle);">
          <div id="storage-bar" class="h-100 rounded-pill bg-brand"></div>
        </div>
      </div>

      <!-- Folders -->
      <div>
        <h2 class="mb-3 small fw-semibold text-heading">Pastas</h2>
        <div id="folders-grid" class="row g-4"></div>
      </div>

      <!-- Files -->
      <div>
        <h2 class="mb-3 small fw-semibold text-heading">Arquivos</h2>
        <div id="files-container"></div>
      </div>
    </div>

    <!-- Upload modal -->
    <div id="modal-upload" class="position-fixed top-0 start-0 end-0 bottom-0 align-items-center justify-content-center p-4 d-none" style="z-index:80; background:rgba(16,24,40,.6);">
      <div class="surface-card position-relative w-100 overflow-hidden rounded-4 border shadow-theme-lg" style="max-width:42rem;">
        <header class="d-flex align-items-center justify-content-between border-bottom border-themed px-4 py-3">
          <div>
            <h3 class="fs-6 fw-semibold text-heading m-0">Enviar arquivos</h3>
            <p class="mt-1 text-muted-tx m-0" style="font-size:12px;">Arraste e solte ou selecione do seu dispositivo</p>
          </div>
          <button data-modal-close type="button" class="btn btn-link p-0 text-muted-tx text-decoration-none"><span id="upload-close-icon"></span></button>
        </header>
        <div class="px-4 py-4">
          <div id="dropzone" class="d-flex flex-column align-items-center justify-content-center gap-3 rounded-4 px-4 py-5 text-center" style="border:2px dashed var(--tx-border); background:var(--tx-border-subtle); cursor:pointer;">
            <span class="d-flex align-items-center justify-content-center rounded-3 bg-brand-subtle text-brand" style="height:3rem; width:3rem;" id="dropzone-icon"></span>
            <div>
              <p class="small fw-medium text-heading m-0">Arraste arquivos aqui</p>
              <p class="mt-1 text-muted-tx m-0" style="font-size:12px;">ou clique para selecionar (até 8 arquivos)</p>
            </div>
            <button type="button" class="btn btn-light border border-themed mt-1 d-inline-flex align-items-center gap-2 px-3 fw-medium text-body" style="height:2.25rem;">Selecionar arquivos</button>
            <input type="file" multiple class="d-none" />
          </div>
        </div>
        <footer class="d-flex align-items-center justify-content-end gap-2 border-top border-themed px-4 py-3">
          <button data-modal-close class="btn btn-light border border-themed px-4 fw-medium text-body" style="height:2.5rem;">Cancelar</button>
          <button id="upload-done" class="btn btn-brand d-inline-flex align-items-center gap-2 px-4 fw-medium" style="height:2.5rem;"></button>
        </footer>
      </div>
    </div>
@endsection

@push('scripts')
@verbatim
  <script>
    const FOLDERS = [
      { id: 'f1', name: 'Documentos', items: 24, modified: '24/05/2026' },
      { id: 'f2', name: 'Imagens', items: 132, modified: '22/05/2026' },
      { id: 'f3', name: 'Projetos', items: 9, modified: '20/05/2026' },
      { id: 'f4', name: 'Backups', items: 5, modified: '12/05/2026' },
    ];

    const FILES = [
      { id: 'a1', name: 'Proposta-comercial.pdf', kind: 'document', size: '2,4 MB', modified: 'Hoje, 09:42' },
      { id: 'a2', name: 'Relatorio-maio.xlsx', kind: 'sheet', size: '845 KB', modified: 'Ontem, 18:11' },
      { id: 'a3', name: 'Banner-home.png', kind: 'image', size: '1,1 MB', modified: 'Ontem, 14:25' },
      { id: 'a4', name: 'Apresentacao.pdf', kind: 'document', size: '5,8 MB', modified: '23/05/2026' },
      { id: 'a5', name: 'Logo-vetor.svg', kind: 'image', size: '64 KB', modified: '22/05/2026' },
      { id: 'a6', name: 'Codigo-fonte.zip', kind: 'archive', size: '18,2 MB', modified: '20/05/2026' },
    ];

    const KIND_STYLE = {
      document: { icon: 'forms', style: 'background:rgba(70,95,255,.1); color:var(--color-brand-500)' },
      image: { icon: 'eye', style: 'background:rgba(18,183,106,.1); color:var(--color-success-500)' },
      archive: { icon: 'package', style: 'background:rgba(247,144,9,.1); color:var(--color-warning-500)' },
      sheet: { icon: 'tables', style: 'background:rgba(11,165,236,.1); color:var(--color-blue-light-500)' },
    };

    const MENU_ACTIONS = [
      { label: 'Abrir', icon: 'eye' },
      { label: 'Renomear', icon: 'edit' },
      { label: 'Baixar', icon: 'download' },
      { label: 'Excluir', icon: 'trash', danger: true },
    ];

    let view = 'grid';
    let openMenu = null;

    function esc(s) { return String(s).replace(/[&<>"]/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c])); }

    // Static chrome icons
    document.getElementById('crumb-icon').innerHTML = icon('chevron-right', { size: 14 });
    document.getElementById('storage-icon').innerHTML = icon('package', { size: 20 });
    document.getElementById('dropzone-icon').innerHTML = icon('download', { size: 24 });
    document.getElementById('upload-close-icon').innerHTML = icon('x', { size: 20 });
    document.getElementById('upload-open').innerHTML = icon('plus', { size: 16 }) + ' Enviar arquivo';
    document.getElementById('upload-done').innerHTML = icon('download', { size: 16 }) + ' Concluir';

    // Storage bar
    const usedGb = 64.5, totalGb = 100;
    const usedPct = Math.round((usedGb / totalGb) * 100);
    document.getElementById('storage-text').textContent = `${usedGb} GB de ${totalGb} GB utilizados`;
    document.getElementById('storage-pct').textContent = `${usedPct}%`;
    const $bar = document.getElementById('storage-bar');
    $bar.style.width = `${usedPct}%`;
    $bar.style.background = usedPct > 80 ? 'var(--color-error-500)' : 'var(--color-brand-500)';

    function menuMarkup(id) {
      if (openMenu !== id) return '';
      return `
        <div class="position-fixed top-0 start-0 end-0 bottom-0" style="z-index:10;" data-menu-backdrop></div>
        <div class="surface-card position-absolute end-0 top-100 mt-1 overflow-hidden rounded-2 border py-1 shadow-theme-lg" style="z-index:20; width:10rem;">
          ${MENU_ACTIONS.map((a) => `
            <button data-action="${a.label}" class="btn d-flex w-100 align-items-center gap-2 px-3 py-2 text-start small rounded-0 ${a.danger ? 'text-danger' : 'text-body'}">
              ${icon(a.icon, { size: 15 })} ${a.label}
            </button>`).join('')}
        </div>`;
    }

    function dotsButton(id) {
      return `
        <div class="position-relative">
          <button data-menu="${id}" class="btn btn-sm p-1 text-muted-tx" aria-label="Opções">${icon('dots-vertical', { size: 16 })}</button>
          ${menuMarkup(id)}
        </div>`;
    }

    function renderToolbar() {
      const g = document.getElementById('view-grid');
      const l = document.getElementById('view-list');
      g.className = `btn d-flex align-items-center justify-content-center rounded-1 p-0 ${view === 'grid' ? 'btn-brand' : 'text-muted-tx'}`;
      l.className = `btn d-flex align-items-center justify-content-center rounded-1 p-0 ${view === 'list' ? 'btn-brand' : 'text-muted-tx'}`;
      g.style.height = l.style.height = '2rem';
      g.style.width = l.style.width = '2rem';
      g.innerHTML = icon('grid', { size: 16 });
      l.innerHTML = icon('tables', { size: 16 });
    }

    function renderFolders() {
      document.getElementById('folders-grid').innerHTML = FOLDERS.map((f) => `
        <div class="col-12 col-sm-6 col-xl-3">
          <div class="surface-card position-relative d-flex align-items-center gap-3 rounded-4 border p-3 shadow-theme-sm h-100">
            <span class="d-flex align-items-center justify-content-center rounded-3" style="height:2.75rem; width:2.75rem; background:rgba(247,144,9,.1); color:var(--color-warning-500);">${icon('grid', { size: 22 })}</span>
            <div class="flex-fill" style="min-width:0;">
              <p class="text-truncate small fw-medium text-heading m-0">${esc(f.name)}</p>
              <p class="text-muted-tx m-0" style="font-size:12px;">${f.items} itens · ${esc(f.modified)}</p>
            </div>
            ${dotsButton(f.id)}
          </div>
        </div>`).join('');
    }

    function renderFiles() {
      const c = document.getElementById('files-container');
      if (view === 'grid') {
        c.innerHTML = `<div class="row g-4">${FILES.map((file) => {
          const s = KIND_STYLE[file.kind];
          return `
            <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
              <div class="surface-card position-relative d-flex flex-column gap-3 rounded-4 border p-3 shadow-theme-sm h-100">
                <div class="d-flex align-items-start justify-content-between">
                  <span class="d-flex align-items-center justify-content-center rounded-3" style="height:2.75rem; width:2.75rem; ${s.style}">${icon(s.icon, { size: 22 })}</span>
                  ${dotsButton(file.id)}
                </div>
                <div style="min-width:0;">
                  <p class="text-truncate small fw-medium text-heading m-0">${esc(file.name)}</p>
                  <p class="mt-1 text-muted-tx m-0" style="font-size:12px;">${esc(file.size)} · ${esc(file.modified)}</p>
                </div>
              </div>
            </div>`;
        }).join('')}</div>`;
      } else {
        c.innerHTML = `
          <div class="surface-card overflow-hidden rounded-4 border shadow-theme-sm">
            <div class="table-responsive">
              <table class="table align-middle text-body mb-0">
                <thead class="border-bottom border-themed text-uppercase text-muted-tx" style="font-size:12px; letter-spacing:.03em;">
                  <tr>
                    <th class="fw-medium border-0 px-4">Nome</th>
                    <th class="fw-medium border-0 px-4">Tamanho</th>
                    <th class="fw-medium border-0 px-4">Modificado</th>
                    <th class="fw-medium border-0 px-4 text-end">Ações</th>
                  </tr>
                </thead>
                <tbody>
                  ${FILES.map((file) => {
                    const s = KIND_STYLE[file.kind];
                    return `
                      <tr class="text-body">
                        <td class="px-4">
                          <div class="d-flex align-items-center gap-3">
                            <span class="d-flex align-items-center justify-content-center rounded-2" style="height:2.25rem; width:2.25rem; ${s.style}">${icon(s.icon, { size: 18 })}</span>
                            <span class="fw-medium text-heading">${esc(file.name)}</span>
                          </div>
                        </td>
                        <td class="px-4 text-muted-tx">${esc(file.size)}</td>
                        <td class="px-4 text-muted-tx">${esc(file.modified)}</td>
                        <td class="px-4"><div class="position-relative d-flex justify-content-end">${dotsButton(file.id)}</div></td>
                      </tr>`;
                  }).join('')}
                </tbody>
              </table>
            </div>
          </div>`;
      }
    }

    function renderItems() {
      renderFolders();
      renderFiles();
    }

    // View toggle
    document.getElementById('view-grid').addEventListener('click', () => { view = 'grid'; renderToolbar(); renderItems(); });
    document.getElementById('view-list').addEventListener('click', () => { view = 'list'; renderToolbar(); renderItems(); });

    // Menu open/close + actions (delegated on document)
    document.addEventListener('click', (e) => {
      const trigger = e.target.closest('[data-menu]');
      if (trigger) {
        const id = trigger.getAttribute('data-menu');
        openMenu = openMenu === id ? null : id;
        renderItems();
        return;
      }
      const action = e.target.closest('[data-action]');
      if (action) {
        const label = action.getAttribute('data-action');
        openMenu = null;
        renderItems();
        notify(`${label} executado`, 'success');
        return;
      }
      if (e.target.closest('[data-menu-backdrop]')) {
        openMenu = null;
        renderItems();
        return;
      }
    });

    // Upload modal
    const $modal = document.getElementById('modal-upload');
    function openUpload() { $modal.classList.remove('d-none'); $modal.classList.add('d-flex'); document.body.style.overflow = 'hidden'; }
    function closeUpload() { $modal.classList.add('d-none'); $modal.classList.remove('d-flex'); document.body.style.overflow = ''; }
    document.getElementById('upload-open').addEventListener('click', openUpload);
    document.getElementById('dropzone').addEventListener('click', () => $modal.querySelector('input[type="file"]').click());
    document.addEventListener('click', (e) => {
      if (e.target.closest('[data-modal-close]')) { closeUpload(); return; }
      if (e.target === $modal) closeUpload();
    });
    document.getElementById('upload-done').addEventListener('click', () => { closeUpload(); notify('Arquivos enviados com sucesso', 'success'); });

    renderToolbar();
    renderItems();
  </script>
@endverbatim
@endpush
