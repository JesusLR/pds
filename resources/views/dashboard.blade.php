<x-app-layout>
    <x-admin-shell
        title="Centro de control de pruebas"
        subtitle="Administra módulos, escenarios y ejecuciones desde un panel unificado para uso interno."
        badge="Entorno privado de trabajo"
    >
        <div class="grid gap-4 md:grid-cols-3">
            <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Módulos activos</p>
                <p class="mt-3 text-3xl font-bold text-slate-900">12</p>
                <p class="mt-2 text-sm text-emerald-600">+3 este mes</p>
            </article>
            <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Pruebas pendientes</p>
                <p class="mt-3 text-3xl font-bold text-slate-900">28</p>
                <p class="mt-2 text-sm text-amber-600">6 requieren revisión</p>
            </article>
            <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Última ejecución</p>
                <p class="mt-3 text-3xl font-bold text-slate-900">94%</p>
                <p class="mt-2 text-sm text-cyan-600">cobertura del lote actual</p>
            </article>
        </div>

        <div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_320px]">
            <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-slate-400">Workspace</p>
                        <h3 class="mt-2 text-2xl font-bold text-slate-900">Constructor de módulos de prueba</h3>
                    </div>
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-slate-600">Laravel + Tailwind</span>
                </div>

                <div class="mt-6 grid gap-4 md:grid-cols-2">
                    <div class="rounded-2xl bg-slate-50 p-5">
                        <p class="text-sm font-semibold text-slate-900">Flujo sugerido</p>
                        <ul class="mt-4 space-y-3 text-sm text-slate-600">
                            <li>1. Crear módulo y definir objetivo</li>
                            <li>2. Registrar casos y criterios</li>
                            <li>3. Ejecutar lote y revisar resultados</li>
                        </ul>
                    </div>
                    <div class="rounded-2xl bg-gradient-to-br from-cyan-500 to-sky-600 p-5 text-white">
                        <p class="text-sm font-semibold uppercase tracking-[0.25em] text-cyan-100">Acción rápida</p>
                        <h4 class="mt-3 text-xl font-bold">Nuevo módulo de pruebas</h4>
                        <p class="mt-2 text-sm text-cyan-50/90">Deja listo el esqueleto para pruebas manuales, checklist y evidencia.</p>
                        <a href="{{ route('admin.modules') }}" class="mt-5 inline-flex items-center rounded-full bg-white px-4 py-2 text-sm font-semibold text-sky-700 transition hover:bg-sky-50">
                            Ir a módulos
                        </a>
                    </div>
                </div>
            </article>

            <aside class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-slate-400">Actividad</p>
                <div class="mt-5 space-y-4">
                    <div class="rounded-2xl bg-slate-50 p-4">
                        <p class="text-sm font-semibold text-slate-900">Módulo API interna</p>
                        <p class="mt-1 text-sm text-slate-500">Última actualización hace 2 horas</p>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-4">
                        <p class="text-sm font-semibold text-slate-900">Checklist login</p>
                        <p class="mt-1 text-sm text-slate-500">Pendiente de validación cruzada</p>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-4">
                        <p class="text-sm font-semibold text-slate-900">Ejecución nocturna</p>
                        <p class="mt-1 text-sm text-slate-500">Programada para las 23:00</p>
                    </div>
                </div>
            </aside>
        </div>
    </x-admin-shell>
</x-app-layout>
