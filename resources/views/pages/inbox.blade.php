@extends('layouts.app', ['pageTitle' => 'Caixa de entrada'])

@section('content')
    <div class="d-flex flex-column gap-4">
      <div class="d-flex flex-column gap-3 flex-sm-row align-items-sm-end justify-content-sm-between">
        <div>
          <h1 class="fw-bold text-heading" style="font-size:30px;">Caixa de entrada</h1>
          <p class="mt-1 small text-muted-tx">Gerencie suas mensagens em um só lugar.</p>
        </div>
        <button id="compose-open" class="btn btn-brand d-inline-flex align-items-center gap-2 px-4 fw-medium" style="height:2.5rem;"></button>
      </div>

      <div class="row g-4">
        <!-- Folders -->
        <aside class="col-12 col-lg-3 col-xl-2">
          <div class="surface-card rounded-4 border p-2 shadow-theme-sm h-100">
            <nav id="folders" class="d-flex flex-column gap-1"></nav>
          </div>
        </aside>

        <!-- List -->
        <section id="list-pane" class="col-12 col-lg-4">
          <div class="surface-card rounded-4 border shadow-theme-sm">
            <div class="border-bottom border-themed p-2">
              <div class="position-relative">
                <span class="position-absolute top-50 translate-middle-y text-muted-tx" id="search-icon" style="left:.75rem; pointer-events:none;"></span>
                <input id="search" placeholder="Buscar e-mails..." class="form-control form-control-sm border-themed text-body ps-5 focus-ring" style="background:var(--tx-border-subtle);" />
              </div>
            </div>
            <ul id="email-list" class="overflow-y-auto list-unstyled m-0" style="max-height:640px;"></ul>
          </div>
        </section>

        <!-- Reading pane -->
        <section id="read-pane" class="col-12 col-lg-5 col-xl-6 d-none d-lg-block">
          <div class="surface-card rounded-4 border shadow-theme-sm h-100" id="read-inner"></div>
        </section>
      </div>
    </div>

    <!-- Compose modal -->
    <div id="modal-compose" class="position-fixed top-0 start-0 end-0 bottom-0 align-items-center justify-content-center p-4 d-none" style="z-index:80; background:rgba(16,24,40,.6);">
      <div class="surface-card position-relative w-100 overflow-hidden rounded-4 border shadow-theme-lg" style="max-width:42rem;">
        <header class="d-flex align-items-center justify-content-between border-bottom border-themed px-4 py-3">
          <div>
            <h3 class="fs-6 fw-semibold text-heading m-0">Nova mensagem</h3>
            <p class="mt-1 text-muted-tx m-0" style="font-size:12px;">Escreva e envie um e-mail</p>
          </div>
          <button data-modal-close type="button" class="btn btn-link p-0 text-muted-tx text-decoration-none"><span id="compose-close-icon"></span></button>
        </header>
        <form id="compose-form" class="d-flex flex-column gap-3 px-4 py-4">
          <div>
            <label class="mb-1 d-block fw-medium text-muted-tx" style="font-size:12px;">Para</label>
            <input type="email" required placeholder="destinatario&#64;email.com" class="form-control border-themed text-body focus-ring" style="height:2.5rem; background:var(--tx-border-subtle);" />
          </div>
          <div>
            <label class="mb-1 d-block fw-medium text-muted-tx" style="font-size:12px;">Assunto</label>
            <input required placeholder="Assunto da mensagem" class="form-control border-themed text-body focus-ring" style="height:2.5rem; background:var(--tx-border-subtle);" />
          </div>
          <div>
            <label class="mb-1 d-block fw-medium text-muted-tx" style="font-size:12px;">Mensagem</label>
            <textarea rows="6" placeholder="Escreva sua mensagem..." class="form-control border-themed text-body focus-ring" style="background:var(--tx-border-subtle);"></textarea>
          </div>
          <div class="d-flex justify-content-end gap-2">
            <button type="submit" id="compose-submit" class="btn btn-brand d-inline-flex align-items-center gap-2 px-4 fw-medium" style="height:2.5rem;"></button>
          </div>
        </form>
      </div>
    </div>
