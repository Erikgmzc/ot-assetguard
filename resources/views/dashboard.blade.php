<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <h2 class="font-semibold text-base text-zinc-900 tracking-tight">
                    OT-AssetGuard
                </h2>
                <span class="text-zinc-300">/</span>
                <span class="text-sm text-zinc-500">{{ __('Network & plant status') }}</span>
            </div>

            <div class="flex items-center gap-2 text-xs">
                <span class="font-mono px-2 py-1 bg-zinc-100 border border-zinc-200 text-zinc-700 rounded">
                    {{ auth()->user()->role }}
                </span>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('assets.create') }}"
                       class="px-3 py-1.5 bg-zinc-900 hover:bg-zinc-800 text-white font-medium rounded transition">
                        {{ __('+ Register asset') }}
                    </a>
                @endif
            </div>
        </div>
    </x-slot>

    @php
        $safeTotal = max($totalAssets, 1);
        $pctOperativo = round(($statusCounts['operativo'] / $safeTotal) * 100);
        $pctMantenimiento = round(($statusCounts['mantenimiento'] / $safeTotal) * 100);
        $pctCritico = round(($statusCounts['critico'] / $safeTotal) * 100);
        $pctBaja = round(($statusCounts['baja'] / $safeTotal) * 100);
    @endphp

    <div class="py-6 bg-zinc-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-5">

            {{-- Franja única de métricas (estilo panel técnico, sin tarjetas flotantes) --}}
            <div class="bg-white border border-zinc-200 rounded grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 divide-x divide-zinc-200">
                <a href="{{ route('assets.index') }}" class="p-4 hover:bg-zinc-50 transition block">
                    <div class="text-xs text-zinc-500 font-medium">{{ __('Inventoried assets') }}</div>
                    <div class="mt-1 flex items-baseline justify-between">
                        <span class="text-2xl font-mono font-semibold text-zinc-900">{{ $totalAssets }}</span>
                        <span class="text-xs font-mono text-emerald-700">{{ $pctOperativo }}% OK</span>
                    </div>
                </a>

                <a href="{{ route('assets.index') }}" class="p-4 hover:bg-zinc-50 transition block">
                    <div class="text-xs text-zinc-500 font-medium">{{ __('In critical state') }}</div>
                    <div class="mt-1 flex items-baseline justify-between">
                        <span class="text-2xl font-mono font-semibold {{ $statusCounts['critico'] > 0 ? 'text-red-600' : 'text-zinc-900' }}">
                            {{ $statusCounts['critico'] }}
                        </span>
                        <span class="text-xs font-mono text-zinc-500">{{ $statusCounts['mantenimiento'] }} {{ __('maint.') }}</span>
                    </div>
                </a>

                <a href="{{ route('incidents.index') }}" class="p-4 hover:bg-zinc-50 transition block">
                    <div class="text-xs text-zinc-500 font-medium">{{ __('Open incidents') }}</div>
                    <div class="mt-1 flex items-baseline justify-between">
                        <span class="text-2xl font-mono font-semibold text-zinc-900">{{ $openIncidentsCount }}</span>
                        @if($criticalIncidentsCount > 0)
                            <span class="text-xs font-mono text-red-600 font-medium">{{ $criticalIncidentsCount }} {{ __('critical') }}</span>
                        @else
                            <span class="text-xs font-mono text-zinc-400">0 {{ __('critical') }}</span>
                        @endif
                    </div>
                </a>

                <a href="{{ auth()->user()->isAdmin() ? route('audit-logs.index') : route('incidents.index') }}"
                   class="p-4 hover:bg-zinc-50 transition block">
                    <div class="text-xs text-zinc-500 font-medium">{{ __('Recorded events') }}</div>
                    <div class="mt-1 flex items-baseline justify-between">
                        <span class="text-2xl font-mono font-semibold text-zinc-900">{{ $totalLogs }}</span>
                        <span class="text-xs font-mono text-zinc-400">audit_logs</span>
                    </div>
                </a>
            </div>

            {{-- Distribución de estado (barra fina y directa) --}}
            <div class="bg-white border border-zinc-200 rounded p-4">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-2.5 text-xs">
                    <span class="font-medium text-zinc-700">{{ __('Inventory availability') }}</span>
                    <div class="flex flex-wrap items-center gap-4 font-mono text-zinc-600">
                        <span><span class="inline-block w-2 h-2 bg-emerald-600 mr-1"></span>OK: {{ $statusCounts['operativo'] }}</span>
                        <span><span class="inline-block w-2 h-2 bg-amber-500 mr-1"></span>MANT: {{ $statusCounts['mantenimiento'] }}</span>
                        <span><span class="inline-block w-2 h-2 bg-red-600 mr-1"></span>CRIT: {{ $statusCounts['critico'] }}</span>
                        <span><span class="inline-block w-2 h-2 bg-zinc-400 mr-1"></span>BAJA: {{ $statusCounts['baja'] }}</span>
                    </div>
                </div>
                <div class="w-full h-2 bg-zinc-100 rounded-sm overflow-hidden flex">
                    <div style="width: {{ $pctOperativo }}%" class="bg-emerald-600"></div>
                    <div style="width: {{ $pctMantenimiento }}%" class="bg-amber-500"></div>
                    <div style="width: {{ $pctCritico }}%" class="bg-red-600"></div>
                    <div style="width: {{ $pctBaja }}%" class="bg-zinc-400"></div>
                </div>
            </div>

            {{-- Bloque principal asimétrico (2/3 cola de incidencias, 1/3 inventario por tipo) --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

                {{-- Cola de incidencias activas --}}
                <div class="lg:col-span-2 bg-white border border-zinc-200 rounded">
                    <div class="px-4 py-3 border-b border-zinc-200 flex items-center justify-between">
                        <h3 class="text-sm font-semibold text-zinc-800">{{ __('Active incidents queue') }}</h3>
                        <a href="{{ route('incidents.index') }}" class="text-xs text-zinc-600 hover:text-zinc-900 underline">
                            {{ __('Open full panel') }}
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-zinc-200 text-xs">
                            <thead class="bg-zinc-50 text-left text-zinc-500 uppercase tracking-wider">
                                <tr>
                                    <th class="px-4 py-2.5 font-medium">{{ __('Sev.') }}</th>
                                    <th class="px-4 py-2.5 font-medium">{{ __('Incident / Asset') }}</th>
                                    <th class="px-4 py-2.5 font-medium">{{ __('IP') }}</th>
                                    <th class="px-4 py-2.5 font-medium text-right">{{ __('Age') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-100">
                                @forelse($recentIncidents as $incident)
                                    @php
                                        $sevStyle = match($incident->severity) {
                                            'critica' => 'text-red-700 bg-red-50 border-red-200',
                                            'alta' => 'text-orange-700 bg-orange-50 border-orange-200',
                                            'media' => 'text-amber-700 bg-amber-50 border-amber-200',
                                            'baja' => 'text-zinc-700 bg-zinc-100 border-zinc-200',
                                        };
                                    @endphp
                                    <tr class="hover:bg-zinc-50">
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <span class="font-mono uppercase px-1.5 py-0.5 border rounded-sm text-[11px] {{ $sevStyle }}">
                                               {{ __('severity.' . $incident->severity) }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3">
                                            <a href="{{ route('assets.show', $incident->asset) }}" class="font-medium text-zinc-900 hover:underline block">
                                                {{ $incident->title }}
                                            </a>
                                            <span class="text-zinc-500">{{ $incident->asset->name }} · {{ $incident->asset->location }}</span>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <button type="button"
                                                    onclick="copyIp('{{ $incident->asset->ip_address }}', this)"
                                                    title="{{ __('Copy IP') }}"
                                                    class="font-mono text-zinc-700 hover:text-zinc-950 bg-zinc-100 hover:bg-zinc-200 px-1.5 py-0.5 rounded-sm transition">
                                                {{ $incident->asset->ip_address }}
                                            </button>
                                        </td>
                                        <td class="px-4 py-3 text-right font-mono text-zinc-400 whitespace-nowrap">
                                            {{ $incident->created_at->diffForHumans(short: true) }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-4 py-6 text-center text-zinc-500">
                                            {{ __('No pending incidents at the moment.') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Resumen lateral por tipo de hardware --}}
                <div class="bg-white border border-zinc-200 rounded flex flex-col justify-between">
                    <div>
                        <div class="px-4 py-3 border-b border-zinc-200 flex items-center justify-between">
                            <h3 class="text-sm font-semibold text-zinc-800">{{ __('Breakdown by type') }}</h3>
                            <a href="{{ route('assets.index') }}" class="text-xs text-zinc-600 hover:text-zinc-900 underline">
                                {{ __('View table') }}
                            </a>
                        </div>
                        <div class="divide-y divide-zinc-100 text-xs">
                            @forelse($assetsByType as $row)
                                <div class="px-4 py-2.5 flex items-center justify-between">
                                    <span class="text-zinc-700 font-medium">{{ $row->type }}</span>
                                    <span class="font-mono text-zinc-900 bg-zinc-100 px-2 py-0.5 rounded-sm">
                                        {{ $row->total }}
                                    </span>
                                </div>
                            @empty
                                <p class="px-4 py-6 text-zinc-500 text-center">{{ __('No data.') }}</p>
                            @endforelse
                        </div>
                    </div>

                    <div class="px-4 py-3 border-t border-zinc-200 bg-zinc-50 text-[11px] font-mono text-zinc-500 flex justify-between">
                        <span>{{ __('Local SQLite') }}</span>
                        <span>{{ __('RBAC active') }}</span>
                    </div>
                </div>
            </div>

            {{-- Registro de auditoría estilo terminal/log (solo admin) --}}
            @if(auth()->user()->isAdmin())
                <div class="bg-white border border-zinc-200 rounded">
                    <div class="px-4 py-3 border-b border-zinc-200 flex items-center justify-between">
                        <h3 class="text-sm font-semibold text-zinc-800">{{ __('Latest audit events') }}</h3>
                        <a href="{{ route('audit-logs.index') }}" class="text-xs text-zinc-600 hover:text-zinc-900 underline">
                            {{ __('Full history') }}
                        </a>
                    </div>
                    <div class="divide-y divide-zinc-100 font-mono text-xs">
                        @forelse($recentLogs as $log)
                            <div class="px-4 py-2.5 flex flex-wrap items-center justify-between gap-2 hover:bg-zinc-50">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-zinc-400">{{ $log->created_at->format('d/m H:i:s') }}</span>
                                    <span class="px-1.5 py-0.5 bg-zinc-900 text-zinc-100 rounded-sm">{{ $log->action }}</span>
                                    <span class="text-zinc-700">{{ $log->target_type }}#{{ $log->target_id }}</span>
                                    <span class="text-zinc-400">{{ __('by') }} {{ $log->user?->name ?? __('system') }}</span>
                                </div>
                                <span class="text-zinc-500">{{ $log->ip_origin }}</span>
                            </div>
                        @empty
                            <div class="px-4 py-5 text-center text-zinc-500">{{ __('No recorded events.') }}</div>
                        @endforelse
                    </div>
                </div>
            @endif

        </div>
    </div>

    <script>
        function copyIp(ip, btn) {
            navigator.clipboard.writeText(ip).then(() => {
                const original = btn.textContent;
                btn.textContent = '{{ __('Copied') }}';
                setTimeout(() => { btn.textContent = original; }, 1000);
            });
        }
    </script>
</x-app-layout>