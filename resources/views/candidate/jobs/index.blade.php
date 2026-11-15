<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="cv-eyebrow">O próximo passo da sua carreira</p>
                <h1 class="mt-3 font-display text-3xl font-semibold tracking-tight text-ink sm:text-4xl">Vagas disponíveis</h1>
                <p class="mt-2 text-sm text-ink-muted">Encontre oportunidades alinhadas às suas competências.</p>
            </div>
            <a href="{{ route('candidate.applications.my') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-accent transition hover:text-accent-strong">
                Ver minhas candidaturas
                <span aria-hidden="true">&rarr;</span>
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
                <article class="cv-card cv-card-hover p-6 sm:p-8">
                    <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                        <div class="min-w-0 flex-1">
                            <span class="cv-badge cv-badge-accent">{{ $job->company->company_name }}</span>
                            <h2 class="mt-4 font-display text-2xl font-semibold leading-snug text-ink">{{ $job->title }}</h2>
                            <p class="mt-3 max-w-3xl text-sm leading-6 text-ink-muted">{{ Str::limit($job->description, 180) }}</p>

                            @if ($job->skills->isNotEmpty())
                                <div class="mt-4 flex flex-wrap gap-2">
                                    @foreach ($job->skills as $skill)
                                        <span class="cv-badge cv-badge-neutral">{{ $skill->name }}</span>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        @php
                            $alreadyApplied = in_array($job->id, $appliedJobIds);
                        @endphp

                        <div class="flex shrink-0 flex-col gap-4 border-t border-line pt-5 lg:w-72 lg:border-l lg:border-t-0 lg:pl-6 lg:pt-0">
                            @if ($alreadyApplied)
                                <span class="cv-badge cv-badge-success justify-center px-4 py-3 text-sm">
                                    Candidatura enviada
                                </span>
                            @else
                                <form action="{{ route('candidate.jobs.apply', $job->id) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                                    @csrf
                                    <div>
                                        <label for="resume-{{ $job->id }}" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-[0.12em] text-ink-muted">Currículo (PDF ou DOCX)</label>
                                        <input id="resume-{{ $job->id }}" type="file" name="resume" accept=".pdf,.docx" class="block w-full text-xs text-ink-muted file:mr-3 file:rounded-sm file:border file:border-line file:bg-surface file:px-3 file:py-2 file:text-xs file:font-semibold file:text-ink hover:file:border-ink/40" required>
                                    </div>
                                    <x-primary-button class="w-full">
                                        Candidatar-se
                                        <span aria-hidden="true">&rarr;</span>
                                    </x-primary-button>
                                </form>
                            @endif
                        </div>
                    </div>
                </article>
            @empty
                <div class="cv-card border-dashed px-6 py-16 text-center">
                    <p class="cv-eyebrow">Sem vagas</p>
                    <h2 class="mt-4 font-display text-2xl font-semibold text-ink">Ainda não há vagas disponíveis</h2>
                    <p class="mx-auto mt-2 max-w-md text-sm text-ink-muted">Volte em breve para descobrir novas oportunidades.</p>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
