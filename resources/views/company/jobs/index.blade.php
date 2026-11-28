<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="cv-eyebrow">Encontre o próximo talento da sua equipa</p>
                <h1 class="mt-3 font-display text-3xl font-semibold tracking-tight text-ink sm:text-4xl">Minhas vagas</h1>
                <p class="mt-2 text-sm text-ink-muted">Gira as oportunidades publicadas e acompanhe as candidaturas recebidas.</p>
            </div>
            <a href="{{ route('company.jobs.create') }}" class="cv-btn cv-btn-primary">
                Publicar vaga
                <span aria-hidden="true">+</span>
            </a>
        </div>
    </x-slot>

    <div class="cv-container pt-10">
        @if (session('success'))
            <div role="status" class="cv-badge cv-badge-success mb-6 px-4 py-3 text-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 gap-5">
            @forelse ($jobs as $job)
                @php
                    [$statusLabel, $statusClasses] = $job->status === 'open'
                        ? ['Aberta', 'cv-badge-success']
                        : ['Encerrada', 'cv-badge-neutral'];
                    $applicationCount = $job->applications_count;
                @endphp

                <article class="cv-card cv-card-hover p-6 sm:p-8">
                    <div class="flex flex-col gap-5 sm:flex-row sm:items-start sm:justify-between">
                        <div class="min-w-0">
                            <span class="cv-badge {{ $statusClasses }}">{{ $statusLabel }}</span>
                            <h2 class="mt-4 font-display text-2xl font-semibold text-ink">
                                <a href="{{ route('company.jobs.show', $job) }}" class="transition hover:text-accent">{{ $job->title }}</a>
                            </h2>
                            <p class="mt-3 max-w-3xl text-sm leading-6 text-ink-muted">{{ Str::limit($job->description, 180) }}</p>
                            <p class="mt-4 text-sm text-ink-muted">
                                @switch($job->work_mode)
                                    @case('on_site')
                                        Presencial
                                        @break
                                    @case('hybrid')
                                        Híbrido
                                        @break
                                    @default
                                        Remoto
                                @endswitch
                                @if ($job->location)
                                    <span aria-hidden="true"> · </span>{{ $job->location }}
                                @endif
                            </p>
                        </div>

                        <div class="flex shrink-0 flex-col items-stretch gap-3">
                            <a href="{{ route('company.jobs.show', $job) }}" class="flex items-center gap-2 rounded-md border border-line/10 bg-ink/5 px-4 py-3 text-sm text-ink-muted transition hover:border-ink/30 hover:text-ink">
                                <span class="font-display text-lg font-semibold text-ink">{{ $applicationCount }}</span>
                                <span>{{ $applicationCount === 1 ? 'candidatura' : 'candidaturas' }}</span>
                                <span aria-hidden="true" class="ml-1">&rarr;</span>
                            </a>
                            @if ($job->status === 'open')
                                <form action="{{ route('company.jobs.close', $job) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="cv-btn cv-btn-quiet" onclick="return confirm('Encerrar esta vaga? As candidaturas permanecem consultáveis.')">Encerrar vaga</button>
                                </form>
                            @endif
                        </div>
                    </div>
                </article>
            @empty
                <div class="cv-card border-dashed px-6 py-16 text-center">
                    <p class="cv-eyebrow">Sem vagas</p>
                    <h2 class="mt-4 font-display text-2xl font-semibold text-ink">Ainda não publicou nenhuma vaga</h2>
                    <p class="mx-auto mt-2 max-w-md text-sm text-ink-muted">Publique uma oportunidade para começar a receber candidaturas.</p>
                    <a href="{{ route('company.jobs.create') }}" class="cv-btn cv-btn-primary mt-7">Publicar primeira vaga</a>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
