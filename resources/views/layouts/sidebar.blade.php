@php
    use App\Helpers\MenuHelper;
    $menuGroups = MenuHelper::getMenuGroups();
    $currentPath = request()->path();
@endphp

<aside id="sidebar"
    class="fixed flex flex-col mt-0 top-0 px-5 left-0 bg-white dark:bg-gray-900 dark:border-gray-800 text-gray-900 h-screen transition-all duration-300 ease-in-out z-99999 border-r border-gray-200"
    x-data="{
        openSubmenus: {},
        openSubSubmenus: {},

        init() {
            this.initializeActiveMenus();
        },

        initializeActiveMenus() {
            const currentPath = '{{ $currentPath }}';

            @foreach ($menuGroups as $groupIndex => $menuGroup)
                @foreach ($menuGroup['items'] as $itemIndex => $item)
                    @if (isset($item['subItems']))
                        @foreach ($item['subItems'] as $subIndex => $subItem)
                            {{-- Check if a level-2 item itself is active --}}
                            @if (!isset($subItem['subItems']))
                                if (currentPath === '{{ ltrim($subItem['path'], '/') }}' ||
                                    window.location.pathname === '{{ $subItem['path'] }}') {
                                    this.openSubmenus['{{ $groupIndex }}-{{ $itemIndex }}'] = true;
                                }
                            @else
                                {{-- Check if any level-3 item is active --}}
                                @foreach ($subItem['subItems'] as $subSubItem)
                                    if (currentPath === '{{ ltrim($subSubItem['path'], '/') }}' ||
                                        window.location.pathname === '{{ $subSubItem['path'] }}') {
                                        this.openSubmenus['{{ $groupIndex }}-{{ $itemIndex }}'] = true;
                                        this.openSubSubmenus['{{ $groupIndex }}-{{ $itemIndex }}-{{ $subIndex }}'] = true;
                                    }
                                @endforeach
                            @endif
                        @endforeach
                    @endif
                @endforeach
            @endforeach
        },

        toggleSubmenu(key) {
            const newState = !this.openSubmenus[key];
            if (newState) {
                // Close all level-1 submenus when opening a new one
                this.openSubmenus = {};
                this.openSubSubmenus = {};
            }
            this.openSubmenus[key] = newState;
        },

        toggleSubSubmenu(key) {
            this.openSubSubmenus[key] = !this.openSubSubmenus[key];
        },

        isSubmenuOpen(key) {
            return this.openSubmenus[key] || false;
        },

        isSubSubmenuOpen(key) {
            return this.openSubSubmenus[key] || false;
        },

        isActive(path) {
            return window.location.pathname === path ||
                   '{{ $currentPath }}' === path.replace(/^\//, '');
        }
    }"
    :class="{
        'w-[290px]': $store.sidebar.isExpanded || $store.sidebar.isMobileOpen || $store.sidebar.isHovered,
        'w-[90px]': !$store.sidebar.isExpanded && !$store.sidebar.isHovered,
        'translate-x-0': $store.sidebar.isMobileOpen,
        '-translate-x-full xl:translate-x-0': !$store.sidebar.isMobileOpen
    }"
    @mouseenter="if (!$store.sidebar.isExpanded) $store.sidebar.setHovered(true)"
    @mouseleave="$store.sidebar.setHovered(false)">

    <!-- Logo Section -->
    <div class="pt-8 pb-7 flex items-center gap-3"
        :class="(!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen) ? 
        'xl:justify-center' : 'justify-start px-4'">
        
        <!-- Logo Icon (Kecil saat sidebar tutup) -->
        <img src="{{ asset('images/logo/logo.png') }}" alt="Logo" width="32" height="32" 
            x-show="!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen" />
        
        <!-- Logo Utama (Tampil saat sidebar buka) -->
        <div class="flex items-center gap-2" 
            x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen">
            <img src="{{ asset('images/logo/logo.png') }}" alt="Logo" width="32" height="32" />
            <span class="font-bold text-gray-800 dark:text-white whitespace-nowrap">SMK DAARUT TAUHIID</span>
        </div>
    </div>

    <!-- Navigation Menu -->
    <div class="flex flex-col overflow-y-auto duration-300 ease-linear no-scrollbar">
        <nav class="mb-6">
            <div class="flex flex-col gap-4">

                @foreach ($menuGroups as $groupIndex => $menuGroup)
                    <div>
                        <!-- Group Title -->
                        <h2 class="mb-4 text-xs uppercase flex leading-[20px] text-gray-400"
                            :class="(!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen) ?
                            'lg:justify-center' : 'justify-start'">
                            <template x-if="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen">
                                <span>{{ $menuGroup['title'] }}</span>
                            </template>
                            <template x-if="!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M5.99915 10.2451C6.96564 10.2451 7.74915 11.0286 7.74915 11.9951V12.0051C7.74915 12.9716 6.96564 13.7551 5.99915 13.7551C5.03265 13.7551 4.24915 12.9716 4.24915 12.0051V11.9951C4.24915 11.0286 5.03265 10.2451 5.99915 10.2451ZM17.9991 10.2451C18.9656 10.2451 19.7491 11.0286 19.7491 11.9951V12.0051C19.7491 12.9716 18.9656 13.7551 17.9991 13.7551C17.0326 13.7551 16.2491 12.9716 16.2491 12.0051V11.9951C16.2491 11.0286 17.0326 10.2451 17.9991 10.2451ZM13.7491 11.9951C13.7491 11.0286 12.9656 10.2451 11.9991 10.2451C11.0326 10.2451 10.2491 11.0286 10.2491 11.9951V12.0051C10.2491 12.9716 11.0326 13.7551 11.9991 13.7551C12.9656 13.7551 13.7491 12.9716 13.7491 12.0051V11.9951Z" fill="currentColor"/>
                                </svg>
                            </template>
                        </h2>

                        <!-- Level 1 items -->
                        <ul class="flex flex-col gap-1">
                            @foreach ($menuGroup['items'] as $itemIndex => $item)
                                @php $l1Key = $groupIndex . '-' . $itemIndex; @endphp
                                <li>
                                    @if (isset($item['subItems']))
                                        {{-- ── LEVEL 1: has children ── --}}
                                        <button @click="toggleSubmenu('{{ $l1Key }}')"
                                            class="menu-item group w-full"
                                            :class="[
                                                isSubmenuOpen('{{ $l1Key }}') ? 'menu-item-active' : 'menu-item-inactive',
                                                !$store.sidebar.isExpanded && !$store.sidebar.isHovered ? 'xl:justify-center' : 'xl:justify-start'
                                            ]">
                                            <span :class="isSubmenuOpen('{{ $l1Key }}') ? 'menu-item-icon-active' : 'menu-item-icon-inactive'">
                                                {!! MenuHelper::getIconSvg($item['icon']) !!}
                                            </span>
                                            <span x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen"
                                                class="menu-item-text">
                                                {{ $item['name'] }}
                                            </span>
                                            <svg x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen"
                                                class="ml-auto w-5 h-5 transition-transform duration-200"
                                                :class="{ 'rotate-180 text-brand-500': isSubmenuOpen('{{ $l1Key }}') }"
                                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                            </svg>
                                        </button>

                                        {{-- Level 2 list --}}
                                        <div x-show="isSubmenuOpen('{{ $l1Key }}') && ($store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen)"
                                            x-transition>
                                            <ul class="mt-1 space-y-0.5 ml-9">
                                                @foreach ($item['subItems'] as $subIndex => $subItem)
                                                    @php $l2Key = $l1Key . '-' . $subIndex; @endphp
                                                    <li>
                                                        @if (isset($subItem['subItems']))
                                                            {{-- ── LEVEL 2: has children (sub-submenu) ── --}}
                                                            <button @click="toggleSubSubmenu('{{ $l2Key }}')"
                                                                class="menu-dropdown-item w-full flex items-center justify-between pr-2"
                                                                :class="isSubSubmenuOpen('{{ $l2Key }}') ? 'menu-dropdown-item-active' : 'menu-dropdown-item-inactive'">
                                                                <span>{{ $subItem['name'] }}</span>
                                                                <svg class="w-4 h-4 transition-transform duration-200 shrink-0"
                                                                    :class="{ 'rotate-180 text-brand-500': isSubSubmenuOpen('{{ $l2Key }}') }"
                                                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                                                </svg>
                                                            </button>

                                                            {{-- Level 3 list --}}
                                                            <div x-show="isSubSubmenuOpen('{{ $l2Key }}')"
                                                                x-transition>
                                                                <ul class="mt-0.5 space-y-0.5 ml-4 border-l border-gray-200 dark:border-gray-700 pl-3">
                                                                    @foreach ($subItem['subItems'] as $subSubItem)
                                                                        <li>
                                                                            <a href="{{ $subSubItem['path'] }}"
                                                                                class="menu-dropdown-item text-sm"
                                                                                :class="isActive('{{ $subSubItem['path'] }}') ? 'menu-dropdown-item-active' : 'menu-dropdown-item-inactive'">
                                                                                {{ $subSubItem['name'] }}
                                                                            </a>
                                                                        </li>
                                                                    @endforeach
                                                                </ul>
                                                            </div>

                                                        @else
                                                            {{-- ── LEVEL 2: plain link ── --}}
                                                            <a href="{{ $subItem['path'] }}"
                                                                class="menu-dropdown-item"
                                                                :class="isActive('{{ $subItem['path'] }}') ? 'menu-dropdown-item-active' : 'menu-dropdown-item-inactive'">
                                                                {{ $subItem['name'] }}
                                                                <span class="flex items-center gap-1 ml-auto">
                                                                    @if (!empty($subItem['new']))
                                                                        <span :class="isActive('{{ $subItem['path'] }}') ? 'menu-dropdown-badge menu-dropdown-badge-active' : 'menu-dropdown-badge menu-dropdown-badge-inactive'">new</span>
                                                                    @endif
                                                                    @if (!empty($subItem['pro']))
                                                                        <span :class="isActive('{{ $subItem['path'] }}') ? 'menu-dropdown-badge-pro menu-dropdown-badge-pro-active' : 'menu-dropdown-badge-pro menu-dropdown-badge-pro-inactive'">pro</span>
                                                                    @endif
                                                                </span>
                                                            </a>
                                                        @endif
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>

                                    @else
                                        {{-- ── LEVEL 1: plain link ── --}}
                                        <a href="{{ $item['path'] }}" class="menu-item group"
                                            :class="[
                                                isActive('{{ $item['path'] }}') ? 'menu-item-active' : 'menu-item-inactive',
                                                (!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen) ? 'xl:justify-center' : 'justify-start'
                                            ]">
                                            <span :class="isActive('{{ $item['path'] }}') ? 'menu-item-icon-active' : 'menu-item-icon-inactive'">
                                                {!! MenuHelper::getIconSvg($item['icon']) !!}
                                            </span>
                                            <span x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen"
                                                class="menu-item-text">
                                                {{ $item['name'] }}
                                            </span>
                                        </a>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach

            </div>
        </nav>

        <!-- Sidebar Widget -->
        <div x-data x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen"
            x-transition class="mt-auto">
            @include('layouts.sidebar-widget')
        </div>
    </div>
</aside>

<!-- Mobile Overlay -->
<div x-show="$store.sidebar.isMobileOpen"
    @click="$store.sidebar.setMobileOpen(false)"
    class="fixed z-50 h-screen w-full bg-gray-900/50"></div>
