<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="cv-eyebrow">Recrutamento</p>
            <h1 class="mt-3 font-display text-3xl font-semibold tracking-tight text-ink sm:text-4xl">Pesquisar candidatos</h1>
            <p class="mt-2 text-sm text-ink-muted">Pesquisa entre os candidatos que se candidataram às suas vagas.</p>
        </div>
    </x-slot>

    <div class="cv-container space-y-8 pt-10">
        <section class="cv-card p-6 sm:p-8">
            <form action="{{ route('company.candidates.index') }}" method="GET" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <x-input-label for="q" value="Nome, e-mail, competência ou localização" />
                    <input id="q" name="q" type="search" value="{{ $filters['q'] }}" placeholder="Ex.: Laravel, Lisboa" class="cv-input" />
                </div>
                <div>
                    <x-input-label for="skill" value="Competência" />
                    <select id="skill" name="skill" class="cv-input">
                        <option value="">Todas</option>
                        @foreach ($skills as $skill)
                            <option value="{{ $skill->id }}" @selected($filters['skill'] === $skill->id)>{{ $skill->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="status" value="Estado da candidatura" />
                    <select id="status" name="status" class="cv-input">
                        <option value="">Todos</option>
                        @foreach (['in_progress' => 'Em análise', 'approved' => 'Aceite', 'rejected' => 'Rejeitado'] as $value => $label)
                            <option value="{{ $value }}" @selected($filters['status'] === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="job" value="Vaga" />
                    <select id="job" name="job" class="cv-input">
                        <option value="">Todas</option>
                        @foreach ($jobs as $job)
                            <option value="{{ $job->id }}" @selected($filters['job'] === $job->id)>{{ $job->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-end gap-3 sm:col-span-2 lg:col-span-4">
                    <x-primary-button>Pesquisar</x-primary-button>
                    <a href="{{ route('company.candidates.index') }}" class="cv-btn cv-btn-ghost">Limpar filtros</a>
                </div>
            </form>
        </section>

        <p class="text-sm text-ink-muted">{{ $candidates->total() }} {{ $candidates->total() === 1 ? 'resultado' : 'resultados' }}</p>

        <div class="grid gap-5 lg:grid-cols-2">
            @forelse ($candidates as $candidate)
                @php
                    $application = $candidate->applications->first();
                @endphp
                <article class="cv-card cv-card-hover p-6 sm:p-8">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                        <div class="min-w-0">
                            <a href="{{ route('company.candidates.show', $candidate) }}" class="font-display text-2xl font-semibold text-ink transition hover:text-accent">
                                {{ $candidate->user->name }}
                            </a>
                            @if ($candidate->headline)
                                <p class="mt-1 text-sm text-ink-muted">{{ $candidate->headline }}</p>
                            @endif
                            <p class="mt-2 text-xs text-ink-muted">{{ $candidate->user->email }}</p>
                            @if ($candidate->location)
                                <p class="text-xs text-ink-muted">{{ $candidate->location }}</p>
                            @endif
                        </div>
                        @if ($application)
                            <span class="cv-badge cv-badge-accent">{{ number_format($application->match_percentage ?? 0, 0) }}% compatível</span>
                        @endif
                    </div>

                    @if ($candidate->skills->isNotEmpty())
                        <ul class="cv-doc-tags mt-5">
                            @foreach ($candidate->skills as $skill)
                                <li>{{ $skill->name }}</li>
                            @endforeach
                        </ul>
                    @endif

                    @if ($application)
                        <p class="mt-5 text-xs text-ink-muted">Candidatura: {{ $application->job->title }}</p>
                    @endif

                    <div class="mt-5 flex flex-wrap gap-3">
                        <a href="{{ route('company.candidates.show', $candidate) }}" class="cv-btn cv-btn-ghost">Ver perfil</a>
                        @if ($application && isset($cvUrls[$application->id]))
                            <a href="{{ $cvUrls[$application->id] }}" target="_blank" rel="noopener noreferrer" class="cv-btn cv-btn-ghost">Ver CV</a>
                        @endif
                        @if ($application)
                            <a href="{{ route('company.messages.show', $application) }}" class="cv-btn cv-btn-primary">Enviar mensagem</a>
                        @endif
                    </div>
                </article>
            @empty
                <div class="cv-card border-dashed px-6 py-16 text-center lg:col-span-2">
                    <p class="cv-eyebrow">Sem resultados</p>
                    <h2 class="mt-4 font-display text-2xl font-semibold text-ink">Nenhum candidato encontrado</h2>
                    <p class="mx-auto mt-2 max-w-md text-sm text-ink-muted">Experimente outros termos ou remova os filtros.</p>
                </div>
            @endforelse
        </div>

        <div>{{ $candidates->links() }}</div>
    </div>
</x-app-layout>
