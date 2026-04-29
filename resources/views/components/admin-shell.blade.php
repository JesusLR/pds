@props([
    'title',
    'subtitle' => null,
    'eyebrow' => 'Panel administrativo',
    'badge' => null,
])

<div class="py-8">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mb-6 flex items-center justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-500">{{ $eyebrow }}</p>
                <h2 class="mt-1 text-2xl font-bold text-slate-900 sm:text-3xl">{{ $title }}</h2>
                @if ($subtitle)
                    <p class="mt-2 text-sm text-slate-600 sm:text-base">{{ $subtitle }}</p>
                @endif
            </div>

            @if ($badge)
                <div class="hidden rounded-full border border-emerald-200 bg-emerald-50 px-4 py-2 text-sm font-medium text-emerald-700 sm:block">
                    {{ $badge }}
                </div>
            @endif
        </div>

        <div class="grid gap-6 lg:grid-cols-[280px_minmax(0,1fr)]">
            <x-admin-sidebar />

            <section {{ $attributes->class('space-y-6') }}>
                {{ $slot }}
            </section>
        </div>
    </div>
</div>