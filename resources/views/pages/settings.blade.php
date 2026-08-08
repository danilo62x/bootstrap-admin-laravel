@extends('layouts.app')

@section('content')
    <div class="d-flex flex-column gap-4">
      <div>
        <h1 class="fw-bold text-heading" style="font-size:30px;">Configurações</h1>
        <p class="mt-1 small text-muted-tx">Personalize a aparência, layout e preferências da conta.</p>
      </div>

      <section class="surface-card rounded-4 border shadow-theme-sm">
        <header class="border-bottom border-themed px-4 py-3 px-md-4"><h3 class="fs-6 fw-semibold text-heading m-0">Aparência</h3></header>
        <div class="d-flex flex-column gap-4 p-4">
          <div>
            <label class="mb-2 d-block small fw-medium text-heading">Tema</label>
            <div class="d-flex gap-2">
              <button data-theme-light class="btn btn-light border border-themed d-inline-flex align-items-center gap-2 px-4 fw-medium text-body" style="height:2.5rem;">Claro</button>
              <button data-theme-dark class="btn btn-light border border-themed d-inline-flex align-items-center gap-2 px-4 fw-medium text-body" style="height:2.5rem;">Escuro</button>
            </div>
          </div>
          <div class="border-top border-themed pt-4">
            <label class="mb-2 d-block small fw-medium text-heading">Tamanho da fonte</label>
            <div class="d-flex flex-wrap gap-2" id="font-sizes"></div>
          </div>
        </div>
      </section>

      <section class="surface-card rounded-4 border shadow-theme-sm">
        <header class="border-bottom border-themed px-4 py-3 px-md-4"><h3 class="fs-6 fw-semibold text-heading m-0">Paletas de cores</h3></header>
        <div id="palettes" class="row g-3 p-4"></div>
      </section>

      <section class="surface-card rounded-4 border shadow-theme-sm">
        <header class="border-bottom border-themed px-4 py-3 px-md-4">
          <h3 class="fs-6 fw-semibold text-heading m-0">Personalização avançada</h3>
          <p class="mt-1 text-muted-tx m-0" style="font-size:12px;">Ajuste cada cor individualmente</p>
        </header>
        <div id="theme-groups" class="d-flex flex-column gap-4 p-4"></div>
        <div class="d-flex align-items-center gap-3 border-top border-themed px-4 py-3">
          <button id="reset-theme" type="button" class="btn btn-light border border-themed d-inline-flex align-items-center gap-2 px-3 fw-medium text-body" style="height:2.25rem; font-size:12px;">
            <span id="reset-icon"></span> Restaurar padrões
          </button>
          <span class="text-muted-tx" style="font-size:12px;">Remove todas as customizações e restaura as cores originais</span>
        </div>
      </section>

      <section class="surface-card rounded-4 border shadow-theme-sm">
        <header class="border-bottom border-themed px-4 py-3 px-md-4"><h3 class="fs-6 fw-semibold text-heading m-0">Layout</h3></header>
        <div class="d-flex flex-column gap-4 p-4">
          <div>
            <div class="mb-2 d-flex align-items-center justify-content-between">
              <label class="small fw-medium text-heading">Largura do menu</label>
              <span id="width-label" class="rounded-2 bg-brand-subtle px-2 py-1 fw-semibold text-brand" style="font-size:12px;">290px</span>
            </div>
            <input id="width-range" type="range" min="200" max="360" step="5" value="290" class="form-range w-100" />
            <div class="mt-1 d-flex justify-content-between text-muted-tx" style="font-size:12px;"><span>200px</span><span>360px</span></div>
          </div>
        </div>
      </section>
    </div>
@endsection

