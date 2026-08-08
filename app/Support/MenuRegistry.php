<?php

namespace App\Support;

class MenuRegistry
{
    /**
     * Sectioned menu (Tailwind family).
     * Icons are IconBase SVG names (see resources/views/components/icon.blade.php).
     *
     * @return array<int, array<string, mixed>>
     */
    public function sections(): array
    {
        return [
            [
                'title' => 'Menu',
                'items' => [
                    ['label' => 'Dashboard', 'icon' => 'dashboard', 'href' => '/dashboard'],
                    ['label' => 'Analytics', 'icon' => 'chart', 'href' => '/charts'],
                ],
            ],
            [
                'title' => 'Dados',
                'items' => [
                    ['label' => 'Formulários', 'icon' => 'forms', 'href' => '/forms'],
                    ['label' => 'Tabelas', 'icon' => 'tables', 'href' => '/tables'],
                ],
            ],
            [
                'title' => 'Aplicações',
                'items' => [
                    ['label' => 'Caixa de entrada', 'icon' => 'mail', 'href' => '/inbox', 'badge' => '3'],
                    ['label' => 'Arquivos', 'icon' => 'package', 'href' => '/file-manager'],
                    ['label' => 'Galeria', 'icon' => 'grid', 'href' => '/gallery'],
                    ['label' => 'Financeiro', 'icon' => 'dollar', 'children' => [
                        ['label' => 'Faturas', 'icon' => 'dollar', 'href' => '/invoice'],
                        ['label' => 'Cobrança', 'icon' => 'tag', 'href' => '/billing'],
                    ]],
                    ['label' => 'Documentação', 'icon' => 'help', 'href' => '/documentation'],
                ],
            ],
            [
                'title' => 'UI',
                'items' => [
                    ['label' => 'Componentes', 'icon' => 'grid', 'children' => [
                        ['label' => 'Componentes UI', 'icon' => 'grid', 'href' => '/components'],
                        ['label' => 'Componentes avançados', 'icon' => 'zap', 'href' => '/ui-advanced'],
                        ['label' => 'Tipografia', 'icon' => 'type', 'href' => '/typography'],
                    ]],
                    ['label' => 'Integrações & Libs', 'icon' => 'package', 'href' => '/integrations', 'badge' => 'novo'],
                    ['label' => 'Planos & Preços', 'icon' => 'tag', 'href' => '/pricing'],
                ],
            ],
            [
                'title' => 'Páginas',
                'items' => [
                    ['label' => 'Utilitárias', 'icon' => 'info', 'children' => [
                        ['label' => 'Em breve', 'icon' => 'rocket', 'href' => '/coming-soon'],
                        ['label' => 'Manutenção', 'icon' => 'settings', 'href' => '/maintenance'],
                        ['label' => 'Erro 404', 'icon' => 'x', 'href' => '/not-found'],
                    ]],
                ],
            ],
            [
                'title' => 'Conta',
                'items' => [
                    ['label' => 'Perfil', 'icon' => 'user', 'href' => '/profile'],
                    ['label' => 'Configurações', 'icon' => 'settings', 'href' => '/settings'],
                ],
            ],
        ];
    }

    public function isActive(string $current, ?string $href): bool
    {
        if (!$href) return false;
        return $current === $href || str_starts_with($current, rtrim($href, '/') . '/');
    }

    /** @param array<string, mixed> $item */
    public function isGroupActive(array $item, string $current): bool
    {
        if (empty($item['children'])) return false;
        foreach ($item['children'] as $child) {
            if (!empty($child['children'])) {
                if ($this->isGroupActive($child, $current)) return true;
            } elseif ($this->isActive($current, $child['href'] ?? null)) {
                return true;
            }
        }
        return false;
    }
}
