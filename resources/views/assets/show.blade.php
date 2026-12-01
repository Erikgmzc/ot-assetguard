<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <h2 class="font-semibold text-base text-zinc-900 tracking-tight">{{ $asset->name }}</h2>
                <span class="font-mono text-xs px-2 py-0.5 bg-zinc-100 border border-zinc-200 text-zinc-700 rounded-sm">
                    {{ $asset->ip_address }}
                </span>
            </div>
            <a href="{{ route('assets.index') }}" class="text-xs text-zinc-600 hover:text-zinc-900 underline">
                ← {{ __('Back to inventory') }}
            </a>
        </div>
    </x-slot>

    <div class="py-6 bg-zinc-50 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-5">
            @if (session('status'))
                <div class="p-3 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded text-xs font-medium">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white p-5 border border-zinc-200 rounded grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <div><span class="text-zinc-500">{{ __('Type') }}:</span> <span class="font-medium text-zinc-900">{{ $asset->type }}</span></div>
                <div><span class="text-zinc-500">IP:</span> <span class="font-mono text-zinc-900">{{ $asset->ip_address }}</span></div>
                <div><span class="text-zinc-500">{{ __('Location') }}:</span> <span class="font-medium text-zinc-900">{{ $asset->location }}</span></div>
                <div><span class="text-zinc-500">{{ __('Firmware') }}:</span> <span class="font-mono text-zinc-900">{{ $asset->firmware_version ?? '—' }}</span></div>
                <div><span class="text-zinc-500">{{ __('Status') }}:</span> <span class="font-mono uppercase text-zinc-900">{{ __('status.' . $asset->status) }}</span></div>
                <div><span class="text-zinc-500">{{ __('Last updated') }}:</span> <span class="font-mono text-zinc-700">{{ $asset->updated_at->format('d/m/Y H:i') }}</span></div>
            </div>

            <div class="bg-white p-5 border border-zinc-200 rounded">
                <h3 class="text-sm font-semibold text-zinc-800 mb-4">{{ __('Report new incident') }}</h3>
                <form method="POST" action="{{ route('assets.incidents.store', $asset) }}" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="sm:col-span-2">
                            <x-input-label for="title" :value="__('Title')" />
                            <x-text-input id="title" name="title" type="text" class="mt-1 block w-full border-zinc-300 focus:border-zinc-500 focus:ring-zinc-500 rounded text-sm" required :value="old('title')" />
                            <x-input-error :messages="$errors->get('title')" class="mt-1" />
                        </div>
                        <div>
                            <x-input-label for="severity" :value="__('Severity')" />
                            <select id="severity" name="severity" class="mt-1 block w-full border-zinc-300 focus:border-zinc-500 focus:ring-zinc-500 rounded text-sm">
                                @foreach (['baja', 'media', 'alta', 'critica'] as $sev)
                                    <option value="{{ $sev }}" @selected(old('severity', 'media') === $sev)>
                                        {{ __('severity.' . $sev) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div>
                        <x-input-label for="description" :value="__('Technical description')" />
                        <textarea id="description" name="description" rows="3" required
                                  class="mt-1 block w-full border-zinc-300 focus:border-zinc-500 focus:ring-zinc-500 rounded text-sm">{{ old('description') }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-1" />
                    </div>
                    <button type="submit" class="px-4 py-2 bg-zinc-900 text-white text-xs font-medium rounded hover:bg-zinc-800 transition">
                        {{ __('Register incident') }}
                    </button>
                </form>
            </div>

            <div class="bg-white border border-zinc-200 rounded">
                <div class="px-5 py-3 border-b border-zinc-200">
                    <h3 class="text-sm font-semibold text-zinc-800">{{ __('Associated incidents') }} ({{ $asset->incidents->count() }})</h3>
                </div>
                <div class="divide-y divide-zinc-100">
                    @forelse ($asset->incidents->sortByDesc('created_at') as $incident)
                        <div class="p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="text-sm font-semibold text-zinc-900">{{ $incident->title }}</span>
                                    <span class="font-mono uppercase px-1.5 py-0.5 text-[11px] rounded-sm bg-zinc-100 border border-zinc-200 text-zinc-700">
                                        {{ __('severity.' . $incident->severity) }}
                                    </span>
                                </div>
                                <p class="text-xs text-zinc-600 mt-1">{{ $incident->description }}</p>
                                <p class="text-[11px] font-mono text-zinc-400 mt-1">
                                    {{ $incident->user->name }} · {{ $incident->created_at->format('d/m/Y H:i') }}
                                </p>
                            </div>

                            <form method="POST" action="{{ route('incidents.updateStatus', $incident) }}" class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="border-zinc-300 rounded text-xs">
                                    @foreach (['abierta', 'en_proceso', 'resuelta'] as $val)
                                        <option value="{{ $val }}" @selected($incident->status === $val)>{{ __('incident_status.' . $val) }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="px-2.5 py-1.5 bg-zinc-900 text-white text-xs rounded hover:bg-zinc-800">
                                    OK
                                </button>
                            </form>
                        </div>
                    @empty
                        <p class="p-5 text-xs text-zinc-500">{{ __('No incidents registered for this asset.') }}</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>