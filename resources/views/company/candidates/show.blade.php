<x-app-layout>
    <x-slot name="header">
        <a class="cv-link text-sm" href="{{ route('company.candidates.index') }}">&larr; Candidatos</a>
        <p class="cv-eyebrow mt-3">Perfil profissional</p>
        <h1 class="mt-3 break-words font-display text-3xl font-semibold tracking-tight text-ink sm:text-4xl">
            {{ $candidate->user->name }}
        </h1>
        <p class="mt-2 max-w-2xl break-words text-sm text-ink-muted">
            {{ $candidate->headline ?: 'Candidato registado na CodeVagas' }}
        </p>
    </x-slot>

    <div class="cv-container space-y-6 pt-10">
        <div class="grid gap-6 lg:grid-cols-3">
            <section class="cv-card min-w-0 p-6 sm:p-8 lg:col-span-2">
                <div class="flex flex-wrap items-start justify-between gap-4 border-b border-line/10 pb-5">
                    <div class="min-w-0">
                        <p class="cv-eyebrow">Contacto</p>
                        <h2 class="mt-2 font-display text-xl font-semibold text-ink">Dados principais</h2>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        @if ($application)
                            <a href="{{ route('company.messages.show', $application) }}" class="cv-btn cv-btn-primary px-4 py-2 text-xs">Enviar mensagem</a>
                        @endif
                        @if ($cvUrl)
                            <a href="{{ $cvUrl }}" target="_blank" rel="noopener noreferrer" class="cv-btn cv-btn-ghost px-4 py-2 text-xs">Ver CV <span aria-hidden="true">&nearr;</span></a>
                        @endif
                    </div>
                </div>

                <dl class="mt-5 grid gap-5 sm:grid-cols-2">
                    <div class="min-w-0">
                        <dt class="text-[11px] font-semibold uppercase tracking-[0.16em] text-ink-muted">E-mail</dt>
                        <dd class="mt-1 break-words text-sm text-ink">
                            <a class="cv-link" href="mailto:{{ $candidate->user->email }}">{{ $candidate->user->email }}</a>
                        </dd>
                    </div>
                    @if ($candidate->phone)
                        <div class="min-w-0">
                            <dt class="text-[11px] font-semibold uppercase tracking-[0.16em] text-ink-muted">Telefone</dt>
                            <dd class="mt-1 break-words text-sm text-ink">{{ $candidate->phone }}</dd>
                        </div>
                    @endif
                    @if ($candidate->location)
                        <div class="min-w-0">
                            <dt class="text-[11px] font-semibold uppercase tracking-[0.16em] text-ink-muted">Localização</dt>
                            <dd class="mt-1 break-words text-sm text-ink">{{ $candidate->location }}</dd>
                        </div>
                    @endif
                </dl>

                @if ($candidate->skills->isNotEmpty())
                    <div class="mt-6 border-t border-line/10 pt-5">
                        <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-ink-muted">Competências</p>
                        <div class="mt-3 flex flex-wrap gap-2">
                            @foreach ($candidate->skills as $skill)
                                <span class="cv-badge cv-badge-neutral">{{ $skill->name }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif
            </section>

            <section class="cv-card min-w-0 p-6 sm:p-8">
                <p class="cv-eyebrow">Ligações</p>
                <h2 class="mt-2 font-display text-xl font-semibold text-ink">Onde encontrar</h2>
                <ul class="mt-5 space-y-3">
                    @foreach (['portfolio_url' => 'Portfólio', 'github_url' => 'GitHub', 'linkedin_url' => 'LinkedIn'] as $field => $label)
                        @if ($candidate->{$field} && Str::startsWith($candidate->{$field}, ['http://', 'https://']))
                            <li class="min-w-0">
                                <a class="cv-link break-words text-sm" href="{{ $candidate->{$field} }}" target="_blank" rel="noopener noreferrer">
                                    {{ $label }} <span aria-hidden="true">&nearr;</span>
                                </a>
                            </li>
                        @endif
                    @endforeach
                    @if (! $candidate->portfolio_url && ! $candidate->github_url && ! $candidate->linkedin_url)
                        <li class="text-sm text-ink-muted">Sem ligações externas.</li>
                    @endif
                </ul>
            </section>
        </div>

        @if ($candidate->bio)
            <section class="cv-card min-w-0 p-6 sm:p-8">
                <p class="cv-eyebrow">Sobre</p>
                <h2 class="mt-2 font-display text-xl font-semibold text-ink">Perfil</h2>
                <p class="mt-4 whitespace-pre-line text-sm leading-7 text-ink-muted">{{ $candidate->bio }}</p>
            </section>
        @endif

        <div class="grid gap-6 lg:grid-cols-2">
            @if ($candidate->educations->isNotEmpty())
                <section class="cv-card min-w-0 p-6 sm:p-8">
                    <p class="cv-eyebrow">Histórico</p>
                    <h2 class="mt-2 font-display text-xl font-semibold text-ink">Formação</h2>
                    <ul class="mt-5 space-y-4">
                        @foreach ($candidate->educations as $education)
                            <li class="rounded-md border border-line/10 bg-paper p-4">
                                <p class="break-words font-semibold text-ink">{{ $education->degree ?? $education->title ?? 'Formação' }}</p>
                                <p class="mt-1 break-words text-sm text-ink-muted">{{ $education->institution }}</p>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif

            @if ($candidate->experiences->isNotEmpty())
                <section class="cv-card min-w-0 p-6 sm:p-8">
                    <p class="cv-eyebrow">Histórico</p>
                    <h2 class="mt-2 font-display text-xl font-semibold text-ink">Experiência</h2>
                    <ul class="mt-5 space-y-4">
                        @foreach ($candidate->experiences as $experience)
                            <li class="rounded-md border border-line/10 bg-paper p-4">
                                <p class="break-words font-semibold text-ink">{{ $experience->role ?? 'Experiência' }}</p>
                                <p class="mt-1 break-words text-sm text-ink-muted">{{ $experience->company }}</p>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif

            @if ($candidate->portfolioProjects->isNotEmpty())
                <section class="cv-card min-w-0 p-6 sm:p-8 lg:col-span-2">
                    <p class="cv-eyebrow">Trabalhos</p>
                    <h2 class="mt-2 font-display text-xl font-semibold text-ink">Portfólio</h2>
                    <ul class="mt-5 grid gap-4 sm:grid-cols-2">
                        @foreach ($candidate->portfolioProjects as $project)
                            <li class="min-w-0 rounded-md border border-line/10 bg-paper p-4">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <p class="break-words font-semibold text-ink">{{ $project->title }}</p>
                                    @if ($project->url && Str::startsWith($project->url, ['http://', 'https://']))
                                        <a class="cv-link text-xs" href="{{ $project->url }}" target="_blank" rel="noopener noreferrer">Ver projeto <span aria-hidden="true">&nearr;</span></a>
                                    @endif
                                </div>
                                @if ($project->description)
                                    <p class="mt-2 break-words text-sm text-ink-muted">{{ $project->description }}</p>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif
        </div>
    </div>
</x-app-layout>
