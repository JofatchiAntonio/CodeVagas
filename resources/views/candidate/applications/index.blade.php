<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="cv-eyebrow">Acompanhe seu progresso</p>
                <h1 class="mt-3 font-display text-3xl font-semibold tracking-tight text-ink sm:text-4xl">Minhas candidaturas</h1>
                <p class="mt-2 text-sm text-ink-muted">Veja o andamento das oportunidades que despertaram seu interesse.</p>
            </div>
            <a href="{{ route('candidate.jobs.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-accent transition hover:text-accent-strong">
                <span aria-hidden="true">&larr;</span>
                Explorar vagas
            </a>
        </div>
    </x-slot>

    <div class="cv-container pt-10">
        <div class="grid grid-cols-1 gap-5">
            @forelse ($applications as $application)
                @php
                    [$statusLabel, $statusClasses] = match ($application->status) {
                        'approved' => ['Aprovada', 'cv-badge-success'],
                        'rejected' => ['Não selecionada', 'cv-badge-danger'],
                        default => ['Em andamento', 'cv-badge-warning'],
                    };
                @endphp

                <article class="cv-card p-6 sm:p-8">
                    <div class="flex flex-col gap-5 sm:flex-row sm:items-start sm:justify-between">
                        <div class="min-w-0">
                            <span class="cv-badge cv-badge-accent">{{ $application->job?->company?->company_name ?? 'Empresa' }}</span>
                            <h2 class="mt-4 font-display text-2xl font-semibold text-ink">
                                {{ $application->job?->title ?? 'Vaga indisponível' }}
                            </h2>
                            <p class="mt-2 text-sm text-ink-muted">
                                Etapa atual: {{ $application->stage?->name ?? 'Aguardando atualização' }}
                            </p>
                        </div>

                        <div class="flex shrink-0 flex-col items-start gap-3 sm:items-end">
                            <span class="cv-badge {{ $statusClasses }}">{{ $statusLabel }}</span>
                            <p class="text-sm text-ink-muted">
                                Compatibilidade:
                                <span class="font-display text-lg font-semibold text-ink">{{ number_format((float) $application->match_percentage, 0) }}%</span>
                            </p>
                        </div>
                    </div>
                </article>
            @empty
                <div class="cv-card border-dashed px-6 py-16 text-center">
                    <p class="cv-eyebrow">Sem candidaturas</p>
                    <h2 class="mt-4 font-display text-2xl font-semibold text-ink">Você ainda não se candidatou a nenhuma vaga</h2>
                    <p class="mx-auto mt-2 max-w-md text-sm text-ink-muted">Explore as oportunidades disponíveis e acompanhe suas candidaturas por aqui.</p>
                    <a href="{{ route('candidate.jobs.index') }}" class="cv-btn cv-btn-primary mt-7">Explorar vagas</a>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
