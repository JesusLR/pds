<x-app-layout>
    <x-admin-shell
        title="Casos y escenarios"
        subtitle="Documenta validaciones manuales, checklists y criterios de aceptación."
        badge="Biblioteca interna"
    >
        <div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_320px]">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-slate-400">Backlog</p>
                <div class="mt-5 space-y-4">
                    @forelse ($cases as $item)
                        <article class="rounded-2xl bg-slate-50 p-5">
                            <h3 class="text-base font-semibold text-slate-900">{{ $item->title }}</h3>
                            <p class="mt-2 text-sm text-slate-500">{{ $item->module?->name ?? 'Sin módulo' }} · Prioridad {{ $item->priority }}</p>
                            @if ($item->objective)
                                <p class="mt-2 text-sm text-slate-600">{{ $item->objective }}</p>
                            @endif
                        </article>
                    @empty
                        <article class="rounded-2xl bg-slate-50 p-5">
                            <h3 class="text-base font-semibold text-slate-900">No hay casos todavía</h3>
                            <p class="mt-2 text-sm text-slate-500">Registra casos en base de datos para alimentar este backlog.</p>
                        </article>
                    @endforelse
                </div>
            </div>

            <aside class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-slate-400">Plantilla recomendada</p>
                <div class="mt-5 rounded-2xl bg-slate-50 p-5 text-sm text-slate-600">
                    <p><span class="font-semibold text-slate-900">Objetivo:</span> Qué validas.</p>
                    <p class="mt-3"><span class="font-semibold text-slate-900">Precondiciones:</span> Estado inicial del sistema.</p>
                    <p class="mt-3"><span class="font-semibold text-slate-900">Pasos:</span> Secuencia concreta y medible.</p>
                    <p class="mt-3"><span class="font-semibold text-slate-900">Resultado esperado:</span> Comportamiento correcto.</p>
                </div>
            </aside>
        </div>
    </x-admin-shell>
</x-app-layout>