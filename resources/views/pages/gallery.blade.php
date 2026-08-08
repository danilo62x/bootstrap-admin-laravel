@extends('layouts.app', ['pageTitle' => 'Galeria'])

@section('content')
    <div class="d-flex flex-column gap-4">
      <div class="d-flex flex-column gap-3 flex-sm-row align-items-sm-end justify-content-sm-between">
        <div>
          <h1 class="fw-bold text-heading" style="font-size:30px;">Galeria</h1>
          <p class="mt-1 small text-muted-tx">Imagens e vídeos da sua biblioteca de mídia.</p>
        </div>
        <div id="tabs" class="d-inline-flex rounded-2 border border-themed p-1"></div>
      </div>

      <div id="gallery-grid" class="gallery-grid"></div>

      <div id="empty" class="surface-card rounded-4 border p-5 text-center small text-muted-tx shadow-theme-sm d-none">
        Nenhuma mídia nesta categoria.
      </div>
    </div>

    <!-- Lightbox -->
    <div id="lightbox" class="position-fixed top-0 start-0 end-0 bottom-0 align-items-center justify-content-center p-4 d-none" style="z-index:80; background:rgba(16,24,40,.8);">
      <button id="lb-close" class="btn position-absolute d-flex align-items-center justify-content-center rounded-circle text-white p-0" style="right:1rem; top:1rem; height:2.5rem; width:2.5rem; background:rgba(255,255,255,.1);" aria-label="Fechar"></button>
      <button id="lb-prev" class="btn position-absolute d-flex align-items-center justify-content-center rounded-circle text-white p-0" style="left:1rem; height:2.75rem; width:2.75rem; background:rgba(255,255,255,.1);" aria-label="Anterior"></button>

      <div class="w-100" style="max-width:48rem;">
        <div id="lb-media" class="w-100 overflow-hidden rounded-4 shadow-theme-lg" style="aspect-ratio:16/9;"></div>
        <div class="mt-3 d-flex align-items-center justify-content-between">
          <div>
            <p id="lb-title" class="fs-6 fw-semibold text-white m-0"></p>
            <p id="lb-meta" class="small m-0" style="color:rgba(255,255,255,.6);"></p>
          </div>
          <span id="lb-count" class="small" style="color:rgba(255,255,255,.6);"></span>
        </div>
      </div>

      <button id="lb-next" class="btn position-absolute d-flex align-items-center justify-content-center rounded-circle text-white p-0" style="right:1rem; bottom:1rem; height:2.75rem; width:2.75rem; background:rgba(255,255,255,.1);" aria-label="Próximo"></button>
    </div>
@endsection

