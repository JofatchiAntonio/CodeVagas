<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <a href="{{ route('company.jobs.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-accent transition hover:text-accent-strong">
                    <span aria-hidden="true">&larr;</span>
                    Minhas vagas
                </a>
                <h1 class="mt-3 font-display text-3xl font-semibold tracking-tight text-ink sm:text-4xl">{{ $job->title }}</h1>
                <p class="mt-2 text-sm text-ink-muted">Candidatos ordenados pela compatibilidade com o currículo enviado.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <span class="cv-badge {{ $job->status === 'open' ? 'cv-badge-success' : 'cv-badge-neutral' }}">
                    {{ $job->status === 'open' ? 'Aberta' : 'Encerrada' }}
                </span>
                <span class="cv-badge cv-badge-accent">
                    @switch($job->work_mode)
                        @case('on_site') Presencial @break
                        @case('hybrid') Híbrido @break
                        @default Remoto
                    @endswitch
                </span>
                @if ($job->location)
                    <span class="cv-badge cv-badge-neutral">{{ $job->location }}</span>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="cv-container space-y-8 pt-10">
        @if (session('success'))
            <div role="status" class="cv-badge cv-badge-success px-4 py-3 text-sm">
                {{ session('success') }}
            </div>
        @endif

        <section class="cv-card p-6 sm:p-8">
            <p class="cv-eyebrow">Detalhes da vaga</p>
            <p class="mt-4 text-sm leading-6 text-ink-muted">{{ $job->description }}</p>

            <div class="mt-5 border-t border-line pt-5">
                <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-ink-muted">Requisitos</p>
                <p class="mt-2 text-sm leading-6 text-ink-muted">{{ $job->requirements }}</p>
            </div>

            @if (! empty($job->keywordList()))
                <div class="mt-5 border-t border-line pt-5">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-ink-muted">Palavras-chave</p>
                    <div class="mt-3 flex flex-wrap gap-2">
                        @foreach ($job->keywordList() as $keyword)
                            <span class="cv-badge cv-badge-accent">{{ $keyword }}</span>
                        @endforeach
                    </div>
                </div>
            @endif
        </section>

        <section>
            <div class="mb-5 flex items-center justify-between">
                <h2 class="font-display text-2xl font-semibold text-ink">Candidatos</h2>
                <span class="text-sm text-ink-muted">
                    {{ $applications->count() }} {{ $applications->count() === 1 ? 'candidatura' : 'candidaturas' }}
                </span>
            </div>

            <div class="grid grid-cols-1 gap-5">
                @forelse ($applications as $application)
                    @php
                        $candidate = $application->candidate;
                        $match = (float) $application->match_percentage;
                        $matchBar = match (true) {
                            $match >= 70 => 'bg-emerald-500',
                            $match >= 40 => 'bg-amber-500',
                            default => 'bg-rose-500',
                        };
                        [$statusLabel, $statusClasses] = match ($application->status) {
                            'approved' => ['Aprovada', 'cv-badge-success'],
                            'rejected' => ['Não selecionada', 'cv-badge-danger'],
                            default => ['Em andamento', 'cv-badge-warning'],
                        };
                    @endphp

                    <article class="cv-card p-6 sm:p-8">
                        <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                            <div class="min-w-0 flex-1">
                                <h3 class="font-display text-xl font-semibold text-ink">
                                    {{ $candidate?->user?->name ?? 'Candidato' }}
                                </h3>
                                @if ($candidate?->headline)
                                    <p class="mt-1 text-sm text-ink-muted">{{ $candidate->headline }}</p>
                                @endif
                                <div class="mt-3 flex flex-wrap items-center gap-2">
                                    <span class="cv-badge {{ $statusClasses }}">{{ $statusLabel }}</span>
                                    <span class="cv-badge cv-badge-neutral">
                                        Etapa: {{ $application->stage?->name ?? 'Aguardando atualização' }}
                                    </span>
                                    @if ($candidate?->resume_path)
                                        <a href="{{ Storage::disk('public')->url($candidate->resume_path) }}" target="_blank" rel="noopener" class="cv-badge cv-badge-accent transition hover:border-accent">
                                            Ver currículo
                                            <span aria-hidden="true">&nearr;</span>
                                        </a>
                                    @else
                                        <span class="cv-badge cv-badge-neutral">Sem currículo</span>
                                    @endif
                                </div>
                            </div>

                            <div class="flex shrink-0 flex-col items-center gap-1 rounded-md border border-line bg-ink/5 px-6 py-4">
                                <span class="font-display text-3xl font-semibold leading-none text-ink">{{ number_format($match, 0) }}%</span>
                                <span class="text-[10px] font-semibold uppercase tracking-[0.18em] text-ink-muted">Compatibilidade</span>
                            </div>
                        </div>

                        <div class="mt-5 h-1.5 w-full overflow-hidden rounded-sm bg-ink/10">
                            <div class="h-full rounded-sm {{ $matchBar }}" style="width: {{ max(0, min(100, $match)) }}%"></div>
                        </div>
                    </article>
                @empty
                    <div class="cv-card border-dashed px-6 py-16 text-center">
                        <p class="cv-eyebrow">Sem candidaturas</p>
                        <h2 class="mt-4 font-display text-2xl font-semibold text-ink">Ainda não há candidaturas</h2>
                        <p class="mx-auto mt-2 max-w-md text-sm text-ink-muted">Assim que alguém se candidatar, a compatibilidade com o currículo aparece aqui.</p>
                    </div>
                @endforelse
            </div>
        </section>
    </div>
</x-app-layout>
