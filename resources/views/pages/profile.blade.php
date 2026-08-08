@extends('layouts.app')

@php
    $user = session('user');
    $userName = $user['name'] ?? 'Convidado';
    $userRole = $user['role'] ?? '—';
    $userEmail = $user['email'] ?? '';
    $initials = '?';
    if (!empty($user['name'])) {
        $parts = explode(' ', trim($user['name']));
        $initials = strtoupper(substr($parts[0], 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : ''));
    }
@endphp

@section('content')
    <div class="d-flex flex-column gap-4">
      <section class="surface-card rounded-4 border shadow-theme-sm p-4">
        <div class="d-flex flex-column align-items-center gap-4 flex-md-row align-items-md-start justify-content-md-between">
          <div class="d-flex flex-column align-items-center gap-4 flex-md-row align-items-md-center">
            <span id="avatar" class="d-flex align-items-center justify-content-center rounded-circle bg-brand fs-3 fw-bold text-white shadow-theme-md" style="height:5rem; width:5rem;">{{ $initials }}</span>
            <div class="text-center text-md-start">
              <h1 id="user-name" class="fs-4 fw-semibold text-heading m-0">{{ $userName }}</h1>
              <p id="user-role" class="small text-muted-tx m-0">{{ $userRole }}</p>
              <p id="user-email" class="mt-1 text-muted-tx m-0" style="font-size:12px;">{{ $userEmail }}</p>
              <div class="mt-3 d-flex flex-wrap align-items-center justify-content-center gap-2 justify-content-md-start">
                <span class="d-inline-flex align-items-center rounded-pill px-2 py-1 fw-medium" style="font-size:12px; background:rgba(18,183,106,.1); color:var(--color-success-500);"><span class="me-1 d-inline-flex rounded-circle align-self-center" style="height:.5rem; width:.5rem; background:var(--color-success-500);"></span> Online</span>
                <span class="d-inline-flex rounded-pill px-2 py-1 fw-medium text-brand" style="font-size:12px; background:rgba(70,95,255,.1);">Premium</span>
              </div>
            </div>
          </div>
          <div class="d-flex gap-2">
            <button class="btn btn-light border border-themed d-inline-flex align-items-center gap-2 px-4 fw-medium text-body" style="height:2.5rem;">Mensagem</button>
            <button class="btn btn-brand d-inline-flex align-items-center gap-2 px-4 fw-medium" style="height:2.5rem;">Editar perfil</button>
          </div>
        </div>
      </section>

      <div class="row g-4">
        <div class="col-12 col-sm-4"><div class="surface-card rounded-4 border p-4 shadow-theme-sm h-100"><p class="text-muted-tx m-0" style="font-size:12px;">Pedidos</p><p class="mt-1 fs-2 fw-bold text-heading m-0">128</p></div></div>
        <div class="col-12 col-sm-4"><div class="surface-card rounded-4 border p-4 shadow-theme-sm h-100"><p class="text-muted-tx m-0" style="font-size:12px;">Projetos</p><p class="mt-1 fs-2 fw-bold text-heading m-0">12</p></div></div>
        <div class="col-12 col-sm-4"><div class="surface-card rounded-4 border p-4 shadow-theme-sm h-100"><p class="text-muted-tx m-0" style="font-size:12px;">Membro desde</p><p class="mt-1 fs-2 fw-bold text-heading m-0">2024</p></div></div>
      </div>

      <section class="surface-card rounded-4 border shadow-theme-sm">
        <header class="border-bottom border-themed px-4 py-3 px-md-4"><h3 class="fs-6 fw-semibold text-heading m-0">Habilidades</h3></header>
        <div id="skills" class="d-flex flex-column gap-4 p-4"></div>
      </section>
    </div>
@endsection

@push('scripts')
@verbatim
  <script>
    const SKILLS = [
      { name: 'Frontend / TypeScript', level: 92 },
      { name: 'Bootstrap 5', level: 88 },
      { name: 'UX & Product Design', level: 76 },
      { name: 'Node.js', level: 70 },
    ];
    document.getElementById('skills').innerHTML = SKILLS.map((s) => `
      <div>
        <div class="mb-1 d-flex align-items-center justify-content-between small">
          <span class="fw-medium text-heading">${s.name}</span>
          <span class="text-muted-tx" style="font-size:12px;">${s.level}%</span>
        </div>
        <div class="overflow-hidden rounded-pill" style="height:.5rem; background:var(--tx-border-subtle);">
          <div class="h-100 rounded-pill bg-brand" style="width: ${s.level}%"></div>
        </div>
      </div>`).join('');
  </script>
@endverbatim
@endpush