@push('scripts')
@verbatim
  <script>
    // Mídia 100% livre de direitos autorais:
    //  • Imagens: Lorem Picsum (picsum.photos) — domínio público, sem atribuição.
    //  • Vídeos: open movies da Blender Foundation (Big Buck Bunny, CC-BY) e MDN (flower, CC0).
    const pic = (seed, w = 800, h = 600) => `https://picsum.photos/seed/${seed}/${w}/${h}`;
    const VID_BBB720 = 'https://test-videos.co.uk/vids/bigbuckbunny/mp4/h264/720/Big_Buck_Bunny_720_10s_2MB.mp4';
    const VID_BBB360 = 'https://test-videos.co.uk/vids/bigbuckbunny/mp4/h264/360/Big_Buck_Bunny_360_10s_1MB.mp4';
    const VID_FLOWER = 'https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4';
    const VID_BBB_W3 = 'https://www.w3schools.com/html/mov_bbb.mp4';

    const MEDIA = [
      { id: '1', title: 'Pôr do sol na praia', type: 'image', meta: '1920 × 1080', thumb: pic('praia', 800, 1100), span: true },
      { id: '2', title: 'Montanhas ao amanhecer', type: 'image', meta: '2400 × 1600', thumb: pic('montanha'), span: false },
      { id: '3', title: 'Tour pelo escritório', type: 'video', meta: '00:10 · MP4', thumb: pic('escritorio'), video: VID_BBB720, span: false },
      { id: '4', title: 'Arquitetura moderna', type: 'image', meta: '1600 × 2000', thumb: pic('arquitetura', 800, 1100), span: true },
      { id: '5', title: 'Lançamento do produto', type: 'video', meta: '00:06 · MP4', thumb: pic('produto'), video: VID_FLOWER, span: false },
      { id: '6', title: 'Floresta tropical', type: 'image', meta: '2048 × 1365', thumb: pic('floresta'), span: false },
      { id: '7', title: 'Cidade à noite', type: 'image', meta: '1920 × 1280', thumb: pic('cidade'), span: false },
      { id: '8', title: 'Depoimento de cliente', type: 'video', meta: '00:10 · MP4', thumb: pic('depoimento', 800, 1100), video: VID_BBB_W3, span: true },
      { id: '9', title: 'Detalhe de textura', type: 'image', meta: '1500 × 1500', thumb: pic('textura'), span: false },
      { id: '10', title: 'Equipe em reunião', type: 'image', meta: '2200 × 1400', thumb: pic('equipe'), span: false },
      { id: '11', title: 'Bastidores do evento', type: 'video', meta: '00:10 · MP4', thumb: pic('evento'), video: VID_BBB360, span: false },
      { id: '12', title: 'Paisagem minimalista', type: 'image', meta: '1920 × 1080', thumb: pic('paisagem', 800, 1100), span: true },
    ];

    const TABS = [
      { id: 'all', label: 'Todos' },
      { id: 'image', label: 'Imagens' },
      { id: 'video', label: 'Vídeos' },
    ];

    let tab = 'all';
    let lightboxIndex = null;

    function esc(s) { return String(s).replace(/[&<>"]/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c])); }

    function filtered() { return MEDIA.filter((m) => tab === 'all' || m.type === tab); }

    const $grid = document.getElementById('gallery-grid');
    const $tabs = document.getElementById('tabs');
    const $empty = document.getElementById('empty');

    // Static lightbox chrome icons
    document.getElementById('lb-close').innerHTML = icon('x', { size: 22 });
    document.getElementById('lb-prev').innerHTML = icon('chevron-right', { size: 24 }).replace('<svg', '<svg style="transform:rotate(180deg)"');
    document.getElementById('lb-next').innerHTML = icon('chevron-right', { size: 24 });

    function renderTabs() {
      $tabs.innerHTML = TABS.map((t) => `
        <button data-tab="${t.id}" class="btn rounded-2 px-4 py-1 small fw-medium ${tab === t.id ? 'btn-brand' : 'text-muted-tx'}">${t.label}</button>`).join('');
    }

    function renderGrid() {
      const list = filtered();
      $grid.innerHTML = list.map((m, idx) => `
        <button data-open="${idx}" class="gallery-item position-relative overflow-hidden rounded-4 border border-themed text-start shadow-theme-sm p-0 ${m.span ? 'gallery-span' : ''}">
          <div class="h-100 w-100" style="background-color:#1f2937;background-image:url('${m.thumb}');background-size:cover;background-position:center;transition:transform .3s;"></div>
          ${m.type === 'video' ? `<span class="position-absolute d-inline-flex align-items-center gap-1 rounded-pill px-2 py-1 fw-medium text-white" style="left:.75rem; top:.75rem; font-size:12px; background:rgba(16,24,40,.6);">${icon('eye', { size: 12 })} Vídeo</span>` : ''}
          <div class="gallery-overlay position-absolute top-0 start-0 end-0 bottom-0 d-flex flex-column justify-content-end p-3" style="background:linear-gradient(to top,rgba(16,24,40,.7),transparent);opacity:0;transition:opacity .2s;">
            <p class="small fw-semibold text-white m-0">${esc(m.title)}</p>
            <p class="m-0" style="font-size:12px; color:rgba(255,255,255,.7);">${esc(m.meta)}</p>
          </div>
          <span class="gallery-corner position-absolute d-flex align-items-center justify-content-center rounded-2" style="right:.75rem; top:.75rem; height:2rem; width:2rem; background:rgba(255,255,255,.9); color:#344054; opacity:0; transition:opacity .2s;">${icon('grid', { size: 16 })}</span>
        </button>`).join('');
      $empty.classList.toggle('d-none', list.length !== 0);
    }

    // Lightbox
    const $lb = document.getElementById('lightbox');
    function renderLightbox() {
      const list = filtered();
      const active = lightboxIndex !== null ? list[lightboxIndex] : null;
      if (!active) {
        $lb.classList.add('d-none');
        $lb.classList.remove('d-flex');
        document.body.style.overflow = '';
        return;
      }
      $lb.classList.remove('d-none');
      $lb.classList.add('d-flex');
      document.body.style.overflow = 'hidden';
      const $media = document.getElementById('lb-media');
      $media.style.background = '#0c111d';
      $media.innerHTML = active.type === 'video'
        ? `<video class="h-100 w-100" style="object-fit:contain" src="${active.video}" poster="${active.thumb}" controls autoplay playsinline></video>`
        : `<img class="h-100 w-100" style="object-fit:cover" src="${active.thumb}" alt="${esc(active.title)}" />`;
      document.getElementById('lb-title').textContent = active.title;
      document.getElementById('lb-meta').textContent = `${active.type === 'video' ? 'Vídeo' : 'Imagem'} · ${active.meta}`;
      document.getElementById('lb-count').textContent = `${lightboxIndex + 1} / ${list.length}`;
    }

    function closeLb() { lightboxIndex = null; renderLightbox(); }
    function prevLb() { const n = filtered().length; if (lightboxIndex === null) return; lightboxIndex = (lightboxIndex - 1 + n) % n; renderLightbox(); }
    function nextLb() { const n = filtered().length; if (lightboxIndex === null) return; lightboxIndex = (lightboxIndex + 1) % n; renderLightbox(); }

    $tabs.addEventListener('click', (e) => {
      const btn = e.target.closest('[data-tab]');
      if (!btn) return;
      tab = btn.getAttribute('data-tab');
      lightboxIndex = null;
      renderTabs();
      renderGrid();
      renderLightbox();
    });

    $grid.addEventListener('click', (e) => {
      const btn = e.target.closest('[data-open]');
      if (!btn) return;
      lightboxIndex = +btn.getAttribute('data-open');
      renderLightbox();
    });

    document.getElementById('lb-close').addEventListener('click', closeLb);
    document.getElementById('lb-prev').addEventListener('click', prevLb);
    document.getElementById('lb-next').addEventListener('click', nextLb);
    $lb.addEventListener('click', (e) => { if (e.target === $lb) closeLb(); });
    document.addEventListener('keydown', (e) => {
      if (lightboxIndex === null) return;
      if (e.key === 'Escape') closeLb();
      else if (e.key === 'ArrowLeft') prevLb();
      else if (e.key === 'ArrowRight') nextLb();
    });

    renderTabs();
    renderGrid();
  </script>
@endverbatim
@endpush
