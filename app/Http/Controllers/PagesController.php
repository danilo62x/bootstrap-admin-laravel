<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PagesController extends Controller
{
    // ─── Authenticated admin pages ───────────────────────────────
    public function dashboard(): View     { return view('pages.dashboard', ['pageTitle' => 'Dashboard']); }
    public function charts(): View        { return view('pages.charts', ['pageTitle' => 'Gráficos & Analytics']); }
    public function forms(): View         { return view('pages.forms', ['pageTitle' => 'Formulários']); }
    public function tables(): View        { return view('pages.tables', ['pageTitle' => 'Tabelas']); }
    public function components(): View    { return view('pages.components', ['pageTitle' => 'Componentes']); }
    public function uiAdvanced(): View    { return view('pages.ui-advanced', ['pageTitle' => 'Componentes Avançados']); }
    public function typography(): View    { return view('pages.typography', ['pageTitle' => 'Tipografia']); }
    public function integrations(): View  { return view('pages.integrations', ['pageTitle' => 'Integrações & Bibliotecas']); }
    public function profile(): View       { return view('pages.profile', ['pageTitle' => 'Meu Perfil']); }
    public function pricing(): View       { return view('pages.pricing', ['pageTitle' => 'Planos & Preços']); }
    public function settings(): View      { return view('pages.settings', ['pageTitle' => 'Configurações']); }

    // ─── App pages ───────────────────────────────────────────────
    public function inbox(): View         { return view('pages.inbox', ['pageTitle' => 'Caixa de entrada']); }
    public function fileManager(): View   { return view('pages.file-manager', ['pageTitle' => 'Arquivos']); }
    public function gallery(): View       { return view('pages.gallery', ['pageTitle' => 'Galeria']); }
    public function invoice(): View       { return view('pages.invoice', ['pageTitle' => 'Fatura']); }
    public function billing(): View       { return view('pages.billing', ['pageTitle' => 'Cobrança']); }
    public function documentation(): View { return view('pages.documentation', ['pageTitle' => 'Documentação']); }

    // ─── Public / standalone pages ───────────────────────────────
    public function landing(): View       { return view('pages.landing'); }
    public function maintenance(): View   { return view('pages.maintenance'); }
    public function comingSoon(): View    { return view('pages.coming-soon'); }
}