@endsection

@push('scripts')
@verbatim
  <script>
    const FOLDERS = [
      { id: 'inbox', label: 'Caixa de entrada', icon: 'mail' },
      { id: 'sent', label: 'Enviados', icon: 'chevron-right' },
      { id: 'drafts', label: 'Rascunhos', icon: 'edit' },
      { id: 'starred', label: 'Com estrela', icon: 'star' },
      { id: 'trash', label: 'Lixeira', icon: 'trash' },
    ];

    const ACCENTS = [
      'background:rgba(70,95,255,.1); color:var(--color-brand-500)',
      'background:rgba(18,183,106,.1); color:var(--color-success-500)',
      'background:rgba(247,144,9,.1); color:var(--color-warning-500)',
      'background:rgba(240,68,56,.1); color:var(--color-error-500)',
      'background:rgba(11,165,236,.1); color:var(--color-blue-light-500)',
    ];

    let EMAILS = [
      { id: '1', folder: 'inbox', sender: 'Marina Costa', initials: 'MC', email: 'marina.costa@empresa.com', subject: 'Proposta comercial atualizada', preview: 'Olá! Segue em anexo a versão revisada da proposta com os novos valores...', body: 'Olá!\n\nSegue em anexo a versão revisada da proposta comercial com os novos valores discutidos na reunião de ontem. Ajustei as condições de pagamento e incluí o desconto para contrato anual.\n\nPode revisar e me dizer se podemos seguir? Fico no aguardo.\n\nAbraços,\nMarina', time: '09:42', unread: true, starred: true, accent: ACCENTS[0] },
      { id: '2', folder: 'inbox', sender: 'Equipe Financeiro', initials: 'EF', email: 'financeiro@empresa.com', subject: 'Fatura de maio disponível', preview: 'Sua fatura referente ao mês de maio já está disponível para download...', body: 'Prezado cliente,\n\nSua fatura referente ao mês de maio já está disponível para download no portal. O vencimento é dia 10/06/2026.\n\nQualquer dúvida estamos à disposição.\n\nAtenciosamente,\nEquipe Financeiro', time: '08:15', unread: true, starred: false, accent: ACCENTS[1] },
      { id: '3', folder: 'inbox', sender: 'Lucas Pereira', initials: 'LP', email: 'lucas.p@parceiro.io', subject: 'Re: Integração da API', preview: 'Perfeito, consegui rodar os testes aqui e tudo passou. Vamos para produção?', body: 'Fala!\n\nPerfeito, consegui rodar os testes aqui no ambiente de homologação e tudo passou sem erros. As credenciais novas funcionaram normalmente.\n\nPodemos agendar o deploy para produção ainda esta semana?\n\nValeu,\nLucas', time: 'Ontem', unread: true, starred: false, accent: ACCENTS[2] },
      { id: '4', folder: 'inbox', sender: 'Aline Souza', initials: 'AS', email: 'aline.souza@design.co', subject: 'Mockups da nova landing page', preview: 'Terminei os mockups da home e da página de preços. Dá uma olhada...', body: 'Oi!\n\nTerminei os mockups da home e da página de preços. Tentei seguir o novo guia de marca com as cores atualizadas.\n\nDeixei os arquivos no Figma, o link está no canal do projeto. Aguardo seu feedback!\n\nAbraços,\nAline', time: 'Ontem', unread: false, starred: true, accent: ACCENTS[3] },
      { id: '5', folder: 'inbox', sender: 'Rafael Lima', initials: 'RL', email: 'rafael@enterprise.com', subject: 'Reunião de alinhamento - quinta', preview: 'Pessoal, vamos confirmar a reunião de alinhamento para quinta às 14h?', body: 'Pessoal,\n\nVamos confirmar a reunião de alinhamento para quinta-feira às 14h? Pauta:\n\n- Roadmap do trimestre\n- Métricas de retenção\n- Próximos contratos\n\nMandem confirmação de presença.\n\nObrigado,\nRafael', time: '23 mai', unread: false, starred: false, accent: ACCENTS[4] },
      { id: '6', folder: 'sent', sender: 'Você', initials: 'EU', email: 'voce@empresa.com', subject: 'Re: Proposta comercial atualizada', preview: 'Recebido, Marina! Vou revisar hoje à tarde e te retorno até amanhã.', body: 'Recebido, Marina!\n\nVou revisar hoje à tarde e te retorno até amanhã com qualquer ajuste necessário. À primeira vista parece ótimo.\n\nObrigado,', time: '10:05', unread: false, starred: false, accent: ACCENTS[0] },
      { id: '7', folder: 'sent', sender: 'Você', initials: 'EU', email: 'voce@empresa.com', subject: 'Relatório semanal', preview: 'Segue o relatório semanal com os principais indicadores da equipe.', body: 'Time,\n\nSegue o relatório semanal com os principais indicadores. Crescemos 8% em conversões e reduzimos o tempo de resposta do suporte.\n\nDetalhes no anexo.', time: '22 mai', unread: false, starred: false, accent: ACCENTS[1] },
      { id: '8', folder: 'drafts', sender: 'Rascunho', initials: 'RA', email: 'voce@empresa.com', subject: 'Ideias para o próximo evento', preview: 'Algumas ideias iniciais para o evento de lançamento do produto...', body: 'Algumas ideias iniciais para o evento de lançamento do produto:\n\n- Local: auditório principal\n- Formato híbrido (presencial + online)\n- Convidar parceiros estratégicos\n\n(rascunho não finalizado)', time: '20 mai', unread: false, starred: false, accent: ACCENTS[2] },
    ];

    let activeFolder = 'inbox';
    let selectedId = '1';
    let search = '';

    const $list = document.getElementById('email-list');
    const $folders = document.getElementById('folders');
    const $read = document.getElementById('read-pane');
    const $readInner = document.getElementById('read-inner');
    const $listPane = document.getElementById('list-pane');
    const $searchInput = document.getElementById('search');

    document.getElementById('compose-open').innerHTML = icon('plus', { size: 16 }) + ' Escrever';
    document.getElementById('compose-submit').innerHTML = icon('mail', { size: 16 }) + ' Enviar';
    document.getElementById('search-icon').innerHTML = icon('search', { size: 16 });
    document.getElementById('compose-close-icon').innerHTML = icon('x', { size: 20 });

    function esc(s) { return String(s).replace(/[&<>"]/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c])); }

    function folderCounts() {
      const c = { inbox: 0, sent: 0, drafts: 0, starred: 0, trash: 0 };
      for (const e of EMAILS) {
        if (e.folder === 'inbox' && e.unread) c.inbox++;
        if (e.folder === 'sent') c.sent++;
        if (e.folder === 'drafts') c.drafts++;
        if (e.starred) c.starred++;
        if (e.folder === 'trash') c.trash++;
      }
      return c;
    }

    function getList() {
      return EMAILS.filter((e) => {
        const inFolder = activeFolder === 'starred' ? e.starred : e.folder === activeFolder;
        if (!inFolder) return false;
        if (search) {
          const q = search.toLowerCase();
          return e.sender.toLowerCase().includes(q) || e.subject.toLowerCase().includes(q) || e.preview.toLowerCase().includes(q);
        }
        return true;
      });
    }

    function renderFolders() {
      const counts = folderCounts();
      $folders.innerHTML = FOLDERS.map((f) => {
        const isActive = activeFolder === f.id;
        const count = counts[f.id];
        return `
          <button data-folder="${f.id}" class="btn d-flex w-100 align-items-center justify-content-between gap-2 rounded-2 px-3 py-2 small fw-medium text-start ${isActive ? 'bg-brand-subtle text-brand' : 'text-body'}">
            <span class="d-flex align-items-center gap-2">${icon(f.icon, { size: 18 })}${f.label}</span>
            ${count > 0 ? `<span class="rounded-pill px-2 py-1 fw-semibold ${isActive ? 'bg-brand text-white' : 'text-muted-tx'}" style="font-size:12px; ${isActive ? '' : 'background:var(--tx-border-subtle);'}">${count}</span>` : ''}
          </button>`;
      }).join('');
    }

    function renderList() {
      const list = getList();
      $list.innerHTML = list.length ? list.map((e) => `
        <li class="border-bottom border-themed">
          <button data-open="${e.id}" class="btn d-flex w-100 gap-3 px-3 py-3 text-start rounded-0 ${selectedId === e.id ? 'bg-brand-subtle' : ''}">
            <span class="d-flex flex-shrink-0 align-items-center justify-content-center rounded-circle fw-semibold" style="height:2.5rem; width:2.5rem; font-size:12px; ${e.accent}">${esc(e.initials)}</span>
            <div class="flex-fill" style="min-width:0;">
              <div class="d-flex align-items-center justify-content-between gap-2">
                <span class="text-truncate small ${e.unread ? 'fw-semibold text-heading' : 'text-body'}">${esc(e.sender)}</span>
                <span class="flex-shrink-0 text-muted-tx" style="font-size:12px;">${esc(e.time)}</span>
              </div>
              <p class="text-truncate small m-0 ${e.unread ? 'fw-medium text-heading' : 'text-muted-tx'}">${esc(e.subject)}</p>
              <p class="text-truncate text-muted-tx m-0" style="font-size:12px;">${esc(e.preview)}</p>
            </div>
            <div class="d-flex flex-shrink-0 flex-column align-items-center gap-2">
              ${e.unread ? '<span class="mt-1 rounded-circle bg-brand" style="height:.5rem; width:.5rem;"></span>' : ''}
              <span role="button" tabindex="0" data-star="${e.id}" class="mt-auto" style="color:${e.starred ? 'var(--color-warning-500)' : '#d0d5dd'}">${icon('star', { size: 16 })}</span>
            </div>
          </button>
        </li>`).join('') : '<li class="px-4 py-5 text-center small text-muted-tx">Nenhuma mensagem nesta pasta.</li>';
    }

    function renderRead() {
      const sel = EMAILS.find((e) => e.id === selectedId) || null;
      // responsive: on mobile, show list OR read pane
      if (sel) {
        $listPane.classList.add('d-none', 'd-lg-block');
        $read.classList.remove('d-none', 'd-lg-block');
        $read.classList.add('d-block');
        $readInner.innerHTML = `
          <div class="d-flex h-100 flex-column">
            <header class="d-flex align-items-start justify-content-between gap-3 border-bottom border-themed p-4">
              <div class="d-flex align-items-start gap-3">
                <button data-back class="btn btn-sm p-1 text-muted-tx d-lg-none" aria-label="Voltar">${icon('chevron-right', { size: 18 }).replace('<svg', '<svg style="transform:rotate(180deg)"')}</button>
                <span class="d-flex flex-shrink-0 align-items-center justify-content-center rounded-circle fw-semibold" style="height:2.75rem; width:2.75rem; font-size:14px; ${sel.accent}">${esc(sel.initials)}</span>
                <div>
                  <h2 class="fs-6 fw-semibold text-heading m-0">${esc(sel.subject)}</h2>
                  <p class="mt-1 small text-body m-0">${esc(sel.sender)}</p>
                  <p class="text-muted-tx m-0" style="font-size:12px;">${esc(sel.email)}</p>
                </div>
              </div>
              <div class="d-flex align-items-center gap-1">
                <button data-star="${sel.id}" class="btn btn-sm p-1" style="color:${sel.starred ? 'var(--color-warning-500)' : 'var(--tx-text-muted)'}" aria-label="Favoritar">${icon('star', { size: 18 })}</button>
                <button data-archive class="btn btn-sm p-1 text-muted-tx" aria-label="Baixar">${icon('download', { size: 18 })}</button>
                <button data-delete="${sel.id}" class="btn btn-sm p-1 text-muted-tx" aria-label="Excluir">${icon('trash', { size: 18 })}</button>
              </div>
            </header>
            <div class="flex-fill p-4 small text-body" style="white-space:pre-line; line-height:1.6;">${esc(sel.body)}</div>
            <footer class="border-top border-themed p-4">
              <button data-reply class="btn btn-light border border-themed d-inline-flex align-items-center gap-2 px-4 fw-medium text-body" style="height:2.5rem;">${icon('mail', { size: 16 })} Responder</button>
            </footer>
          </div>`;
      } else {
        $listPane.classList.remove('d-none', 'd-lg-block');
        $read.classList.add('d-none', 'd-lg-block');
        $read.classList.remove('d-block');
        $readInner.innerHTML = `
          <div class="d-flex h-100 flex-column align-items-center justify-content-center gap-3 p-5 text-center" style="min-height:400px;">
            <span class="d-flex align-items-center justify-content-center rounded-4 bg-brand-subtle text-brand" style="height:3.5rem; width:3.5rem;">${icon('mail', { size: 26 })}</span>
            <p class="small fw-medium text-heading m-0">Selecione uma mensagem</p>
            <p class="text-muted-tx m-0" style="font-size:12px;">Escolha um e-mail na lista para visualizar o conteúdo.</p>
          </div>`;
      }
    }

    function renderAll() {
      renderFolders();
      renderList();
      renderRead();
    }

    function toggleStar(id) {
      EMAILS = EMAILS.map((e) => (e.id === id ? { ...e, starred: !e.starred } : e));
      renderAll();
    }

    // Folder navigation
    $folders.addEventListener('click', (e) => {
      const btn = e.target.closest('[data-folder]');
      if (!btn) return;
      activeFolder = btn.getAttribute('data-folder');
      selectedId = null;
      renderAll();
    });

    // List interactions
    $list.addEventListener('click', (e) => {
      const star = e.target.closest('[data-star]');
      if (star) { e.stopPropagation(); toggleStar(star.getAttribute('data-star')); return; }
      const open = e.target.closest('[data-open]');
      if (open) {
        const id = open.getAttribute('data-open');
        selectedId = id;
        EMAILS = EMAILS.map((x) => (x.id === id ? { ...x, unread: false } : x));
        renderAll();
      }
    });

    // Reading pane interactions
    $read.addEventListener('click', (e) => {
      if (e.target.closest('[data-back]')) { selectedId = null; renderAll(); return; }
      const star = e.target.closest('[data-star]');
      if (star) { toggleStar(star.getAttribute('data-star')); return; }
      if (e.target.closest('[data-archive]')) { notify('Mensagem arquivada', 'success'); return; }
      const del = e.target.closest('[data-delete]');
      if (del) {
        const id = del.getAttribute('data-delete');
        EMAILS = EMAILS.map((x) => (x.id === id ? { ...x, folder: 'trash' } : x));
        selectedId = null;
        renderAll();
        notify('Mensagem movida para a lixeira', 'success');
        return;
      }
      if (e.target.closest('[data-reply]')) { openCompose(); return; }
    });

    $searchInput.addEventListener('input', (e) => { search = e.target.value; renderList(); });

    // Compose modal
    const $modal = document.getElementById('modal-compose');
    function openCompose() { $modal.classList.remove('d-none'); $modal.classList.add('d-flex'); document.body.style.overflow = 'hidden'; }
    function closeCompose() { $modal.classList.add('d-none'); $modal.classList.remove('d-flex'); document.body.style.overflow = ''; }
    document.getElementById('compose-open').addEventListener('click', openCompose);
    document.addEventListener('click', (e) => {
      if (e.target.closest('[data-modal-close]')) { closeCompose(); return; }
      if (e.target === $modal) closeCompose();
    });
    document.getElementById('compose-form').addEventListener('submit', (e) => {
      e.preventDefault();
      closeCompose();
      e.target.reset();
      notify('Mensagem enviada com sucesso', 'success');
    });

    renderAll();
  </script>
@endverbatim
@endpush
