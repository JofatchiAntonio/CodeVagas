<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="cv-eyebrow">Painel da empresa</p>
                <h1 class="mt-3 font-display text-3xl font-semibold tracking-tight text-ink sm:text-4xl">Visão geral</h1>
                <p class="mt-2 text-sm text-ink-muted">Acompanhe vagas, candidaturas, entrevistas e mensagens num só lugar.</p>
            </div>
            <a href="{{ route('company.jobs.create') }}" class="cv-btn cv-btn-primary">Publicar vaga</a>
        </div>
    </x-slot>

    <div class="cv-container space-y-8 pt-10">
        @if (session('success'))
            <div role="status" class="cv-badge cv-badge-success px-4 py-3 text-sm">{{ session('success') }}</div>
        @endif

        <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([
                ['Vagas ativas', $stats['open_jobs'], 'cv-badge-success'],
                ['Candidaturas', $stats['applications'], 'cv-badge-accent'],
                ['Novas (7 dias)', $stats['new_applications'], 'cv-badge-warning'],
                ['Entrevistas por realizar', $stats['interviews'], 'cv-badge-neutral'],
            ] as $card)
                <div class="cv-card p-6">
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-ink-muted">{{ $card[0] }}</p>
                    <p class="mt-3 font-display text-4xl font-semibold text-ink">{{ $card[1] }}</p>
                </div>
            @endforeach
        </section>

        <section class="cv-card p-6 sm:p-8">
            <h2 class="font-display text-2xl font-semibold text-ink">Atalhos</h2>
            <div class="mt-5 flex flex-wrap gap-3">
                <a href="{{ route('company.candidates.index') }}" class="cv-btn cv-btn-primary">Pesquisar candidatos</a>
                <a href="{{ route('company.messages.index') }}" class="cv-btn cv-btn-ghost">
                    Mensagens
                    @if ($stats['unread_messages'] > 0)
                        <span class="cv-badge cv-badge-accent">{{ $stats['unread_messages'] }}</span>
                    @endif
                </a>
                <a href="{{ route('company.interviews.all') }}" class="cv-btn cv-btn-ghost">Entrevistas</a>
                <a href="{{ route('company.jobs.index') }}" class="cv-btn cv-btn-ghost">Minhas vagas</a>
                <a href="{{ route('company.profile.edit') }}" class="cv-btn cv-btn-quiet">Dados da empresa</a>
            </div>
            <p class="mt-4 text-xs text-ink-muted">
                {{ $stats['jobs'] }} vagas no total · {{ $stats['closed_jobs'] }} encerradas ·
                {{ $stats['pending_moderation'] }} em moderação · {{ $stats['approved'] }} candidaturas aceites ·
                {{ $stats['rejected'] }} rejeitadas.
            </p>
        </section>

        <div class="grid gap-8 lg:grid-cols-2">
            <section class="cv-card p-6 sm:p-8">
                <h2 class="font-display text-2xl font-semibold text-ink">Candidaturas recentes</h2>
                <div class="mt-5 space-y-4">
                    @forelse ($recentApplications as $application)
                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line/10 pb-4 last:border-0 last:pb-0">
                            <div>
                                <a href="{{ route('company.candidates.show', $application->candidate) }}" class="font-semibold text-ink hover:text-accent">
                                    {{ $application->candidate->user->name }}
                                </a>
                                <p class="text-xs text-ink-muted">{{ $application->job->title }}</p>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="cv-badge cv-badge-neutral">{{ ucfirst(str_replace('_', ' ', $application->status)) }}</span>
                                <a href="{{ route('company.messages.show', $application) }}" class="cv-link text-sm">Mensagens</a>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-ink-muted">Ainda não recebeu candidaturas.</p>
                    @endforelse
                </div>
            </section>

            <section class="cv-card p-6 sm:p-8">
                <h2 class="font-display text-2xl font-semibold text-ink">Próximas entrevistas</h2>
                <div class="mt-5 space-y-4">
                    @forelse ($upcomingInterviews as $interview)
                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line/10 pb-4 last:border-0 last:pb-0">
                            <div>
                                <p class="font-semibold text-ink">{{ $interview->application->candidate->user->name }}</p>
                                <p class="text-xs text-ink-muted">{{ $interview->scheduled_at?->format('d/m/Y H:i') }} · {{ $interview->job->title }}</p>
                            </div>
                            <a href="{{ route('company.jobs.interviews.index', [$interview->job, $interview->application]) }}" class="cv-link text-sm">Gerir</a>
                        </div>
                    @empty
                        <p class="text-sm text-ink-muted">Não existem entrevistas agendadas.</p>
                    @endforelse
                </div>
            </section>
        </div>

        @if ($jobs->isNotEmpty())
            <section class="cv-card p-6 sm:p-8">
                <h2 class="font-display text-2xl font-semibold text-ink">Candidaturas por vaga</h2>
                <div class="mt-6 space-y-5">
                    @foreach ($jobs as $job)
                        @php
                            $maximum = max(1, $jobs->max('applications_count'));
                            $width = (int) round(($job->applications_count / $maximum) * 100);
                        @endphp
                        <div>
                            <div class="flex flex-wrap items-baseline justify-between gap-3 text-sm">
                                <a href="{{ route('company.jobs.show', $job) }}" class="font-semibold text-ink hover:text-accent">{{ $job->title }}</a>
                                <span class="text-ink-muted">{{ $job->applications_count }} {{ $job->applications_count === 1 ? 'candidatura' : 'candidaturas' }}</span>
                            </div>
                            <div class="mt-2 h-2 w-full overflow-hidden rounded-full bg-ink/10">
                                <div class="h-full bg-accent" style="width: {{ $width }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-app-layout>
