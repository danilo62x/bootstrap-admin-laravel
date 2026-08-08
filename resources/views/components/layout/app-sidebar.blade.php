@php
    $current = '/' . request()->path();
    $sections = $menu->sections();

    // Pre-compute which groups should be opened on mount (active route inside)
    $autoOpenGroups = [];
    foreach ($sections as $section) {
        foreach ($section['items'] as $item) {
            if (!empty($item['children']) && $menu->isGroupActive($item, $current)) {
                $autoOpenGroups[] = $item['label'];
            }
        }
    }
@endphp

<aside
    x-data="{
        openGroups: @js(array_values(array_unique($autoOpenGroups))),
        dragging: false,
        toggleGroup(label) {
            const i = this.openGroups.indexOf(label);
            if (i === -1) this.openGroups.push(label);
            else this.openGroups.splice(i, 1);
        },
        isGroupOpen(label) { return this.openGroups.includes(label); }
    }"
    :style="`width: ${$store.ui.sidebarStyleWidth}`"
    :class="[
        'surface-sidebar position-fixed start-0 top-0 d-flex flex-column overflow-y-hidden border-end px-4 position-lg-static',
        $store.ui.sidebarMobileOpen ? 'is-translate-0' : 'is-translate-out',
        dragging ? 'is-no-transition user-select-none' : 'is-sidebar-transition',
    ]"
    style="z-index:50; height:100vh;"
