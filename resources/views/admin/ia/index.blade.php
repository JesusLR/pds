<x-app-layout>
    <x-admin-shell
        title="Módulo IA"
        subtitle="Espacio para herramientas inteligentes y automatizaciones internas del equipo de pruebas."
        badge="IA"
    >
        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-slate-400">Resumen</p>
                <h3 class="mt-3 text-xl font-bold text-slate-900">Centro IA</h3>
                <p class="mt-2 text-sm text-slate-600">Desde aquí puedes centralizar asistentes, prompts y flujos automáticos para QA interno.</p>
            </article>

            <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-slate-400">Submódulo</p>
                <h3 class="mt-3 text-lg font-bold text-slate-900">Chat bot</h3>
                <a href="{{ route('admin.ia.chatbot') }}" class="mt-4 inline-flex items-center rounded-full bg-cyan-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-cyan-500">
                    Abrir
                </a>
            </article>

            <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-slate-400">Submódulo</p>
                <h3 class="mt-3 text-lg font-bold text-slate-900">Prompt Library</h3>
                <a href="{{ route('admin.ia.prompts') }}" class="mt-4 inline-flex items-center rounded-full bg-cyan-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-cyan-500">
                    Abrir
                </a>
            </article>

            <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-slate-400">Submódulos</p>
                <h3 class="mt-3 text-lg font-bold text-slate-900">Evaluaciones e Historial</h3>
                <div class="mt-4 flex gap-2">
                    <a href="{{ route('admin.ia.evaluaciones') }}" class="inline-flex items-center rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800">
                        Evaluaciones
                    </a>
                    <a href="{{ route('admin.ia.historial') }}" class="inline-flex items-center rounded-full bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-200">
                        Historial
                    </a>
                </div>
            </article>
        </div>
    </x-admin-shell>
</x-app-layout>