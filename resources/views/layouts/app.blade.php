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

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-ink">
        <x-preloader />

        {{-- A navbar é fixed; o offset evita que o conteúdo fique sob o header. --}}
        <div class="min-h-screen bg-paper pt-[91px] lg:pt-[105px]">
            @include('layouts.navigation')

            @isset($header)
                <header class="border-b border-line bg-paper">
                    <div class="cv-container py-9">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main class="pb-16">
                {{ $slot }}
            </main>

            <footer class="border-t border-line">
                <div class="cv-container flex flex-col items-start justify-between gap-3 py-7 text-sm text-ink-muted sm:flex-row sm:items-center">
                    <p class="font-display text-base font-semibold text-ink">{{ config('app.name', 'CodeVagas') }}</p>
                    <p>&copy; {{ date('Y') }} — Conectando pessoas e oportunidades.</p>
                </div>
            </footer>
        </div>

        <x-incoming-call />
    </body>
</html>
