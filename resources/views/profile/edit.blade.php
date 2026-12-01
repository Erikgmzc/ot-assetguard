<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <h2 class="font-semibold text-base text-zinc-900 tracking-tight">
                    OT-AssetGuard
                </h2>
                <span class="text-zinc-300">/</span>
                <span class="text-sm text-zinc-500">{{ __('Profile') }}</span>
            </div>
            <span class="font-mono text-xs px-2 py-1 bg-zinc-100 border border-zinc-200 text-zinc-700 rounded">
                {{ auth()->user()->role }}
            </span>
        </div>
    </x-slot>

    @php
        $user = auth()->user();
        $initials = collect(explode(' ', $user->name))
            ->filter()
            ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
            ->take(2)
            ->implode('');
        $incidentsCount = $user->incidents()->count();
        $logsCount = $user->auditLogs()->count();
    @endphp

    <div class="py-6 bg-zinc-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

                {{-- Columna izquierda: ficha técnica de la cuenta --}}
                <div class="bg-white border border-zinc-200 rounded divide-y divide-zinc-200">
                    <div class="p-5 flex items-center gap-4">
                        <div class="w-12 h-12 rounded bg-zinc-900 text-white font-mono font-semibold text-base flex items-center justify-center shrink-0">
                            {{ $initials }}
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-sm font-semibold text-zinc-900 truncate">{{ $user->name }}</h3>
                            <p class="text-xs font-mono text-zinc-500 truncate">{{ $user->email }}</p>
                        </div>
                    </div>

                    <div class="p-5 space-y-3 text-xs">
                        <div class="flex items-center justify-between">
                            <span class="text-zinc-500">{{ __('Assigned role') }}</span>
                            <span class="font-mono uppercase px-2 py-0.5 rounded-sm border {{ $user->isAdmin() ? 'bg-zinc-900 text-white border-zinc-900' : 'bg-zinc-100 text-zinc-800 border-zinc-200' }}">
                                {{ $user->role }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-zinc-500">{{ __('Security status') }}</span>
                            <span class="font-mono text-emerald-700 flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                {{ __('Active session') }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-zinc-500">{{ __('Member since') }}</span>
                            <span class="font-mono text-zinc-800">{{ $user->created_at->format('d/m/Y') }}</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 divide-x divide-zinc-200 bg-zinc-50 text-center">
                        <div class="p-3.5">
                            <div class="text-lg font-mono font-semibold text-zinc-900">{{ $incidentsCount }}</div>
                            <div class="text-[11px] text-zinc-500">{{ __('Incidents reported') }}</div>
                        </div>
                        <div class="p-3.5">
                            <div class="text-lg font-mono font-semibold text-zinc-900">{{ $logsCount }}</div>
                            <div class="text-[11px] text-zinc-500">{{ __('Audit events') }}</div>
                        </div>
                    </div>
                </div>

                {{-- Columna derecha: formularios de configuración --}}
                <div class="lg:col-span-2 space-y-5">
                    <div class="p-6 bg-white border border-zinc-200 rounded">
                        <div class="max-w-xl">
                            @include('profile.partials.update-profile-information-form')
                        </div>
                    </div>

                    <div class="p-6 bg-white border border-zinc-200 rounded">
                        <div class="max-w-xl">
                            @include('profile.partials.update-password-form')
                        </div>
                    </div>

                    <div class="p-6 bg-white border border-red-200 rounded">
                        <div class="max-w-xl">
                            @include('profile.partials.delete-user-form')
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>