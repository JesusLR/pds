<x-app-layout>
    <x-admin-shell
        title="Configuración"
        subtitle="Ajusta convenciones del panel, etiquetas internas y reglas base para tus pruebas."
        badge="Preferencias"
    >
        <div class="grid gap-4 md:grid-cols-2">
            <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-slate-400">Convenciones</p>
                <div class="mt-5 space-y-4 text-sm text-slate-600">
                    <div class="rounded-2xl bg-slate-50 p-4">Prefijo sugerido para módulos: <span class="font-semibold text-slate-900">MOD-</span></div>
                    <div class="rounded-2xl bg-slate-50 p-4">Prefijo sugerido para ejecuciones: <span class="font-semibold text-slate-900">RUN-</span></div>
                    <div class="rounded-2xl bg-slate-50 p-4">Escala de prioridad: baja, media, alta, crítica.</div>
                </div>
            </article>

            <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-slate-400">Entorno</p>
                <div class="mt-5 space-y-4 text-sm text-slate-600">
                    <div class="rounded-2xl bg-slate-50 p-4">Uso previsto: pruebas manuales y seguimiento interno.</div>
                    <div class="rounded-2xl bg-slate-50 p-4">Framework base: Laravel 12 con Breeze y Tailwind.</div>
                    <div class="rounded-2xl bg-slate-50 p-4">Siguiente paso recomendado: persistir módulos y casos en base de datos.</div>
                </div>
            </article>

            <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm md:col-span-2">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-slate-400">Roles y permisos</p>
                        <h3 class="mt-2 text-xl font-bold text-slate-900">Mapa centralizado de acceso</h3>
                        <p class="mt-2 text-sm text-slate-600">Los permisos ahora se leen desde la tabla de roles. La lógica de rutas y el sidebar siguen usando la misma fuente, pero ya puedes crear o editar perfiles desde el panel.</p>
                    </div>
                    @if (auth()->user()->canAccessSection('users'))
                        <a href="{{ route('admin.users.index') }}" class="rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800">
                            Gestionar usuarios
                        </a>
                    @endif
                </div>

                <div class="mt-6 grid gap-4 md:grid-cols-3">
                    @foreach (\App\Models\User::availableRoles() as $roleKey => $role)
                        <div class="rounded-2xl bg-slate-50 p-5">
                            <p class="text-base font-semibold text-slate-900">{{ $role['label'] }}</p>
                            <p class="mt-1 text-xs uppercase tracking-[0.2em] text-slate-500">{{ $roleKey }}</p>
                            <div class="mt-4 flex flex-wrap gap-2">
                                @foreach ($role['sections'] as $section)
                                    <span class="rounded-full bg-white px-3 py-1 text-xs font-semibold uppercase tracking-[0.15em] text-slate-600">
                                        {{ $section === '*' ? 'Todo' : $section }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </article>
        </div>
    </x-admin-shell>
</x-app-layout>