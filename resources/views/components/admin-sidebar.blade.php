@php
    $linkClass = static fn (bool $active): string => $active
        ? 'flex items-center gap-3 rounded-2xl bg-white/10 px-4 py-3 text-sm font-medium text-white transition hover:bg-white/15'
        : 'flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium text-slate-300 transition hover:bg-white/5 hover:text-white';

    $iconClass = static fn (bool $active): string => $active
        ? 'rounded-xl bg-cyan-400/20 p-2 text-cyan-300'
        : 'rounded-xl bg-white/5 p-2 text-slate-300';

    $links = [
        [
            'label' => 'Resumen general',
            'route' => 'dashboard',
            'active' => request()->routeIs('dashboard'),
            'icon' => 'home',
            'permission' => 'dashboard',
        ],
        [
            'label' => 'Módulos',
            'route' => 'admin.modules',
            'active' => request()->routeIs('admin.modules'),
            'icon' => 'menu',
            'permission' => 'modules',
        ],
        [
            'label' => 'Casos y escenarios',
            'route' => 'admin.cases',
            'active' => request()->routeIs('admin.cases'),
            'icon' => 'document',
            'permission' => 'cases',
        ],
        [
            'label' => 'Ejecuciones',
            'route' => 'admin.executions',
            'active' => request()->routeIs('admin.executions'),
            'icon' => 'grid',
            'permission' => 'executions',
        ],
        [
            'label' => 'IA',
            'route' => 'admin.ia.index',
            'active' => request()->routeIs('admin.ia.*'),
            'icon' => 'spark',
            'permission' => 'ia',
            'children' => [
                [
                    'label' => 'Chat bot',
                    'route' => 'admin.ia.chatbot',
                    'active' => request()->routeIs('admin.ia.chatbot'),
                    'permission' => 'ia.chatbot',
                ],
                [
                    'label' => 'Prompt Library',
                    'route' => 'admin.ia.prompts',
                    'active' => request()->routeIs('admin.ia.prompts'),
                    'permission' => 'ia.prompts',
                ],
                [
                    'label' => 'Evaluaciones',
                    'route' => 'admin.ia.evaluaciones',
                    'active' => request()->routeIs('admin.ia.evaluaciones'),
                    'permission' => 'ia.evaluaciones',
                ],
                [
                    'label' => 'Historial',
                    'route' => 'admin.ia.historial',
                    'active' => request()->routeIs('admin.ia.historial'),
                    'permission' => 'ia.historial',
                ],
            ],
        ],
        [
            'label' => 'Configuración',
            'route' => 'admin.settings',
            'active' => request()->routeIs('admin.settings'),
            'icon' => 'settings',
            'permission' => 'settings',
        ],
        [
            'label' => 'Usuarios y roles',
            'route' => 'admin.users.index',
            'active' => request()->routeIs('admin.users.*'),
            'icon' => 'user',
            'permission' => 'users',
        ],
        [
            'label' => 'Perfil',
            'route' => 'profile.edit',
            'active' => request()->routeIs('profile.*'),
            'icon' => 'user',
            'permission' => 'profile',
        ],
    ];

    $user = auth()->user();

    $links = array_values(array_filter(array_map(
        static function (array $link) use ($user): ?array {
            $canAccessParent = $user?->canAccessSection($link['permission']) ?? false;

            if (! isset($link['children'])) {
                return $canAccessParent ? $link : null;
            }

            $children = array_values(array_filter(
                $link['children'],
                static fn (array $child): bool => $user?->canAccessSection($child['permission']) ?? false,
            ));

            if (! $canAccessParent && $children === []) {
                return null;
            }

            $link['children'] = $children;
            $link['can_access_parent'] = $canAccessParent;

            return $link;
        },
        $links,
    )));
@endphp

<aside class="overflow-hidden rounded-3xl bg-slate-900 text-slate-100 shadow-2xl shadow-slate-300/40">
    <div class="border-b border-white/10 px-6 py-7">
        <div class="flex items-center gap-4">
            <div class="flex h-14 w-14 items-center justify-center overflow-hidden rounded-2xl bg-white/10 ring-1 ring-white/10">
                <img src="{{ Vite::asset('resources/img/logo.png') }}" alt="Logo" class="h-full w-full scale-110 object-cover">
            </div>
            <div>
                <p class="text-lg font-semibold">PDS</p>
                <p class="text-sm text-slate-400">Módulos de prueba internos</p>
            </div>
        </div>
    </div>

    <div class="px-4 py-5">
        <p class="px-2 text-xs font-semibold uppercase tracking-[0.3em] text-slate-500">Navegación</p>
        <nav class="mt-4 space-y-2">
            @foreach ($links as $link)
                @if (isset($link['children']))
                    @php
                        $isGroupActive = $link['active'] || array_reduce(
                            $link['children'],
                            static fn (bool $carry, array $child): bool => $carry || $child['active'],
                            false,
                        );
                    @endphp
                    <div x-data="{ open: {{ $isGroupActive ? 'true' : 'false' }} }" class="space-y-2">
                        <button type="button" @click="open = !open" class="w-full {{ $linkClass($isGroupActive) }} justify-between">
                            <span class="flex items-center gap-3">
                                <span class="{{ $iconClass($isGroupActive) }}">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12h18" />
                                    </svg>
                                </span>
                                {{ $link['label'] }}
                            </span>
                            <svg class="h-4 w-4 transition" :class="open ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                            </svg>
                        </button>

                        <div x-show="open" x-transition class="space-y-1 pl-4">
                            @if ($link['can_access_parent'])
                                <a href="{{ route($link['route']) }}" class="{{ $linkClass($link['active']) }} py-2">
                                    Panel IA
                                </a>
                            @endif

                            @foreach ($link['children'] as $child)
                                <a href="{{ route($child['route']) }}" class="{{ $linkClass($child['active']) }} py-2">
                                    {{ $child['label'] }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @else
                    <a href="{{ route($link['route']) }}" class="{{ $linkClass($link['active']) }}">
                        <span class="{{ $iconClass($link['active']) }}">
                            @if ($link['icon'] === 'home')
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12 12 4l9 8" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 10.5V20h14v-9.5" />
                                </svg>
                            @elseif ($link['icon'] === 'menu')
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h10" />
                                </svg>
                            @elseif ($link['icon'] === 'document')
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h8M8 12h8m-8 5h5" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 3h12a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z" />
                                </svg>
                            @elseif ($link['icon'] === 'grid')
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 5h14v14H5z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 9h6v6H9z" />
                                </svg>
                            @elseif ($link['icon'] === 'settings')
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15.5A3.5 3.5 0 1 0 12 8.5a3.5 3.5 0 0 0 0 7Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09a1.65 1.65 0 0 0-1-1.51 1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.6 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 8a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 8 4.6a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 8c.64.24 1.1.85 1.1 1.54V10a2 2 0 1 1 0 4h-.09c-.69 0-1.3.46-1.51 1Z" />
                                </svg>
                            @else
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 20a6 6 0 0 1 12 0" />
                                </svg>
                            @endif
                        </span>
                        {{ $link['label'] }}
                    </a>
                @endif
            @endforeach
        </nav>
    </div>

    <div class="border-t border-white/10 px-6 py-5">
        <div class="rounded-2xl bg-white/5 p-4">
            <p class="text-sm font-semibold text-white">Sesión activa</p>
            <p class="mt-1 text-sm text-slate-400">{{ Auth::user()->name }}</p>
            <p class="text-xs uppercase tracking-[0.25em] text-emerald-300">{{ Auth::user()->email }}</p>
        </div>
    </div>
</aside>