<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="theme-color" content="#102340">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="description" content="CodeVagas — Plataforma angolana de oportunidades tecnológicas, recrutamento transparente e crescimento profissional.">
        <title>{{ config('app.name', 'CodeVagas') }} — Onde talento e oportunidade se encontram</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=poppins:400,500,600,700,800|instrument-serif:400,400italic&display=swap" rel="stylesheet" />
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="bg-paper font-sans text-ink antialiased" data-cv-landing>
        @php
            $cvAccountHref = auth()->check()
                ? route('dashboard')
                : (Route::has('login') ? route('login') : '#entrar');
            $cvAccountLabel = auth()->check() ? 'Minha conta' : 'Entrar';

            $cvPrimaryHref = auth()->check()
                ? route('dashboard')
                : (Route::has('register') ? route('register') : '#oportunidades');
            $cvPrimaryLabel = auth()->check() ? 'Minha conta' : 'Criar conta';

            $cvCompanyHref = auth()->check() && auth()->user()->role === 'company'
                ? route('company.jobs.create')
                : (Route::has('register.company') ? route('register.company') : '#empresas');

            $cvLearningHref = auth()->check()
                ? route('learning.index')
                : (Route::has('register') ? route('register') : '#aprendizagem');

            $cvNavLinks = [
                ['label' => 'Oportunidades', 'href' => '#oportunidades', 'active' => false],
                ['label' => 'Como funciona', 'href' => '#como-funciona', 'active' => false],
                ['label' => 'Empresas', 'href' => '#empresas', 'active' => false],
                ['label' => 'Aprendizagem', 'href' => '#aprendizagem', 'active' => false],
            ];

            if (auth()->check()) {
                $cvNavLinks[] = ['label' => 'Ir para o painel', 'href' => route('dashboard'), 'active' => false];
            } else {
                $cvNavLinks[] = ['label' => 'Criar conta', 'href' => $cvPrimaryHref, 'active' => false];
                $cvNavLinks[] = ['label' => 'Criar conta empresarial', 'href' => $cvCompanyHref, 'active' => false];
                $cvNavLinks[] = ['label' => 'Entrar na conta', 'href' => $cvAccountHref, 'active' => false];
            }

            $cvHeroRoles = [
                [
                    'id' => 'laravel',
                    'tab' => 'Backend',
                    'role' => 'Engenheiro(a) Backend Laravel',
                    'company' => 'KwanzaPay Labs',
                    'location' => 'Luanda · Híbrido',
                    'salary' => '650.000 – 950.000 Kz',
                    'score' => 94,
                    'snippet' => 'match(perfil, vaga) // 5/5 critérios',
                    'criteria' => [
                        ['name' => 'PHP 8.4 / Laravel', 'level' => 'Verificado no CV', 'pct' => 96],
                        ['name' => 'PostgreSQL & Filas', 'level' => 'Verificado no CV', 'pct' => 92],
                        ['name' => 'APIs REST & Testes', 'level' => 'Verificado no CV', 'pct' => 89],
                    ],
                ],
                [
                    'id' => 'react',
                    'tab' => 'Frontend',
                    'role' => 'Desenvolvedor(a) Frontend React',
                    'company' => 'Atlântico Digital',
                    'location' => 'Remoto · Angola',
                    'salary' => '520.000 – 780.000 Kz',
                    'score' => 89,
                    'snippet' => 'match(perfil, vaga) // 4/5 + portfólio',
                    'criteria' => [
                        ['name' => 'TypeScript & React', 'level' => 'Verificado no CV', 'pct' => 94],
                        ['name' => 'Design Systems / CSS', 'level' => 'Portfólio ativo', 'pct' => 88],
                        ['name' => 'Acessibilidade Web', 'level' => 'Em evolução', 'pct' => 76],
                    ],
                ],
                [
                    'id' => 'dados',
                    'tab' => 'Dados',
                    'role' => 'Analista de Dados & SQL',
                    'company' => 'Soyo Energy Tech',
                    'location' => 'Talatona · Presencial',
                    'salary' => '600.000 – 880.000 Kz',
                    'score' => 91,
                    'snippet' => 'match(perfil, vaga) // critérios auditáveis',
                    'criteria' => [
                        ['name' => 'SQL Analítico & ETL', 'level' => 'Verificado no CV', 'pct' => 95],
                        ['name' => 'Python & Pandas', 'level' => 'Verificado no CV', 'pct' => 90],
                        ['name' => 'Modelação BI', 'level' => 'Em evolução', 'pct' => 82],
                    ],
                ],
            ];

            $cvJobs = [
                [
                    'code' => 'CV-014',
                    'category' => 'engenharia',
                    'categoryLabel' => 'Engenharia',
                    'title' => 'Engenheiro(a) Backend Laravel Sénior',
                    'company' => 'KwanzaPay Labs',
                    'verified' => true,
                    'location' => 'Luanda · Híbrido',
                    'level' => 'Sénior',
                    'salary' => '750.000 – 1.100.000 Kz',
                    'match' => '94%',
                    'skills' => ['Laravel', 'PHP', 'SQL', 'Docker', 'Testes automatizados'],
                    'summary' => 'Arquitetura de serviços financeiros em tempo real, integração de pagamentos locais e mentoria técnica.',
                ],
                [
                    'code' => 'CV-019',
                    'category' => 'engenharia',
                    'categoryLabel' => 'Engenharia',
                    'title' => 'Frontend Engineer (React & Design Systems)',
                    'company' => 'Atlântico Digital',
                    'verified' => true,
                    'location' => 'Remoto · Angola',
                    'level' => 'Pleno',
                    'salary' => '520.000 – 780.000 Kz',
                    'match' => '89%',
                    'skills' => ['React', 'JavaScript', 'Design UX', 'Tailwind CSS'],
                    'summary' => 'Construção de interfaces acessíveis e rápidas para produtos bancários e plataformas de serviços públicos.',
                ],
                [
                    'code' => 'CV-023',
                    'category' => 'dados',
                    'categoryLabel' => 'Dados & Cloud',
                    'title' => 'Engenheiro(a) de Dados & SQL',
                    'company' => 'Soyo Energy Tech',
                    'verified' => true,
                    'location' => 'Luanda · Presencial',
                    'level' => 'Pleno',
                    'salary' => '600.000 – 880.000 Kz',
                    'match' => '91%',
                    'skills' => ['SQL', 'Python', 'Análise de dados', 'DevOps'],
                    'summary' => 'Pipelines de telemetria operacional, governança de dados e painéis executivos com latência mínima.',
                ],
                [
                    'code' => 'CV-028',
                    'category' => 'produto',
                    'categoryLabel' => 'Produto & UX',
                    'title' => 'Product Designer (Sistemas & Pesquisa)',
                    'company' => 'Benguela Hub',
                    'verified' => true,
                    'location' => 'Benguela · Híbrido',
                    'level' => 'Pleno',
                    'salary' => '460.000 – 690.000 Kz',
                    'match' => '86%',
                    'skills' => ['Design UX', 'Comunicação', 'Gestão de projetos'],
                    'summary' => 'Desenho de fluxos mobile-first para comércio e logística regional, com testes contínuos com utilizadores.',
                ],
                [
                    'code' => 'CV-031',
                    'category' => 'dados',
                    'categoryLabel' => 'Dados & Cloud',
                    'title' => 'Especialista DevOps & Infraestrutura Linux',
                    'company' => 'Nuvem Austral',
                    'verified' => true,
                    'location' => 'Luanda · Híbrido',
                    'level' => 'Sénior',
                    'salary' => '800.000 – 1.150.000 Kz',
                    'match' => '88%',
                    'skills' => ['DevOps', 'Docker', 'SQL', 'Inglês'],
                    'summary' => 'Automação CI/CD, observabilidade e alta disponibilidade em nuvem híbrida para equipas distribuídas.',
                ],
                [
                    'code' => 'CV-035',
                    'category' => 'produto',
                    'categoryLabel' => 'Estágio',
                    'title' => 'Estágio em Desenvolvimento Web Full-Stack',
                    'company' => 'Academia CodeVagas',
                    'verified' => true,
                    'location' => 'Remoto · Angola',
                    'level' => 'Estágio',
                    'salary' => 'Bolsa + Mentoria',
                    'match' => '96%',
                    'skills' => ['JavaScript', 'PHP', 'Laravel', 'Git'],
                    'summary' => 'Programa prático ligado às trilhas do CodeVagas para acelerar a primeira experiência em equipa real.',
                ],
            ];

            $cvSkillsList = [
                ['name' => 'Laravel', 'style' => 'is-lead'],
                ['name' => 'PHP', 'style' => ''],
                ['name' => 'JavaScript', 'style' => ''],
                ['name' => 'SQL', 'style' => 'is-quiet'],
                ['name' => 'React', 'style' => ''],
                ['name' => 'Design UX', 'style' => 'is-accent'],
                ['name' => 'Python', 'style' => ''],
                ['name' => 'DevOps', 'style' => ''],
                ['name' => 'Docker', 'style' => 'is-quiet'],
                ['name' => 'Análise de dados', 'style' => ''],
                ['name' => 'Testes automatizados', 'style' => 'is-quiet'],
                ['name' => 'Gestão de projetos', 'style' => ''],
                ['name' => 'Git', 'style' => 'is-quiet'],
            ];

            $cvCompanies = [
                [
                    'name' => 'KwanzaPay Labs',
                    'sector' => 'Fintech & Pagamentos',
                    'city' => 'Luanda · Talatona',
                    'openings' => '4 vagas ativas',
                    'stack' => 'Laravel · PostgreSQL · Redis',
                ],
                [
                    'name' => 'Atlântico Digital',
                    'sector' => 'Engenharia de Produto',
                    'city' => 'Remoto · Angola',
                    'openings' => '3 vagas ativas',
                    'stack' => 'React · TypeScript · Design Systems',
                ],
                [
                    'name' => 'Soyo Energy Tech',
                    'sector' => 'Dados & Telemetria',
                    'city' => 'Luanda · Presencial',
                    'openings' => '2 vagas ativas',
                    'stack' => 'Python · SQL · Pipelines ETL',
                ],
                [
                    'name' => 'Benguela Hub',
                    'sector' => 'Logística & Comércio',
                    'city' => 'Benguela · Híbrido',
                    'openings' => '2 vagas ativas',
                    'stack' => 'UX Research · Mobile Web · Node',
                ],
            ];

            $cvCourses = [
                [
                    'code' => 'TR-01',
                    'type' => 'Trilha guiada',
                    'title' => 'Trilha de Desenvolvimento Web',
                    'detail' => 'Do primeiro algoritmo às interfaces modernas com exercícios práticos e testes de validação.',
                ],
                [
                    'code' => 'CS-02',
                    'type' => 'Curso técnico',
                    'title' => 'JavaScript do Zero & React',
                    'detail' => 'Fundamentos sólidos da linguagem, componentes reativos e consumo de APIs reais.',
                ],
                [
                    'code' => 'CS-03',
                    'type' => 'Curso técnico',
                    'title' => 'Bases de Dados, SQL & Git',
                    'detail' => 'Consultas relacionais, modelação e fluxo colaborativo de código em equipa.',
                ],
            ];
        @endphp

        {{-- CABEÇALHO DO SISTEMA (componente partilhado cv-navbar) --}}
        <x-cv-navbar
            :links="$cvNavLinks"
            logo-href="{{ auth()->check() ? route('dashboard') : url('/') }}"
            :cta-href="$cvPrimaryHref"
            :cta-label="$cvPrimaryLabel"
            :show-logout="auth()->check()"
            :user="auth()->user()"
        />

        {{-- LINHA DE CAPÍTULOS — leitura lateral do percurso, inspirada na
             navegação lateral da referência, redesenhada como índice editorial. --}}
        <nav class="cv-lp-rail" aria-label="Capítulos da página" data-lp-rail>
            <span class="cv-lp-rail__track" aria-hidden="true"><span data-lp-rail-fill></span></span>
            <ol>
                @foreach ([
                    ['inicio', '01', 'Ponto de partida'],
                    ['como-funciona', '02', 'Como funciona'],
                    ['oportunidades', '03', 'Oportunidades'],
                    ['empresas', '04', 'Empresas'],
                    ['aprendizagem', '05', 'Aprendizagem'],
                    ['depoimentos', '06', 'Comunidade'],
                    ['comecar', '07', 'Próximo passo'],
                ] as $chapter)
                    <li>
                        <a href="#{{ $chapter[0] }}" data-lp-rail-link="{{ $chapter[0] }}" aria-label="Capítulo {{ $chapter[1] }} — {{ $chapter[2] }}">
                            <span class="cv-lp-rail__index">{{ $chapter[1] }}</span>
                            <span class="cv-lp-rail__label">{{ $chapter[2] }}</span>
                        </a>
                    </li>
                @endforeach
            </ol>
        </nav>

        <main>
            {{-- ACTO I — HERO SECTION --}}
            <section id="inicio" class="cv-lp-hero" aria-labelledby="cv-lp-title" data-lp-chapter="01" data-lp-tone="dark">
                <div class="cv-lp-hero__signal" aria-hidden="true"><span></span></div>
                <div class="cv-lp-hero__grid-bg" data-lp-parallax="0.14" aria-hidden="true"></div>
                <div class="cv-lp-hero__rings" aria-hidden="true"></div>

                <div class="cv-lp-shell cv-lp-hero__wrap">
                    <div class="cv-lp-hero__meta cv-lp-enter" style="--lp-d: 200ms" aria-hidden="true">
                        <span>CAPÍTULO 01 / 07 · O PONTO DE PARTIDA</span>
                        <span>08°50'S 13°14'E · CRITÉRIOS TRANSPARENTES</span>
                    </div>

                    <div class="cv-lp-hero__grid">
                        <div class="cv-lp-hero__copy">
                            <p class="cv-eyebrow cv-lp-enter" style="--lp-d: 0ms">
                                <span class="cv-lp-eyebrow-dot" aria-hidden="true"></span>
                                Talento tech e vagas em Angola
                            </p>

                            <h1 id="cv-lp-title" class="cv-lp-display" data-lp-headline>
                                <span class="cv-lp-line"><span>Onde o código</span></span>
                                <span class="cv-lp-line"><span>encontra <em>o lugar</em></span></span>
                                <span class="cv-lp-line"><span><em>certo.</em></span></span>
                            </h1>

                            <p class="cv-lp-lead cv-lp-enter" style="--lp-d: 80ms">
                                A plataforma angolana que aproxima profissionais e empresas verificadas através de competências declaradas, critérios auditáveis e acompanhamento claro — sem caixas pretas.
                            </p>

                            <div class="cv-lp-hero__actions cv-lp-enter" style="--lp-d: 140ms">
                                <a href="{{ $cvPrimaryHref }}" class="cv-lp-primary cv-lp-press" data-lp-magnetic>
                                    <span>Encontrar oportunidades</span>
                                    <span aria-hidden="true">&rarr;</span>
                                </a>
                                <a href="{{ $cvCompanyHref }}" class="cv-lp-secondary cv-lp-press">
                                    Publicar vaga verificada
                                </a>
                            </div>

                            <div class="cv-lp-hero__stats cv-lp-enter" style="--lp-d: 200ms">
                                <div>
                                    <strong>100%</strong>
                                    <span>Critérios visíveis por vaga</span>
                                </div>
                                <div>
                                    <strong>CV + Portfólio</strong>
                                    <span>Leitura estruturada e PDF</span>
                                </div>
                                <div>
                                    <strong>WebRTC + Chat</strong>
                                    <span>Entrevistas no mesmo fluxo</span>
                                </div>
                            </div>
                        </div>

                        {{-- PEÇA CENTRAL INTERATIVA: Código + Matriz de Ligação em Tempo Real --}}
                        <div class="cv-lp-workbench cv-lp-enter" style="--lp-d: 60ms" data-lp-workbench>
                            <div class="cv-lp-workbench__studio" aria-hidden="true">
                                <div class="cv-lp-workbench__studio-head">
                                    <span class="cv-lp-code-dots"><i></i><i></i><i></i></span>
                                    <span class="cv-lp-workbench__filename">codevagas.match.ts</span>
                                    <span class="cv-lp-workbench__status">
                                        <span class="cv-lp-pulse"></span>
                                        Em direto
                                    </span>
                                </div>

                                <div class="cv-lp-workbench__coder">
                                    {{-- Ilustração geométrica minimalista: pessoa a programar ligada ao fluxo de vagas --}}
                                    <svg class="cv-lp-coder-svg" viewBox="0 0 132 96" fill="none">
                                        <rect x="2" y="6" width="128" height="84" rx="2" stroke="currentColor" stroke-opacity="0.18" />
                                        <path d="M2 22h128" stroke="currentColor" stroke-opacity="0.14" />
                                        <circle cx="38" cy="44" r="9" stroke="currentColor" stroke-width="1.6" />
                                        <path d="M24 72c0-8.5 6.2-14 14-14s14 5.5 14 14" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" />
                                        <path d="M56 72h54l-8-19H62l-6 19Z" fill="rgb(var(--accent) / 0.14)" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
                                        <path class="cv-lp-coder-svg__beam" d="M68 59h26M71 64h18" stroke="#93C5FD" stroke-width="1.6" stroke-linecap="round" />
                                        <circle cx="108" cy="36" r="3" fill="#2563EB" />
                                        <path class="cv-lp-coder-svg__signal" d="M88 53c8-8 14-14 20-17" stroke="#93C5FD" stroke-width="1.3" stroke-dasharray="3 3" />
                                    </svg>

                                    <div class="cv-lp-workbench__code">
                                        <code><span class="is-dim">01</span> <span class="is-kw">const</span> perfil = <span class="is-str">cv.competencias()</span>;</code>
                                        <code><span class="is-dim">02</span> <span class="is-kw">const</span> sinal = <span class="is-fn" data-wb-snippet>{{ $cvHeroRoles[0]['snippet'] }}</span></code>
                                        <code><span class="is-dim">03</span> <span class="is-ok">&rarr; ordenarPorMatch(transparencia: true)</span><span class="cv-lp-caret" aria-hidden="true"></span></code>
                                    </div>
                                </div>
                            </div>

                            <div class="cv-lp-workbench__card">
                                <div class="cv-lp-workbench__tabs" role="tablist" aria-label="Simular compatibilidade por função">
                                    @foreach ($cvHeroRoles as $index => $preset)
                                        <button
                                            type="button"
                                            role="tab"
                                            class="cv-lp-workbench__tab cv-lp-press @if ($index === 0) is-active @endif"
                                            aria-selected="{{ $index === 0 ? 'true' : 'false' }}"
                                            data-wb-tab="{{ $index }}"
                                            data-wb-payload='@json($preset)'
                                        >{{ $preset['tab'] }}</button>
                                    @endforeach
                                </div>

                                <div class="cv-lp-workbench__result" data-wb-panel>
                                    <div class="cv-lp-workbench__top">
                                        <div>
                                            <p class="cv-lp-workbench__role" data-wb-role>{{ $cvHeroRoles[0]['role'] }}</p>
                                            <p class="cv-lp-workbench__meta">
                                                <span data-wb-company>{{ $cvHeroRoles[0]['company'] }}</span>
                                                <span aria-hidden="true">·</span>
                                                <span data-wb-location>{{ $cvHeroRoles[0]['location'] }}</span>
                                            </p>
                                        </div>
                                        <div class="cv-lp-workbench__score-box">
                                            <strong data-wb-score>{{ $cvHeroRoles[0]['score'] }}</strong><span>%</span>
                                        </div>
                                    </div>

                                    <div class="cv-lp-workbench__criteria" data-wb-criteria>
                                        @foreach ($cvHeroRoles[0]['criteria'] as $criterion)
                                            <div class="cv-lp-criterion">
                                                <div class="cv-lp-criterion__head">
                                                    <span>{{ $criterion['name'] }}</span>
                                                    <span>{{ $criterion['level'] }}</span>
                                                </div>
                                                <div class="cv-lp-criterion__track">
                                                    <span class="cv-lp-criterion__fill" style="transform: scaleX({{ $criterion['pct'] / 100 }})"></span>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                    <div class="cv-lp-workbench__foot">
                                        <span class="cv-lp-workbench__salary" data-wb-salary>{{ $cvHeroRoles[0]['salary'] }}</span>
                                        <a href="#oportunidades" class="cv-lp-workbench__link">Ver vagas reais &darr;</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <p class="cv-lp-cue cv-lp-enter" style="--lp-d: 220ms" aria-hidden="true">
                        <span class="cv-lp-cue__line"></span>
                        Role para explorar o ecossistema
                    </p>
                </div>
            </section>

            {{-- ACTO II — COMO FUNCIONA --}}
            <section id="como-funciona" class="cv-lp-section cv-lp-handoff" data-lp-reveal data-lp-chapter="02" data-lp-tone="light">
                <div class="cv-lp-shell">
                    <div class="cv-lp-how-grid">
                        <div class="cv-lp-how__intro">
                            <p class="cv-eyebrow">01 / Como funciona</p>
                            <h2 class="cv-lp-section__title" data-lp-clip-reveal>
                                Menos procura às cegas.<br>
                                <em>Mais conexões certas.</em>
                            </h2>
                            <p class="cv-lp-body">
                                A tecnologia do CodeVagas ajuda na descoberta de oportunidades sem tomar decisões automáticas opacas. Cada correspondência mostra exatamente o que combina e o que falta desenvolver.
                            </p>

                            <div class="cv-lp-flow-diagram" data-lp-diagram aria-hidden="true">
                                <svg viewBox="0 0 420 140" fill="none" class="cv-lp-flow-svg">
                                    <path class="cv-lp-flow-svg__path" pathLength="100" d="M36 70H182M238 70H384" stroke="currentColor" stroke-opacity="0.24" stroke-width="1.5" />
                                    <path class="cv-lp-flow-svg__signal" pathLength="100" d="M36 70H182M238 70H384" stroke="#2563EB" stroke-width="2" />
                                    <circle cx="36" cy="70" r="16" fill="#F8F6EE" stroke="#102340" stroke-width="1.5" />
                                    <text x="36" y="74" text-anchor="middle" fill="#102340" font-size="10" font-weight="700">01</text>

                                    <rect x="182" y="42" width="56" height="56" rx="2" fill="#102340" />
                                    <text x="210" y="74" text-anchor="middle" fill="#93C5FD" font-size="11" font-weight="700">MATCH</text>

                                    <circle cx="384" cy="70" r="16" fill="#2563EB" />
                                    <text x="384" y="74" text-anchor="middle" fill="#F8F6EE" font-size="10" font-weight="700">03</text>
                                </svg>
                                <div class="cv-lp-flow-diagram__labels">
                                    <span>Perfil + CV</span>
                                    <span>Critérios declarados</span>
                                    <span>Entrevista direta</span>
                                </div>
                            </div>
                        </div>

                        <ol class="cv-lp-steps" data-lp-stagger>
                            @php
                                $cvSteps = [
                                    [
                                        '01',
                                        'Construa um perfil técnico real',
                                        'Adicione competências verificáveis, formação, experiências, portfólio e carregue o seu currículo em PDF ou DOCX — ou gere um CV pronto para impressão.',
                                        'Perfil estruturado · Portfólio · PDF',
                                    ],
                                    [
                                        '02',
                                        'Veja a compatibilidade explicada',
                                        'Cada vaga apresenta os termos e competências exigidos pela empresa. Sabe imediatamente porque combina e quais competências podem reforçar a sua candidatura.',
                                        'Critérios auditáveis · Sem discriminação',
                                    ],
                                    [
                                        '03',
                                        'Acompanhe entrevistas e mensagens',
                                        'Candidate-se num clique, guarde favoritos, troque mensagens com a equipa recrutadora e realize chamadas de entrevista diretamente na plataforma.',
                                        'Notificações · Chat · Chamadas WebRTC',
                                    ],
                                ];
                            @endphp
                            @foreach ($cvSteps as [$number, $title, $copy, $tag])
                                <li class="cv-lp-step">
                                    <span class="cv-lp-step__number">{{ $number }}</span>
                                    <div class="cv-lp-step__content">
                                        <h3 class="cv-lp-step__title">{{ $title }}</h3>
                                        <p class="cv-lp-step__copy">{{ $copy }}</p>
                                        <span class="cv-lp-step__tag">{{ $tag }}</span>
                                    </div>
                                    <span class="cv-lp-step__mark" aria-hidden="true">&rarr;</span>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                </div>
            </section>

            {{-- ACTO III — OPORTUNIDADES E COMPETÊNCIAS --}}
            <section id="oportunidades" class="cv-lp-section cv-lp-surface" data-lp-reveal data-lp-chapter="03" data-lp-tone="light">
                <div class="cv-lp-shell" data-lp-jobs>
                    <div class="cv-lp-jobs__header">
                        <div>
                            <p class="cv-eyebrow">02 / Oportunidades</p>
                            <h2 class="cv-lp-section__title" data-lp-clip-reveal>
                                Vagas reais, <em>critérios à vista.</em>
                            </h2>
                        </div>

                        {{-- Tab indicator com técnica clip-path (duas camadas sincronizadas) --}}
                        <div class="cv-lp-tabs" data-lp-tabs role="tablist" aria-label="Filtrar oportunidades por área">
                            @php
                                $cvCategories = [
                                    'todas' => 'Todas',
                                    'engenharia' => 'Engenharia',
                                    'dados' => 'Dados & Cloud',
                                    'produto' => 'Produto & Estágio',
                                ];
                            @endphp
                            <div class="cv-lp-tabs__layer" aria-hidden="false">
                                @foreach ($cvCategories as $slug => $label)
                                    <button
                                        type="button"
                                        role="tab"
                                        class="cv-lp-tabs__btn cv-lp-press"
                                        data-tab-target="{{ $slug }}"
                                        aria-selected="{{ $slug === 'todas' ? 'true' : 'false' }}"
                                    >{{ $label }}</button>
                                @endforeach
                            </div>
                            <div class="cv-lp-tabs__layer cv-lp-tabs__layer--active" data-tabs-active-layer aria-hidden="true">
                                @foreach ($cvCategories as $slug => $label)
                                    <span class="cv-lp-tabs__btn">{{ $label }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="cv-lp-jobs__status" data-jobs-status aria-live="polite">
                        A mostrar <strong>{{ count($cvJobs) }}</strong> oportunidades curadas — clique numa linha para inspecionar os critérios.
                    </div>

                    <div class="cv-lp-ledger" role="list">
                        @foreach ($cvJobs as $index => $job)
                            <article
                                class="cv-lp-job @if ($index === 0) is-expanded @endif"
                                role="listitem"
                                data-job-item
                                data-job-category="{{ $job['category'] }}"
                                data-job-skills="{{ implode('|', $job['skills']) }}"
                            >
                                <button
                                    type="button"
                                    class="cv-lp-job__trigger"
                                    aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                                    data-job-toggle
                                >
                                    <span class="cv-lp-job__code">{{ $job['code'] }}</span>
                                    <span class="cv-lp-job__main">
                                        <span class="cv-lp-job__title">{{ $job['title'] }}</span>
                                        <span class="cv-lp-job__company">
                                            {{ $job['company'] }}
                                            <span class="cv-lp-verified" title="Empresa verificada">Verificada</span>
                                            <span aria-hidden="true">·</span>
                                            {{ $job['location'] }}
                                        </span>
                                    </span>
                                    <span class="cv-lp-job__salary">{{ $job['salary'] }}</span>
                                    <span class="cv-lp-job__match">
                                        <small>Compatibilidade base</small>
                                        <strong>{{ $job['match'] }}</strong>
                                    </span>
                                    <span class="cv-lp-job__chevron" aria-hidden="true">+</span>
                                </button>

                                <div class="cv-lp-job__drawer" @if ($index !== 0) hidden @endif data-job-drawer>
                                    <p class="cv-lp-job__summary">{{ $job['summary'] }}</p>
                                    <div class="cv-lp-job__bottom">
                                        <ul class="cv-lp-job__tags" aria-label="Competências pedidas">
                                            @foreach ($job['skills'] as $skill)
                                                <li>{{ $skill }}</li>
                                            @endforeach
                                        </ul>
                                        <a href="{{ $cvPrimaryHref }}" class="cv-lp-text-link cv-lp-press">
                                            Candidatar-me a esta vaga <span aria-hidden="true">&rarr;</span>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    {{-- COMPETÊNCIAS — campo tipográfico interativo --}}
                    <div id="competencias" class="cv-lp-skills-block">
                        <div class="cv-lp-section__head cv-lp-section__head--row">
                            <p class="cv-eyebrow">Competências mais procuradas em Angola</p>
                            <button type="button" class="cv-lp-reset-skill" data-skill-reset hidden>Limpar filtro de competência &times;</button>
                        </div>
                        <ul class="cv-lp-skills" aria-label="Competências mais procuradas">
                            @foreach ($cvSkillsList as $skill)
                                <li>
                                    <button
                                        type="button"
                                        class="cv-lp-skill-btn {{ $skill['style'] }}"
                                        data-skill-filter="{{ $skill['name'] }}"
                                        aria-pressed="false"
                                    >{{ $skill['name'] }}</button>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </section>

            {{-- ACTO IV — EMPRESAS & ECOSSISTEMA DUAL --}}
            <section id="empresas" class="cv-lp-section" data-lp-reveal data-lp-chapter="04" data-lp-tone="light">
                <div class="cv-lp-shell cv-lp-dual" data-lp-dual>
                    <div class="cv-lp-dual__left">
                        <p class="cv-eyebrow">03 / Empresas &amp; Talento</p>
                        <h2 class="cv-lp-section__title" data-lp-clip-reveal>
                            Dois lados do mesmo <em>rigor.</em>
                        </h2>

                        <div class="cv-lp-tabs cv-lp-tabs--compact" data-lp-dual-tabs role="tablist" aria-label="Alternar perspetiva">
                            <div class="cv-lp-tabs__layer">
                                <button type="button" role="tab" class="cv-lp-tabs__btn cv-lp-press" data-dual-target="0" aria-selected="true">Para profissionais</button>
                                <button type="button" role="tab" class="cv-lp-tabs__btn cv-lp-press" data-dual-target="1" aria-selected="false">Para empresas</button>
                            </div>
                            <div class="cv-lp-tabs__layer cv-lp-tabs__layer--active" data-tabs-active-layer aria-hidden="true">
                                <span class="cv-lp-tabs__btn">Para profissionais</span>
                                <span class="cv-lp-tabs__btn">Para empresas</span>
                            </div>
                        </div>

                        <div class="cv-lp-dual__views" data-dual-views>
                            <div class="cv-lp-dual__view is-active" data-dual-view="0">
                                <h3 class="cv-lp-h2">Mostre o que sabe construir, sem se perder em formulários.</h3>
                                <p class="cv-lp-body">
                                    Organize competências técnicas, formação, experiência e projetos de portfólio. Receba recomendações alinhadas ao seu perfil e acompanhe cada etapa da triagem à entrevista.
                                </p>
                                <ul class="cv-lp-checklist">
                                    <li>Importação e gestão segura de currículo em PDF</li>
                                    <li>Estado da candidatura em tempo real e alertas de entrevista</li>
                                    <li>Denúncia de anúncios suspeitos para proteção do candidato</li>
                                </ul>
                                <a href="{{ $cvPrimaryHref }}" class="cv-lp-primary cv-lp-press" data-lp-magnetic>
                                    <span>Criar conta de candidato</span>
                                    <span aria-hidden="true">&rarr;</span>
                                </a>
                            </div>

                            <div class="cv-lp-dual__view" data-dual-view="1" aria-hidden="true">
                                <h3 class="cv-lp-h2">Recrute com velocidade, verificação e critério transparente.</h3>
                                <p class="cv-lp-body">
                                    Solicite verificação empresarial, publique a sua página institucional e receba candidatos ordenados pela compatibilidade com as palavras-chave e competências da vaga.
                                </p>
                                <ul class="cv-lp-checklist">
                                    <li>Selo de verificação empresarial e moderação dedicada</li>
                                    <li>Gestão de etapas, entrevistas e chamadas de vídeo integradas</li>
                                    <li>Pesquisa direta de talentos com leitura clara do perfil</li>
                                </ul>
                                <a href="{{ $cvCompanyHref }}" class="cv-lp-primary cv-lp-press" data-lp-magnetic>
                                    <span>Criar conta empresarial</span>
                                    <span aria-hidden="true">&rarr;</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="cv-lp-dual__right">
                        <div class="cv-lp-panel">
                            <div class="cv-lp-panel__bar">
                                <span>Organizações verificadas em rede</span>
                                <span class="cv-lp-panel__live"><i></i> Verificação ativa</span>
                            </div>

                            <div class="cv-lp-company-list">
                                @foreach ($cvCompanies as $company)
                                    <div class="cv-lp-company-row">
                                        <div>
                                            <div class="cv-lp-company-row__top">
                                                <strong>{{ $company['name'] }}</strong>
                                                <span>{{ $company['openings'] }}</span>
                                            </div>
                                            <p class="cv-lp-company-row__meta">{{ $company['sector'] }} · {{ $company['city'] }}</p>
                                            <p class="cv-lp-company-row__stack">{{ $company['stack'] }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="cv-lp-panel__foot">
                                <span>Cada vaga passa por moderação e verificação de documentos antes de ficar visível.</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- ACTO V — FUNCIONALIDADES & APRENDIZAGEM --}}
            <section id="aprendizagem" class="cv-lp-section cv-lp-section--tight" data-lp-reveal data-lp-chapter="05" data-lp-tone="light">
                <div class="cv-lp-shell">
                    <div class="cv-lp-learn-grid">
                        <div class="cv-lp-learn__features">
                            <p class="cv-eyebrow">04 / Arquitetura &amp; Segurança</p>
                            <h2 class="cv-lp-section__title" data-lp-clip-reveal>
                                Ferramentas sérias, <em>prontas para crescer.</em>
                            </h2>
                            <dl class="cv-lp-specs">
                                <div>
                                    <dt>Verificação &amp; Confiança</dt>
                                    <dd>Controlo de permissões, proteção de documentos e currículos privados com links assinados e auditoria administrativa.</dd>
                                </div>
                                <div>
                                    <dt>Comunicação em Tempo Real</dt>
                                    <dd>Mensagens diretas ligadas a cada candidatura e chamadas de voz e vídeo via WebRTC sem sair do navegador.</dd>
                                </div>
                                <div>
                                    <dt>CV Estruturado &amp; Impressão</dt>
                                    <dd>Geração automática de currículo editorial pronto para exportação e partilha profissional.</dd>
                                </div>
                            </dl>
                        </div>

                        <div class="cv-lp-learn__academy">
                            <div class="cv-lp-academy-head">
                                <div>
                                    <p class="cv-eyebrow">Formação &amp; Estágios</p>
                                    <h3 class="cv-lp-h2">Falta uma competência para a vaga ideal?</h3>
                                </div>
                                <a href="{{ $cvLearningHref }}" class="cv-lp-text-link cv-lp-press">
                                    Explorar aprendizagem <span aria-hidden="true">&rarr;</span>
                                </a>
                            </div>

                            <div class="cv-lp-course-list" data-lp-stagger>
                                @foreach ($cvCourses as $course)
                                    <article class="cv-lp-course-item">
                                        <span class="cv-lp-course-item__code">{{ $course['code'] }}</span>
                                        <div>
                                            <span class="cv-lp-course-item__type">{{ $course['type'] }}</span>
                                            <h4>{{ $course['title'] }}</h4>
                                            <p>{{ $course['detail'] }}</p>
                                        </div>
                                    </article>
                                @endforeach
                            </div>

                            <p class="cv-lp-academy-note">
                                Testes de conhecimentos + recomendação automática das competências mais pedidas pelas empresas em Angola.
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            {{-- ACTO VI — DEPOIMENTOS (troca direcional sem salto de layout) --}}
            <section id="depoimentos" class="cv-lp-section cv-lp-section--ink" data-lp-reveal data-lp-chapter="06" data-lp-tone="dark">
                <div class="cv-lp-shell">
                    <div class="cv-lp-section__head">
                        <p class="cv-eyebrow">05 / Vozes da comunidade</p>
                        <h2 class="cv-lp-section__title">Conexões que viram <em>carreiras.</em></h2>
                    </div>

                    @php
                        $cvQuotes = [
                            [
                                'quote' => '“A compatibilidade explicada por competências ajudou-me a focar nas vagas em Luanda onde o meu trabalho tinha mesmo impacto.”',
                                'author' => 'Ana Martins',
                                'role' => 'Engenheira Backend · Luanda',
                            ],
                            [
                                'quote' => '“Publicámos a vaga de manhã com os requisitos claros e, na mesma semana, entrevistámos candidatos já alinhados com a nossa stack.”',
                                'author' => 'Joana Nsimba',
                                'role' => 'Líder de Tecnologia · Empresa verificada',
                            ],
                            [
                                'quote' => '“Seguir a trilha de SQL, validar o teste e ver a minha compatibilidade subir trouxe-me confiança para o meu primeiro estágio.”',
                                'author' => 'Pedro Congo',
                                'role' => 'Desenvolvedor Júnior · Benguela',
                            ],
                        ];
                    @endphp

                    <div class="cv-lp-quotes" data-lp-quotes>
                        <div class="cv-lp-quotes__stage">
                            @foreach ($cvQuotes as $index => $item)
                                <div class="cv-lp-quote @if ($index === 0) is-active @endif" data-quote-item="{{ $index }}" aria-hidden="{{ $index === 0 ? 'false' : 'true' }}">
                                    <blockquote>{{ $item['quote'] }}</blockquote>
                                    <p><strong>{{ $item['author'] }}</strong><span>{{ $item['role'] }}</span></p>
                                </div>
                            @endforeach
                        </div>

                        <div class="cv-lp-quotes__controls">
                            <div class="cv-lp-quotes__arrows">
                                <button type="button" class="cv-lp-quotes__arrow cv-lp-press" data-quote-prev aria-label="Depoimento anterior">&larr;</button>
                                <button type="button" class="cv-lp-quotes__arrow cv-lp-press" data-quote-next aria-label="Próximo depoimento">&rarr;</button>
                            </div>
                            <div class="cv-lp-quotes__nav" role="group" aria-label="Escolher depoimento">
                                @foreach (range(0, 2) as $index)
                                    <button
                                        type="button"
                                        class="cv-lp-quotes__button cv-lp-press @if ($index === 0) is-active @endif"
                                        aria-pressed="{{ $index === 0 ? 'true' : 'false' }}"
                                        data-quote-dot="{{ $index }}"
                                    >{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</button>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- FECHO --}}
            <section id="comecar" class="cv-lp-closing" data-lp-reveal data-lp-chapter="07" data-lp-tone="dark">
                <div class="cv-lp-shell cv-lp-closing__inner">
                    <div>
                        <p class="cv-eyebrow">O próximo passo</p>
                        <h2 class="cv-lp-closing__title" data-lp-clip-reveal>
                            O talento em Angola não precisa de um <em>salto no escuro.</em>
                        </h2>
                    </div>
                    <div class="cv-lp-closing__actions">
                        <a href="{{ $cvPrimaryHref }}" class="cv-lp-primary cv-lp-press" data-lp-magnetic>
                            <span>Começar agora</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                        <a href="{{ $cvCompanyHref }}" class="cv-lp-secondary cv-lp-press">
                            Sou uma empresa
                        </a>
                    </div>
                </div>
            </section>
        </main>

        <footer class="cv-lp-footer">
            <div class="cv-lp-shell">
                <div class="cv-lp-footer__grid">
                    <div>
                        <a href="{{ url('/') }}" class="cv-lp-footer__logo">
                            <x-application-logo class="h-6 w-6 text-accent" />
                            <span>Code<span class="text-accent-strong">Vagas</span></span>
                        </a>
                        <p class="cv-lp-footer__tagline">
                            Plataforma de procura, divulgação e gestão transparente de oportunidades tecnológicas — de Angola para o mundo.
                        </p>
                    </div>
                    <div class="cv-lp-footer__cols">
                        <div>
                            <p class="cv-lp-footer__heading">Explorar</p>
                            <a href="#oportunidades">Oportunidades</a>
                            <a href="#como-funciona">Como funciona</a>
                            <a href="#empresas">Empresas verificadas</a>
                            <a href="{{ $cvLearningHref }}">Aprendizagem</a>
                        </div>
                        <div>
                            <p class="cv-lp-footer__heading">Acesso</p>
                            <a href="{{ $cvAccountHref }}">{{ $cvAccountLabel }}</a>
                            <a href="{{ $cvPrimaryHref }}">Conta de candidato</a>
                            <a href="{{ $cvCompanyHref }}">Conta empresarial</a>
                        </div>
                    </div>
                </div>

                <div class="cv-lp-footer__wordmark" aria-hidden="true">CodeVagas</div>

                <div class="cv-lp-footer__bottom">
                    <p>&copy; {{ date('Y') }} {{ config('app.name', 'CodeVagas') }} — Feito com rigor para o talento angolano.</p>
                    <p>Recrutamento transparente · Critérios auditáveis</p>
                </div>
            </div>
        </footer>
    </body>
</html>
