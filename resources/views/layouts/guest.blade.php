<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'OT-AssetGuard') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-zinc-900 antialiased bg-zinc-50">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 px-4">
            <div class="flex flex-col items-center">
                <a href="/" class="flex items-center gap-2.5 text-zinc-900">
                    <x-application-logo class="w-9 h-9 text-zinc-900" />
                    <span class="font-semibold text-lg tracking-tight">OT-AssetGuard</span>
                </a>
                <p class="text-xs font-mono text-zinc-500 mt-1">{{ __('OT / Network Inventory & Audit') }}</p>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-5 bg-white border border-zinc-200 rounded">
                {{ $slot }}
            </div>

            <div class="w-full sm:max-w-md mt-4 flex items-center justify-between text-xs text-zinc-500">
                <span class="font-mono">OT-AssetGuard · Local</span>
                <div class="flex items-center border border-zinc-200 rounded overflow-hidden font-mono bg-white">
                    <a href="{{ route('locale.switch', 'es') }}"
                       class="px-2 py-1 {{ app()->getLocale() === 'es' ? 'bg-zinc-900 text-white' : 'text-zinc-600 hover:bg-zinc-100' }}">
                        ES
                    </a>
                    <a href="{{ route('locale.switch', 'en') }}"
                       class="px-2 py-1 {{ app()->getLocale() === 'en' ? 'bg-zinc-900 text-white' : 'text-zinc-600 hover:bg-zinc-100' }}">
                        EN
                    </a>
                </div>
            </div>
        </div>
    </body>
</html>