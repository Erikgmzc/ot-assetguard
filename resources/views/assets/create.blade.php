<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <h2 class="font-semibold text-base text-zinc-900 tracking-tight">OT-AssetGuard</h2>
            <span class="text-zinc-300">/</span>
            <span class="text-sm text-zinc-500">{{ __('Register new asset') }}</span>
        </div>
    </x-slot>

    <div class="py-6 bg-zinc-50 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 border border-zinc-200 rounded">
                <form method="POST" action="{{ route('assets.store') }}">
                    @csrf
                    @include('assets._form', ['submitLabel' => __('Save asset')])
                </form>
            </div>
        </div>
    </div>
</x-app-layout>