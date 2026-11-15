<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="description" content="Encontre oportunidades alinhadas ao seu talento e conecte-se com empresas que valorizam o que você faz.">
        <title>{{ config('app.name', 'CodeVagas') }} — oportunidades para crescer</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700|fraunces:400,500,600,700&display=swap" rel="stylesheet" />
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="bg-paper font-sans text-ink antialiased">
        <x-preloader />

        <header class="sticky top-0 z-30 border-b border-line bg-paper/90 backdrop-blur">
            <div class="cv-container flex h-[76px] items-center justify-between">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-3" aria-label="{{ config('app.name', 'CodeVagas') }} - início">
                    <x-application-logo class="h-9 w-9 text-accent" />
                    <span class="font-display text-xl font-semibold tracking-tight">{{ config('app.name', 'CodeVagas') }}</span>
                </a>
                <nav aria-label="Navegação principal" class="hidden items-center gap-8 md:flex">
                    <a href="#como-funciona" class="text-[13px] font-semibold uppercase tracking-[0.12em] text-ink-muted transition hover:text-ink">Como funciona</a>
                </nav>
                <div class="flex items-center gap-2">
                    @auth
                        <a href="{{ route('dashboard') }}" class="cv-btn cv-btn-primary py-2.5 text-[13px]">Aceder à minha conta</a>
                    @else
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}" class="hidden px-3 py-2.5 text-[13px] font-semibold uppercase tracking-[0.12em] text-ink-muted transition hover:text-ink sm:inline-flex">Entrar</a>
                        @endif
                        @if (Route::has('register.company'))
                            <a href="{{ route('register.company') }}" class="hidden px-3 py-2.5 text-[13px] font-semibold uppercase tracking-[0.12em] text-ink-muted transition hover:text-ink md:inline-flex">Criar conta de empresa</a>
                        @endif
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="cv-btn cv-btn-primary py-2.5 text-[13px]">Criar conta</a>
                        @endif
                    @endauth
                </div>
            </div>
        </header>

        <main>
            {{-- HERO editorial, assimétrico --}}
            <section class="relative overflow-hidden">
                <div class="cv-container grid items-center gap-14 py-20 lg:grid-cols-[1.15fr_0.85fr] lg:gap-12 lg:py-28">
                    <div class="cv-rise max-w-2xl">
                        <p class="cv-eyebrow">
                            <span class="h-2 w-2 rounded-sm bg-accent" aria-hidden="true"></span>
                            O seu próximo passo profissional
                        </p>
                        <h1 class="mt-7 font-display text-5xl font-semibold leading-[1.02] tracking-tight text-ink sm:text-6xl lg:text-[4.5rem]">
                            Talento e oportunidade, <span class="italic text-accent">no mesmo lugar.</span>
                        </h1>
                        <p class="mt-7 max-w-xl text-lg leading-8 text-ink-muted">
                            Descubra vagas que combinam com as suas competências e encontre empresas prontas para reconhecer o seu potencial — com compatibilidade calculada a partir do seu currículo.
                        </p>
                        <div class="mt-9 flex flex-col gap-3 sm:flex-row">
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="cv-btn cv-btn-primary">
                                    Encontrar oportunidades
                                    <span aria-hidden="true">&rarr;</span>
                                </a>
                            @endif
                            @if (Route::has('register.company'))
                                <a href="{{ route('register.company') }}" class="cv-btn cv-btn-ghost">Publicar uma vaga</a>
                            @endif
                        </div>
                        <dl class="mt-12 grid grid-cols-3 gap-6 border-t border-line pt-7">
                            <div>
                                <dt class="text-[11px] font-semibold uppercase tracking-[0.18em] text-ink-muted">Compatibilidade</dt>
                                <dd class="mt-1 font-display text-2xl font-semibold text-ink">por CV</dd>
                            </div>
                            <div class="border-l border-line pl-6">
                                <dt class="text-[11px] font-semibold uppercase tracking-[0.18em] text-ink-muted">Processo</dt>
                                <dd class="mt-1 font-display text-2xl font-semibold text-ink">por etapas</dd>
                            </div>
                            <div class="border-l border-line pl-6">
                                <dt class="text-[11px] font-semibold uppercase tracking-[0.18em] text-ink-muted">Perfis</dt>
                                <dd class="mt-1 font-display text-2xl font-semibold text-ink">2 lados</dd>
                            </div>
                        </dl>
                    </div>

                    {{-- "Cartão índice" — prévia de vaga com compatibilidade --}}
                    <div class="cv-rise relative mx-auto w-full max-w-md lg:ml-auto" style="animation-delay: 120ms">
                        <div class="absolute -right-3 -top-3 h-full w-full rounded-lg border border-line" aria-hidden="true"></div>
                        <article class="cv-card relative p-6 shadow-lift">
                            <div class="flex items-center justify-between">
                                <span class="cv-badge cv-badge-neutral">Vaga aberta</span>
                                <span class="font-display text-sm font-semibold text-ink-muted">Nº 001</span>
                            </div>
                            <p class="mt-6 text-[11px] font-semibold uppercase tracking-[0.18em] text-accent">CodeVagas Parceiros</p>
                            <h2 class="mt-2 font-display text-2xl font-semibold leading-snug text-ink">Desenvolvedor(a) Laravel Sênior</h2>
                            <div class="mt-4 flex flex-wrap gap-2">
                                <span class="cv-badge cv-badge-neutral">PHP</span>
                                <span class="cv-badge cv-badge-neutral">Laravel</span>
                                <span class="cv-badge cv-badge-neutral">REST API</span>
                            </div>
                            <div class="mt-7 border-t border-line pt-5">
                                <div class="flex items-end justify-between">
                                    <span class="text-[11px] font-semibold uppercase tracking-[0.18em] text-ink-muted">Compatibilidade</span>
                                    <span class="font-display text-3xl font-semibold leading-none text-accent">86%</span>
                                </div>
                                <div class="mt-3 h-1.5 w-full overflow-hidden rounded-sm bg-ink/10">
                                    <div class="h-full w-[86%] rounded-sm bg-accent" aria-hidden="true"></div>
                                </div>
                            </div>
                        </article>
                    </div>
                </div>
            </section>

            {{-- COMO FUNCIONA — numerado, tipo índice --}}
            <section id="como-funciona" class="border-t border-line">
                <div class="cv-container py-20 sm:py-24">
                    <div class="max-w-2xl">
                        <p class="cv-eyebrow">Como funciona</p>
                        <h2 class="mt-5 font-display text-4xl font-semibold leading-tight tracking-tight text-ink sm:text-5xl">
                            Menos procura às cegas. Mais conexões certas.
                        </h2>
                    </div>
                    <div class="mt-14 grid gap-px overflow-hidden rounded-lg border border-line bg-line sm:grid-cols-3">
                        @php
                            $steps = [
                                ['01', 'Apresente o seu talento', 'Crie o seu perfil e envie o currículo em PDF ou DOCX.'],
                                ['02', 'Descubra o que combina', 'As palavras-chave da vaga são comparadas com o seu currículo.'],
                                ['03', 'Acompanhe cada etapa', 'Candidate-se e siga o processo seletivo com clareza.'],
                            ];
                        @endphp
                        @foreach ($steps as [$n, $title, $copy])
                            <article class="bg-surface p-8">
                                <span class="font-display text-3xl font-semibold text-accent">{{ $n }}</span>
                                <h3 class="mt-5 font-display text-xl font-semibold text-ink">{{ $title }}</h3>
                                <p class="mt-2 text-sm leading-6 text-ink-muted">{{ $copy }}</p>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- DOIS LADOS --}}
            <section class="border-t border-line">
                <div class="cv-container grid gap-6 py-20 sm:py-24 lg:grid-cols-2">
                    <div class="cv-card flex flex-col justify-between p-8 sm:p-10">
                        <div>
                            <p class="cv-eyebrow">Para profissionais</p>
                            <h2 class="mt-5 font-display text-3xl font-semibold text-ink">Mostre as suas competências</h2>
                            <p class="mt-3 max-w-md text-ink-muted">Candidate-se em segundos, veja a sua compatibilidade e acompanhe cada candidatura.</p>
                        </div>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="cv-link mt-8 inline-flex items-center gap-2">
                                Criar conta de candidato
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        @endif
                    </div>
                    <div class="relative flex flex-col justify-between overflow-hidden rounded-lg bg-ink p-8 text-paper sm:p-10">
                        <div class="cv-grain absolute inset-0" aria-hidden="true"></div>
                        <div class="relative">
                            <p class="cv-eyebrow text-paper/70">Para empresas</p>
                            <h2 class="mt-5 font-display text-3xl font-semibold text-paper">Encontre os talentos certos</h2>
                            <p class="mt-3 max-w-md text-paper/70">Publique vagas com palavras-chave e veja os candidatos ordenados pela compatibilidade com o currículo.</p>
                        </div>
                        @if (Route::has('register.company'))
                            <a href="{{ route('register.company') }}" class="relative mt-8 inline-flex items-center gap-2 font-semibold text-paper underline-offset-4 transition hover:underline">
                                Criar conta de empresa
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        @endif
                    </div>
                </div>
            </section>
        </main>

        <footer class="border-t border-line">
            <div class="cv-container flex flex-col items-start justify-between gap-3 py-8 text-sm text-ink-muted sm:flex-row sm:items-center">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-2 font-display text-base font-semibold text-ink">
                    <x-application-logo class="h-7 w-7 text-accent" />
                    {{ config('app.name', 'CodeVagas') }}
                </a>
                <p>&copy; {{ date('Y') }} {{ config('app.name', 'CodeVagas') }} — Conectando pessoas e oportunidades.</p>
            </div>
        </footer>
    </body>
</html>
