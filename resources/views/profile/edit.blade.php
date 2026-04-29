<x-app-layout>
    <x-admin-shell
        title="Perfil y acceso"
        subtitle="Gestiona tu información personal, seguridad de acceso y opciones de cuenta sin salir del panel."
        badge="Cuenta activa"
    >
        <div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_320px]">
            <div class="space-y-6">
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                    <div class="max-w-2xl">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>

                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                    <div class="max-w-2xl">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>

                <div class="rounded-3xl border border-rose-200 bg-white p-6 shadow-sm sm:p-8">
                    <div class="max-w-2xl">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>

            <aside class="space-y-6">
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <p class="text-sm font-semibold uppercase tracking-[0.3em] text-slate-400">Cuenta</p>
                    <div class="mt-4 rounded-2xl bg-slate-50 p-5">
                        <p class="text-lg font-semibold text-slate-900">{{ $user->name }}</p>
                        <p class="mt-1 text-sm text-slate-500">{{ $user->email }}</p>
                    </div>
                </div>

                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <p class="text-sm font-semibold uppercase tracking-[0.3em] text-slate-400">Recomendaciones</p>
                    <div class="mt-4 space-y-3 text-sm text-slate-600">
                        <div class="rounded-2xl bg-slate-50 p-4">Mantén un correo válido para recuperar acceso.</div>
                        <div class="rounded-2xl bg-slate-50 p-4">Usa una contraseña exclusiva para este entorno interno.</div>
                        <div class="rounded-2xl bg-slate-50 p-4">Elimina tu cuenta solo si ya no usarás el panel de pruebas.</div>
                    </div>
                </div>
            </aside>
        </div>
    </x-admin-shell>
</x-app-layout>
