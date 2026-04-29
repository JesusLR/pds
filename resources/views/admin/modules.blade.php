<x-app-layout>
    <x-admin-shell
        title="Módulos de prueba"
        subtitle="Organiza tus áreas de validación por objetivo, alcance y prioridad."
        badge="Base operativa"
    >
        <div class="grid gap-4 md:grid-cols-3">
            <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Módulos registrados</p>
                <p class="mt-3 text-3xl font-bold text-slate-900">{{ $totalModules }}</p>
                <p class="mt-2 text-sm text-slate-500">Tomado de la tabla de módulos de prueba.</p>
            </article>
            <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Prioridad alta</p>
                <p class="mt-3 text-3xl font-bold text-slate-900">{{ $highPriority }}</p>
                <p class="mt-2 text-sm text-amber-600">Módulos marcados como críticos para el sprint.</p>
            </article>
            <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Cobertura media</p>
                <p class="mt-3 text-3xl font-bold text-slate-900">{{ $coverage }}%</p>
                <p class="mt-2 text-sm text-emerald-600">Calculada con ejecuciones registradas en BD.</p>
            </article>
        </div>

        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.3em] text-slate-400">Listado base</p>
                    <h3 class="mt-2 text-xl font-bold text-slate-900">Estructura inicial de trabajo</h3>
                </div>
                <button class="rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800">
                    Nuevo módulo
                </button>
            </div>

            <div class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                @forelse ($modules as $module)
                    <article class="rounded-2xl bg-slate-50 p-5">
                        <div class="flex items-center justify-between gap-3">
                            <h4 class="text-lg font-semibold text-slate-900">{{ $module->name }}</h4>
                            <span class="rounded-full bg-white px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">{{ $module->status }}</span>
                        </div>
                        <p class="mt-3 text-sm text-slate-600">{{ $module->description ?? 'Sin descripción.' }}</p>
                    </article>
                @empty
                    <article class="rounded-2xl bg-slate-50 p-5 md:col-span-2 xl:col-span-3">
                        <p class="text-sm font-semibold text-slate-800">No hay módulos registrados todavía.</p>
                        <p class="mt-2 text-sm text-slate-600">Agrega módulos desde tu flujo de administración para empezar a poblar el panel.</p>
                    </article>
                @endforelse
            </div>
        </div>
    </x-admin-shell>
</x-app-layout>