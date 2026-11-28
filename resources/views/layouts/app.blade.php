<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts: Poppins (corpo/display) + Instrument Serif (editorial) -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=poppins:400,500,600,700,800|instrument-serif:400&display=swap" rel="stylesheet" />

        @include('components.theme-init')

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-ink">
        <x-preloader />
        <x-theme-toggle />

        {{-- A navbar é fixed; o offset evita que o conteúdo fique sob o header. --}}
        <div class="min-h-screen bg-paper pt-[91px] lg:pt-[105px]">
            @include('layouts.navigation')

            @isset($header)
                <header class="relative overflow-hidden border-b border-line/10 bg-gradient-to-b from-paper to-surface">
                    <div class="pointer-events-none absolute inset-x-0 bottom-0 h-px bg-gradient-to-r from-transparent via-accent/40 to-transparent"></div>
                    <div class="cv-container py-10">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main class="pb-16">
                {{ $slot }}
            </main>

            <footer class="mt-auto border-t border-line/10 bg-surface/60">
                <div class="cv-container flex flex-col gap-5 py-8 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-3">
                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-md bg-accent-tint text-accent-strong">
                            <x-application-logo class="h-5 w-5" />
                        </span>
                        <div class="min-w-0">
                            <p class="font-display text-sm font-semibold text-ink">{{ config('app.name', 'CodeVagas') }}</p>
                            <p class="text-xs text-ink-muted">Talentos e empresas no mesmo lugar.</p>
                        </div>
                    </div>
                    <p class="text-xs text-ink-muted">&copy; {{ date('Y') }} — Conectando pessoas e oportunidades.</p>
                </div>
            </footer>
        </div>

        <x-incoming-call />
    </body>
</html>
