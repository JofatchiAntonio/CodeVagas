<article class="cv-doc mx-auto max-w-3xl bg-white px-6 py-10 text-ink sm:px-10 sm:py-12">
    <header class="border-b-2 border-ink pb-6">
        <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-accent">Currículo vitae</p>
        <h1 class="mt-3 font-display text-4xl font-semibold tracking-tight sm:text-5xl">{{ $cv['name'] }}</h1>

        @if ($cv['headline'])
            <p class="mt-2 text-lg text-ink-muted">{{ $cv['headline'] }}</p>
        @endif

        <ul class="mt-5 flex flex-wrap gap-x-6 gap-y-1 text-sm text-ink-muted">
            @if ($cv['email'])
                <li>{{ $cv['email'] }}</li>
            @endif
            @if ($cv['phone'])
                <li>{{ $cv['phone'] }}</li>
            @endif
            @if ($cv['location'])
                <li>{{ $cv['location'] }}</li>
            @endif
            @foreach ($cv['links'] as $link)
                <li>
                    <a href="{{ $link['url'] }}" target="_blank" rel="noopener noreferrer" class="underline underline-offset-2">{{ $link['label'] }}</a>
                </li>
            @endforeach
        </ul>
    </header>

    @if ($cv['summary'])
        <section class="cv-doc-section">
            <h2>Perfil</h2>
            <p class="whitespace-pre-line">{{ $cv['summary'] }}</p>
        </section>
    @endif

    @if ($cv['skills'])
        <section class="cv-doc-section">
            <h2>Competências</h2>
            <ul class="cv-doc-tags">
                @foreach ($cv['skills'] as $skill)
                    <li>{{ $skill }}</li>
                @endforeach
            </ul>
        </section>
    @endif

    @if ($cv['experiences'])
        <section class="cv-doc-section">
            <h2>Experiência profissional</h2>
            <div class="space-y-5">
                @foreach ($cv['experiences'] as $experience)
                    <div>
                        <div class="flex flex-wrap items-baseline justify-between gap-x-4">
                            <h3 class="font-semibold">{{ $experience['role'] }} · {{ $experience['company'] }}</h3>
                            @if ($experience['period'])
                                <span class="text-sm text-ink-muted">{{ $experience['period'] }}</span>
                            @endif
                        </div>
                        @if ($experience['description'])
                            <p class="mt-1 whitespace-pre-line text-sm text-ink-muted">{{ $experience['description'] }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    @if ($cv['educations'])
        <section class="cv-doc-section">
            <h2>Formação académica</h2>
            <div class="space-y-5">
                @foreach ($cv['educations'] as $education)
                    <div>
                        <div class="flex flex-wrap items-baseline justify-between gap-x-4">
                            <h3 class="font-semibold">{{ $education['institution'] }}</h3>
                            @if ($education['period'])
                                <span class="text-sm text-ink-muted">{{ $education['period'] }}</span>
                            @endif
                        </div>
                        @if ($education['title'])
                            <p class="text-sm">{{ $education['title'] }}</p>
                        @endif
                        @if ($education['description'])
                            <p class="mt-1 whitespace-pre-line text-sm text-ink-muted">{{ $education['description'] }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    @if ($cv['projects'])
        <section class="cv-doc-section">
            <h2>Portfólio</h2>
            <div class="space-y-5">
                @foreach ($cv['projects'] as $project)
                    <div>
                        <h3 class="font-semibold">{{ $project['title'] }}</h3>
                        @if ($project['technologies'])
                            <p class="text-sm text-ink-muted">{{ $project['technologies'] }}</p>
                        @endif
                        @if ($project['description'])
                            <p class="mt-1 whitespace-pre-line text-sm text-ink-muted">{{ $project['description'] }}</p>
                        @endif
                        @if ($project['url'] || $project['repository_url'])
                            <p class="mt-1 flex flex-wrap gap-4 text-sm">
                                @if ($project['url'])
                                    <a href="{{ $project['url'] }}" target="_blank" rel="noopener noreferrer" class="underline underline-offset-2">Ver projeto</a>
                                @endif
                                @if ($project['repository_url'])
                                    <a href="{{ $project['repository_url'] }}" target="_blank" rel="noopener noreferrer" class="underline underline-offset-2">Código</a>
                                @endif
                            </p>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    @if (empty($cv['summary']) && empty($cv['skills']) && empty($cv['experiences']) && empty($cv['educations']) && empty($cv['projects']))
        <p class="mt-10 rounded-md border border-dashed border-line p-6 text-center text-sm text-ink-muted">
            Ainda não há informação no perfil. Preenche o perfil para veres o teu CV aqui.
        </p>
    @endif
</article>