>
    {{-- Resize handle --}}
    <div
        x-show="!$store.ui.sidebarCollapsed"
        class="position-absolute end-0 top-0 d-none d-lg-block h-100"
        style="width:6px; cursor:ew-resize;"
        @mousedown="dragging = true; window.startSidebarResize($event); const stop = () => { dragging = false; window.removeEventListener('mouseup', stop); }; window.addEventListener('mouseup', stop)"
        @dblclick="$store.ui.setSidebarWidth(290)"
        title="Arraste para redimensionar • Duplo clique para resetar"
    >
        <span
            class="position-absolute end-0 top-50 translate-middle-y rounded-start-pill"
            style="height:3rem; width:4px;"
            :style="dragging ? 'background-color:var(--color-brand-500)' : 'background-color:transparent'"
        ></span>
    </div>

    {{-- Brand --}}
    <div
        class="d-flex align-items-center pt-4 pb-3"
        :class="$store.ui.sidebarCollapsed ? 'justify-content-center' : 'justify-content-between'"
    >
        <a href="{{ route('dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none">
            <span class="d-flex align-items-center justify-content-center rounded-2 bg-brand text-white shadow-theme-sm" style="height:2.25rem; width:2.25rem;">
                <span class="fw-bold">A</span>
            </span>
            <span x-show="!$store.ui.sidebarCollapsed" data-brand-text class="fs-5 fw-semibold">
                Admin
            </span>
        </a>
        <button
            x-show="!$store.ui.sidebarCollapsed"
            type="button"
            class="is-sidebar-inactive d-none d-lg-flex align-items-center justify-content-center rounded-2 border border-themed btn p-0"
            style="height:2rem; width:2rem;"
            @click="$store.ui.toggleSidebar()"
            title="Recolher menu"
        >
            <x-icon name="chevron-right" :size="14" style="transform:rotate(180deg);" />
        </button>
    </div>

    {{-- Nav --}}
    <div class="d-flex flex-column gap-4 overflow-y-auto no-scrollbar pb-4">
        @foreach ($sections as $section)
            <nav>
                <h3
                    x-show="!$store.ui.sidebarCollapsed"
                    class="mb-2 px-2 fw-semibold text-uppercase text-muted-tx"
                    style="font-size:11px; letter-spacing:.05em;"
                >
                    {{ $section['title'] }}
                </h3>
                <ul class="d-flex flex-column gap-1 list-unstyled m-0">
                    @foreach ($section['items'] as $item)
                        <li>
                            @if (empty($item['children']))
                                {{-- Leaf link --}}
                                <a
                                    href="{{ $item['href'] ?? '#' }}"
                                    @click="if (window.innerWidth < 1024) $store.ui.toggleSidebarMobile(false)"
                                    class="d-flex align-items-center gap-3 rounded-2 px-3 py-2 small fw-medium text-decoration-none {{ $menu->isActive($current, $item['href'] ?? null) ? 'is-sidebar-active' : 'is-sidebar-inactive' }}"
                                    :class="$store.ui.sidebarCollapsed && 'justify-content-center'"
                                    :title="$store.ui.sidebarCollapsed ? '{{ $item['label'] }}' : null"
                                >
                                    <x-icon :name="$item['icon']" :size="20" />
                                    <span x-show="!$store.ui.sidebarCollapsed" class="flex-fill">{{ $item['label'] }}</span>
                                    @if (!empty($item['badge']))
                                        <span
                                            x-show="!$store.ui.sidebarCollapsed"
                                            class="rounded-pill px-2 fw-semibold text-brand"
                                            style="font-size:10px; background-color:rgba(70,95,255,.15);"
                                        >{{ $item['badge'] }}</span>
                                    @endif
                                </a>
                            @else
                                {{-- Group with children --}}
                                <button
                                    type="button"
                                    @click="toggleGroup('{{ $item['label'] }}')"
                                    class="d-flex w-100 align-items-center gap-3 rounded-2 px-3 py-2 small fw-medium border-0 bg-transparent {{ $menu->isGroupActive($item, $current) ? 'is-sidebar-active' : 'is-sidebar-inactive' }}"
                                    :class="$store.ui.sidebarCollapsed && 'justify-content-center'"
                                    :title="$store.ui.sidebarCollapsed ? '{{ $item['label'] }}' : null"
                                >
                                    <x-icon :name="$item['icon']" :size="20" />
                                    <span x-show="!$store.ui.sidebarCollapsed" class="flex-fill text-start">{{ $item['label'] }}</span>
                                    <x-icon
                                        x-show="!$store.ui.sidebarCollapsed"
                                        name="chevron-down"
                                        :size="14"
                                        ::style="isGroupOpen('{{ $item['label'] }}') ? 'transform:rotate(180deg);transition:transform .2s' : 'transition:transform .2s'"
                                    />
                                </button>
                                <ul
                                    x-show="isGroupOpen('{{ $item['label'] }}') && !$store.ui.sidebarCollapsed"
                                    x-collapse
                                    class="mt-1 ms-3 d-flex flex-column gap-1 border-start border-themed ps-3 list-unstyled"
                                    style="display: none;"
                                >
                                    @foreach ($item['children'] as $child)
                                        <li>
                                            <a
                                                href="{{ $child['href'] ?? '#' }}"
                                                @click="if (window.innerWidth < 1024) $store.ui.toggleSidebarMobile(false)"
                                                class="d-flex align-items-center gap-3 rounded-2 px-3 py-1 small fw-medium text-decoration-none {{ $menu->isActive($current, $child['href'] ?? null) ? 'is-sidebar-active' : 'is-sidebar-inactive' }}"
                                            >
                                                <span class="flex-fill">{{ $child['label'] }}</span>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </nav>
        @endforeach
    </div>

    {{-- Footer: logout --}}
    <div class="mt-auto border-top border-themed py-3">
        <form method="POST" action="{{ route('logout') }}" class="m-0">
            @csrf
            <button
                type="submit"
                class="d-flex w-100 align-items-center gap-3 rounded-2 px-3 py-2 small fw-medium is-sidebar-inactive border-0 bg-transparent"
                :class="$store.ui.sidebarCollapsed && 'justify-content-center'"
                :title="$store.ui.sidebarCollapsed ? 'Sair' : null"
            >
                <x-icon name="logout" :size="20" />
                <span x-show="!$store.ui.sidebarCollapsed">Sair</span>
            </button>
        </form>
    </div>
</aside>
