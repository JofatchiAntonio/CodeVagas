<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=poppins:400,500,600,700,800|instrument-serif:400&display=swap" rel="stylesheet" />

        @include('components.theme-init')

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-ink antialiased">
        <x-preloader />
        <x-theme-toggle />

        <div class="min-h-screen bg-paper lg:grid lg:grid-cols-[1.05fr_1fr]">
            {{-- Painel editorial (tinta) --}}
            <aside class="cv-grain relative hidden overflow-hidden bg-ink px-12 py-12 text-paper lg:flex lg:flex-col lg:justify-between xl:px-16">
                <div class="flex items-center justify-between">
                    <a href="{{ url('/') }}" class="inline-flex items-center gap-3">
                        <x-application-logo class="h-10 w-10 text-paper" />
                        <span class="font-display text-xl font-semibold tracking-tight">{{ config('app.name', 'CodeVagas') }}</span>
                    </a>
                    <span class="text-[11px] font-semibold uppercase tracking-[0.22em] text-paper/50">Jornal de carreiras</span>
                </div>

                <div class="max-w-lg">
                    <p class="cv-eyebrow text-paper/70">Edição de {{ date('Y') }}</p>
                    <h1 class="mt-6 font-display text-5xl font-semibold leading-[1.05] tracking-tight text-paper xl:text-6xl">
                        Boas conexões mudam <span class="italic text-accent-tint">tudo.</span>
                    </h1>
                    <p class="mt-6 max-w-md text-lg leading-8 text-paper/70">
                        Encontre oportunidades alinhadas ao seu talento ou as pessoas certas para fazer a sua empresa crescer.
                    </p>
                </div>

                <div class="flex items-center justify-between border-t border-paper/15 pt-6 text-sm text-paper/50">
                    <span>&copy; {{ date('Y') }} {{ config('app.name', 'CodeVagas') }}</span>
                    <span>Talentos &amp; empresas</span>
                </div>
            </aside>

            <main class="flex min-h-screen flex-col items-center justify-center px-5 py-12 sm:px-8">
                <a href="{{ url('/') }}" class="mb-8 inline-flex items-center gap-3 lg:hidden">
                    <x-application-logo class="h-9 w-9 text-accent" />
                    <span class="font-display text-lg font-semibold tracking-tight text-ink">{{ config('app.name', 'CodeVagas') }}</span>
                </a>
                <a href="{{ url('/') }}" class="mb-8 hidden items-center gap-2 text-sm font-semibold text-ink-muted transition hover:text-accent sm:inline-flex">
                    <span aria-hidden="true">&larr;</span> Voltar ao início
                </a>
                <section class="cv-card cv-rise w-full max-w-md p-6 sm:p-9">
                    {{ $slot }}
                </section>
            </main>
        </div>
    </body>
</html>
