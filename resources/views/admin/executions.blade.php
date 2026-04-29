<x-app-layout>
    <x-admin-shell
        title="Ejecuciones"
        subtitle="Consulta corridas recientes, resultados y observaciones capturadas durante las pruebas."
        badge="Seguimiento"
    >
        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.3em] text-slate-400">Últimos lotes</p>
                    <h3 class="mt-2 text-xl font-bold text-slate-900">Historial resumido</h3>
                </div>
                <button class="rounded-full bg-cyan-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-cyan-500">
                    Registrar ejecución
                </button>
            </div>

            <div class="mt-6 overflow-hidden rounded-2xl border border-slate-200">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50 text-slate-500">
                        <tr>
                            <th class="px-4 py-3 font-semibold">Lote</th>
                            <th class="px-4 py-3 font-semibold">Módulo</th>
                            <th class="px-4 py-3 font-semibold">Resultado</th>
                            <th class="px-4 py-3 font-semibold">Fecha</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white text-slate-700">
                        @forelse ($executions as $execution)
                            <tr>
                                <td class="px-4 py-3 font-semibold">#{{ $execution->batch_code }}</td>
                                <td class="px-4 py-3">{{ $execution->module?->name ?? 'Sin módulo' }}</td>
                                <td class="px-4 py-3">{{ ucfirst($execution->result) }}</td>
                                <td class="px-4 py-3">{{ optional($execution->executed_at)->format('d/m/Y H:i') ?? 'Sin fecha' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td class="px-4 py-4" colspan="4">
                                    <p class="text-sm font-semibold text-slate-800">No hay ejecuciones registradas.</p>
                                    <p class="mt-1 text-sm text-slate-500">Cuando existan corridas en base de datos aparecerán aquí.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </x-admin-shell>
</x-app-layout>