@push('scripts')
@verbatim
  <script>
    (function () {
      // ── Adapter: bridge the original UIState API onto the Alpine `ui` store ──
      const store = (window.Alpine && Alpine.store) ? Alpine.store('ui') : null;
      const FONT_KEY = 'app.ui.fontSize';
      const FONT_PX = { sm: '14px', base: '16px', lg: '18px', xl: '20px' };

      function notify(msg, type) {
        if (store && typeof store.notify === 'function') return store.notify(msg, type);
        if (window.notify) return window.notify(msg, type);
      }
      function getFontSize() {
        try { return localStorage.getItem(FONT_KEY) || 'base'; } catch { return 'base'; }
      }
      function applyFontSize() {
        document.documentElement.style.fontSize = FONT_PX[getFontSize()] || FONT_PX.base;
      }
      function setFontSize(v) {
        try { localStorage.setItem(FONT_KEY, v); } catch {}
      }
      function setDark(v) {
        if (store && typeof store.setDarkMode === 'function') store.setDarkMode(v);
        else document.documentElement.classList.toggle('dark', v);
      }
      function setThemeVar(k, v) {
        if (store && typeof store.setThemeVar === 'function') store.setThemeVar(k, v);
        else document.documentElement.style.setProperty(k, v);
      }
      function getThemeVar(k) {
        if (store && store.customTheme && store.customTheme[k]) return store.customTheme[k];
        return getComputedStyle(document.documentElement).getPropertyValue(k).trim();
      }
      function resetThemeVars() {
        if (store && typeof store.resetThemeVars === 'function') store.resetThemeVars();
      }
      function getSidebarWidth() {
        return (store && store.sidebarWidth) ? store.sidebarWidth : 290;
      }
      function setSidebarWidth(w) {
        if (store && typeof store.setSidebarWidth === 'function') store.setSidebarWidth(w);
      }

      // ── Font size ──
      const FONT_SIZES = [['sm', 'Pequena'], ['base', 'Normal'], ['lg', 'Grande'], ['xl', 'Extra']];

      function renderFontSizes() {
        const cur = getFontSize();
        document.getElementById('font-sizes').innerHTML = FONT_SIZES.map(([v, l]) =>
          `<button data-font="${v}" class="btn d-inline-flex align-items-center gap-2 border px-4 fw-medium ${cur === v ? 'text-brand' : 'border-themed text-body'}" style="height:2.5rem; ${cur === v ? 'border-color:var(--color-brand-500); background:var(--color-brand-50);' : ''}">${l}</button>`
        ).join('');
        document.querySelectorAll('[data-font]').forEach((el) =>
          el.addEventListener('click', () => {
            setFontSize(el.getAttribute('data-font'));
            applyFontSize();
            renderFontSizes();
          })
        );
      }

      // ── Theme (dark/light) ──
      document.querySelector('[data-theme-light]').addEventListener('click', () => setDark(false));
      document.querySelector('[data-theme-dark]').addEventListener('click', () => setDark(true));

      // Every palette MUST define ALL sidebar tokens so switching palettes resets prior selection.
      const PALETTES = [
        { name: 'Indigo', vars: { '--color-brand-500': '#465fff', '--color-brand-600': '#3641f5', '--tx-sidebar-bg': '#ffffff', '--tx-sidebar-active-bg': '#ecf3ff', '--tx-sidebar-text': '#475467', '--tx-sidebar-text-active': '#465fff' } },
        { name: 'Esmeralda', vars: { '--color-brand-500': '#10b981', '--color-brand-600': '#059669', '--tx-sidebar-bg': '#0f3a2e', '--tx-sidebar-active-bg': 'rgba(16,185,129,0.18)', '--tx-sidebar-text': '#a7f3d0', '--tx-sidebar-text-active': '#ffffff' } },
        { name: 'Violeta', vars: { '--color-brand-500': '#8b5cf6', '--color-brand-600': '#7c3aed', '--tx-sidebar-bg': '#1e1b4b', '--tx-sidebar-active-bg': 'rgba(139,92,246,0.2)', '--tx-sidebar-text': '#c4b5fd', '--tx-sidebar-text-active': '#ffffff' } },
        { name: 'Tangerina', vars: { '--color-brand-500': '#f97316', '--color-brand-600': '#ea580c', '--tx-sidebar-bg': '#1c1917', '--tx-sidebar-active-bg': 'rgba(249,115,22,0.18)', '--tx-sidebar-text': '#fdba74', '--tx-sidebar-text-active': '#ffffff' } },
        { name: 'Rosa', vars: { '--color-brand-500': '#ec4899', '--color-brand-600': '#db2777', '--tx-sidebar-bg': '#2d1b35', '--tx-sidebar-active-bg': 'rgba(236,72,153,0.2)', '--tx-sidebar-text': '#f9a8d4', '--tx-sidebar-text-active': '#ffffff' } },
        { name: 'Ciano', vars: { '--color-brand-500': '#06b6d4', '--color-brand-600': '#0891b2', '--tx-sidebar-bg': '#083344', '--tx-sidebar-active-bg': 'rgba(6,182,212,0.2)', '--tx-sidebar-text': '#a5f3fc', '--tx-sidebar-text-active': '#ffffff' } },
      ];
      let activePaletteIdx = -1;
      const checkIconHtml = icon('check', { size: 20, strokeWidth: 2.5 });

      function renderPalettes() {
        document.getElementById('palettes').innerHTML = PALETTES.map((p, i) => {
          const active = i === activePaletteIdx;
          return `
            <div class="col-6 col-sm-4">
              <button data-palette="${i}" class="btn w-100 overflow-hidden rounded-3 text-start p-0 ${active ? 'shadow-theme-md' : 'shadow-theme-sm'}" style="border:2px solid ${active ? 'var(--color-brand-500)' : 'var(--tx-border)'}">
                <div class="d-flex" style="height:4rem;">
                  <div class="d-flex flex-fill align-items-center justify-content-center text-white" style="background: ${p.vars['--color-brand-500']}">
                    ${active ? checkIconHtml : ''}
                  </div>
                  <div class="d-flex flex-column justify-content-center gap-1 px-1" style="width:1.5rem; background: ${p.vars['--tx-sidebar-bg'] || '#1a2231'}">
                    <span class="d-block rounded-1" style="height:3px; background:rgba(255,255,255,.3);"></span><span class="d-block rounded-1" style="height:3px; background:rgba(255,255,255,.3);"></span><span class="d-block rounded-1" style="height:3px; background:rgba(255,255,255,.3);"></span>
                  </div>
                </div>
                <div class="px-2 py-1 text-center fw-medium text-heading" style="font-size:12px; background: var(--tx-card-bg)">${p.name}</div>
              </button>
            </div>`;
        }).join('');
      }
      renderPalettes();

      // Click handler — delegated so it survives re-renders
      document.getElementById('palettes').addEventListener('click', (e) => {
        const btn = e.target.closest('[data-palette]');
        if (!btn) return;
        const idx = +btn.getAttribute('data-palette');
        activePaletteIdx = idx;
        Object.entries(PALETTES[idx].vars).forEach(([k, v]) => setThemeVar(k, v));
        renderPalettes();
        notify(`Paleta "${PALETTES[idx].name}" aplicada`, 'success');
      });

      const THEME_GROUPS = [
        { title: 'Cores principais', vars: [['--color-brand-500', 'Primária'], ['--color-success-500', 'Sucesso'], ['--color-warning-500', 'Aviso'], ['--color-error-500', 'Perigo'], ['--color-blue-light-500', 'Info']] },
        { title: 'Menu lateral', vars: [['--tx-sidebar-bg', 'Fundo'], ['--tx-sidebar-text', 'Texto'], ['--tx-sidebar-active-bg', 'Fundo ativo']] },
        { title: 'Layout', vars: [['--tx-body-bg', 'Fundo da página'], ['--tx-card-bg', 'Cards'], ['--tx-header-bg', 'Header'], ['--tx-border', 'Bordas']] },
        { title: 'Tipografia', vars: [['--tx-text-heading', 'Títulos'], ['--tx-text', 'Texto principal'], ['--tx-text-muted', 'Texto secundário']] },
      ];
      document.getElementById('theme-groups').innerHTML = THEME_GROUPS.map((g) => `
        <div>
          <p class="mb-2 fw-semibold text-uppercase text-muted-tx" style="font-size:12px; letter-spacing:.05em;">${g.title}</p>
          <div class="d-flex flex-column gap-2">
            ${g.vars.map(([key, label]) => `
              <div class="d-flex align-items-center gap-3 rounded-2 border border-themed px-3 py-2">
                <span class="flex-fill small text-heading">${label}</span>
                <span class="flex-shrink-0 rounded-2 border border-themed" style="height:1.25rem; width:1.25rem; background: ${getThemeVar(key)}"></span>
                <input type="color" data-color="${key}" value="${getThemeVar(key)}" class="form-control form-control-color" style="height:2rem; width:2.5rem;" />
              </div>`).join('')}
          </div>
        </div>`).join('');
      document.querySelectorAll('[data-color]').forEach((el) =>
        el.addEventListener('input', () => {
          activePaletteIdx = -1; // manual tweak unselects palette
          setThemeVar(el.getAttribute('data-color'), el.value);
          renderPalettes();
        })
      );

      const resetIcon = document.getElementById('reset-icon');
      if (resetIcon) resetIcon.innerHTML = icon('reset', { size: 14 });

      document.getElementById('reset-theme').addEventListener('click', () => {
        resetThemeVars();
        location.reload();
      });

      // ── Layout: sidebar width ──
      const widthRange = document.getElementById('width-range');
      const widthLabel = document.getElementById('width-label');
      const initialWidth = getSidebarWidth();
      widthRange.value = initialWidth;
      widthLabel.textContent = initialWidth + 'px';
      widthRange.addEventListener('input', (e) => {
        const w = +e.target.value;
        setSidebarWidth(w);
        widthLabel.textContent = w + 'px';
      });

      // ── Init ──
      applyFontSize();
      renderFontSizes();
    })();
  </script>
@endverbatim
@endpush
