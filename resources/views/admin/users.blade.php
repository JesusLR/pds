<x-app-layout>
    <x-admin-shell
        title="Usuarios y roles"
        subtitle="Administra quién entra al panel, crea roles nuevos y define permisos sin tocar configuración ni SQL."
        badge="Acceso interno"
    >
        @php
            $status = session('status');
        @endphp

        <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.3em] text-slate-400">Roles</p>
                    <h3 class="mt-2 text-xl font-bold text-slate-900">Listado de roles</h3>
                </div>
                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-slate-600">
                    {{ count($roles) }} registrados
                </span>
            </div>

            <div class="mt-6 overflow-hidden rounded-2xl border border-slate-200">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50 text-slate-500">
                        <tr>
                            <th class="px-4 py-3 font-semibold">Clave</th>
                            <th class="px-4 py-3 font-semibold">Etiqueta</th>
                            <th class="px-4 py-3 font-semibold">Permisos</th>
                            <th class="px-4 py-3 font-semibold">Edición</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white text-slate-700">
                        @foreach ($roles as $roleKey => $role)
                            <tr>
                                <td class="px-4 py-4 font-semibold text-slate-900">{{ $roleKey }}</td>
                                <td class="px-4 py-4">{{ $role['label'] }}</td>
                                <td class="px-4 py-4">
                                    @if (in_array('*', $role['sections'], true))
                                        <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold uppercase tracking-[0.15em] text-emerald-700">Todo</span>
                                    @else
                                        <div class="flex flex-wrap gap-2">
                                            @foreach ($role['sections'] as $section)
                                                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold uppercase tracking-[0.15em] text-slate-600">
                                                    {{ $section }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @endif
                                </td>
                                <td class="px-4 py-4" x-data="{ open: false }">
                                    <button type="button" @click="open = true" class="rounded-2xl bg-slate-100 px-3 py-2 text-xs font-semibold uppercase tracking-[0.2em] text-slate-700 transition hover:bg-cyan-100 hover:text-cyan-700">
                                        Editar
                                    </button>

                                    <div x-show="open" x-transition x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 px-4 py-6" @keydown.escape.window="open = false">
                                        <div class="w-full max-w-3xl rounded-3xl bg-white p-6 shadow-2xl" @click.outside="open = false">
                                            <div class="flex items-start justify-between gap-4">
                                                <div>
                                                    <p class="text-sm font-semibold uppercase tracking-[0.3em] text-slate-400">Editar rol</p>
                                                    <h4 class="mt-2 text-xl font-bold text-slate-900">{{ $role['label'] }}</h4>
                                                </div>
                                                <button type="button" @click="open = false" class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-slate-600 transition hover:bg-slate-200">
                                                    Cerrar
                                                </button>
                                            </div>

                                            <form method="POST" action="{{ route('admin.roles.update', $roleKey) }}" class="mt-6 space-y-4">
                                                @csrf
                                                @method('put')

                                                <div class="grid gap-3 md:grid-cols-2">
                                                    <input name="key" value="{{ $roleKey }}" class="block w-full rounded-2xl border-slate-300 text-sm text-slate-700 shadow-sm focus:border-cyan-500 focus:ring-cyan-500" placeholder="Clave">
                                                    <input name="label" value="{{ $role['label'] }}" class="block w-full rounded-2xl border-slate-300 text-sm text-slate-700 shadow-sm focus:border-cyan-500 focus:ring-cyan-500" placeholder="Etiqueta">
                                                </div>

                                                <label class="flex items-center gap-3 rounded-2xl bg-slate-50 px-4 py-3 text-sm text-slate-700">
                                                    <input type="checkbox" name="grant_all" value="1" class="rounded border-slate-300 text-cyan-600 shadow-sm focus:ring-cyan-500" @checked(in_array('*', $role['sections'], true))>
                                                    Acceso completo
                                                </label>

                                                <div class="grid gap-2 md:grid-cols-2 xl:grid-cols-3 max-h-72 overflow-y-auto pr-1">
                                                    @foreach ($sections as $section)
                                                        <label class="flex items-center gap-2 rounded-2xl bg-slate-50 px-3 py-2 text-xs text-slate-700">
                                                            <input type="checkbox" name="sections[]" value="{{ $section }}" class="rounded border-slate-300 text-cyan-600 shadow-sm focus:ring-cyan-500" @checked(in_array('*', $role['sections'], true) || in_array($section, $role['sections'], true))>
                                                            {{ ucfirst($section) }}
                                                        </label>
                                                    @endforeach
                                                </div>

                                                <div class="flex justify-end gap-3">
                                                    <button type="button" @click="open = false" class="rounded-2xl border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                                                        Cancelar
                                                    </button>
                                                    <x-primary-button>Actualizar rol</x-primary-button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </article>

        <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.3em] text-slate-400">Nuevo rol</p>
                    <h3 class="mt-2 text-xl font-bold text-slate-900">Crear perfil desde el panel</h3>
                </div>
                @if ($status === 'role-created')
                    <span class="rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-emerald-700">
                        Rol creado
                    </span>
                @elseif ($status === 'role-updated')
                    <span class="rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-emerald-700">
                        Rol actualizado
                    </span>
                @endif
            </div>

            <form method="POST" action="{{ route('admin.roles.store') }}" class="mt-6 grid gap-6 xl:grid-cols-[220px_1fr]">
                @csrf

                <div class="space-y-4">
                    <div>
                        <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Clave</label>
                        <input name="key" placeholder="coordinador" class="mt-2 block w-full rounded-2xl border-slate-300 text-sm text-slate-700 shadow-sm focus:border-cyan-500 focus:ring-cyan-500">
                    </div>

                    <div>
                        <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Etiqueta</label>
                        <input name="label" placeholder="Coordinador" class="mt-2 block w-full rounded-2xl border-slate-300 text-sm text-slate-700 shadow-sm focus:border-cyan-500 focus:ring-cyan-500">
                    </div>

                    <label class="flex items-center gap-3 rounded-2xl bg-slate-50 px-4 py-3 text-sm text-slate-700">
                        <input type="checkbox" name="grant_all" value="1" class="rounded border-slate-300 text-cyan-600 shadow-sm focus:ring-cyan-500">
                        Acceso completo
                    </label>

                    <x-primary-button>Crear rol</x-primary-button>
                </div>

                <div class="grid gap-2 md:grid-cols-2 xl:grid-cols-3">
                    @foreach ($sections as $section)
                        <label class="flex items-center gap-3 rounded-2xl bg-slate-50 px-4 py-3 text-sm text-slate-700">
                            <input type="checkbox" name="sections[]" value="{{ $section }}" class="rounded border-slate-300 text-cyan-600 shadow-sm focus:ring-cyan-500">
                            {{ ucfirst($section) }}
                        </label>
                    @endforeach
                </div>
            </form>
        </article>

        <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.3em] text-slate-400">Gestión</p>
                    <h3 class="mt-2 text-xl font-bold text-slate-900">Asignación de roles</h3>
                </div>
                @if ($status === 'user-role-updated')
                    <span class="rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-emerald-700">
                        Usuario actualizado
                    </span>
                @endif
            </div>

            <div class="mt-6 overflow-hidden rounded-2xl border border-slate-200">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50 text-slate-500">
                        <tr>
                            <th class="px-4 py-3 font-semibold">Usuario</th>
                            <th class="px-4 py-3 font-semibold">Correo</th>
                            <th class="px-4 py-3 font-semibold">Rol actual</th>
                            <th class="px-4 py-3 font-semibold">Actualizar</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white text-slate-700">
                        @foreach ($users as $managedUser)
                            <tr>
                                <td class="px-4 py-4">
                                    <p class="font-semibold text-slate-900">{{ $managedUser->name }}</p>
                                    @if (auth()->id() === $managedUser->id)
                                        <p class="text-xs uppercase tracking-[0.2em] text-cyan-600">sesión actual</p>
                                    @endif
                                </td>
                                <td class="px-4 py-4">{{ $managedUser->email }}</td>
                                <td class="px-4 py-4">{{ $managedUser->roleLabel() }}</td>
                                <td class="px-4 py-4">
                                    <form method="POST" action="{{ route('admin.users.update', $managedUser) }}" class="flex flex-col gap-3 sm:flex-row sm:items-center">
                                        @csrf
                                        @method('patch')

                                        <select name="role" class="rounded-2xl border-slate-300 text-sm text-slate-700 shadow-sm focus:border-cyan-500 focus:ring-cyan-500">
                                            @foreach ($roles as $roleKey => $role)
                                                <option value="{{ $roleKey }}" @selected($managedUser->role === $roleKey)>{{ $role['label'] }}</option>
                                            @endforeach
                                        </select>

                                        <x-primary-button>Guardar</x-primary-button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </article>
    </x-admin-shell>
</x-app-layout>