<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="cv-eyebrow">O próximo passo da sua carreira</p>
                <h1 class="mt-3 font-display text-3xl font-semibold tracking-tight text-ink sm:text-4xl">Vagas disponíveis</h1>
                <p class="mt-2 text-sm text-ink-muted">Encontre oportunidades alinhadas às suas competências.</p>
            </div>
            <div class="flex flex-wrap items-center gap-4 text-sm font-semibold text-accent">
                <a href="{{ route('candidate.favorites.index') }}">Favoritos</a>
                <a href="{{ route('candidate.recommendations.index') }}">Recomendações</a>
                <a href="{{ route('candidate.applications.my') }}">Ver minhas candidaturas &rarr;</a>
            </div>
        </div>
    </x-slot>

    <div class="cv-container pt-10">
        @if (session('success'))
            <div role="status" class="cv-badge cv-badge-success mb-6 px-4 py-3 text-sm">{{ session('success') }}</div>
        @endif

        <form method="GET" action="{{ route('candidate.jobs.index') }}" class="cv-card mb-8 grid gap-3 p-5 sm:grid-cols-2 lg:grid-cols-5">
            <x-text-input name="q" :value="request('q')" placeholder="Título, competência ou palavra-chave" />
            <select name="work_mode" class="cv-input" aria-label="Modalidade">
                <option value="">Todas as modalidades</option>
                @foreach (['remote' => 'Remoto', 'on_site' => 'Presencial', 'hybrid' => 'Híbrido'] as $value => $label)
                    <option value="{{ $value }}" @selected(request('work_mode') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <select name="experience_level" class="cv-input" aria-label="Nível de experiência">
                <option value="">Todos os níveis</option>
                @foreach (['internship' => 'Estágio', 'junior' => 'Júnior', 'mid' => 'Médio', 'senior' => 'Sénior', 'lead' => 'Liderança'] as $value => $label)
                    <option value="{{ $value }}" @selected(request('experience_level') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <x-text-input name="location" :value="request('location')" placeholder="Localização" />
            <x-primary-button>Pesquisar</x-primary-button>
        </form>

        <div class="grid grid-cols-1 gap-5">
            @forelse ($jobs as $job)
                @php
                    $alreadyApplied = in_array($job->id, $appliedJobIds);
                    $isFavorite = in_array($job->id, $favoriteJobIds);
                    $salary = $job->salary_min !== null
                        ? number_format((float) $job->salary_min, 2, ',', '.').' - '.number_format((float) $job->salary_max, 2, ',', '.').' '.$job->salary_currency
                        : null;
                @endphp
                <article class="cv-card cv-card-hover p-6 sm:p-8">
                    <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="cv-badge cv-badge-accent">{{ $job->company->company_name }}</span>
                                <span class="cv-badge cv-badge-neutral">{{ ucfirst(str_replace('_', ' ', $job->experience_level)) }}</span>
                                @if ($salary)
                                    <span class="cv-badge cv-badge-success">{{ $salary }}</span>
                                @endif
                            </div>
                            <h2 class="mt-4 font-display text-2xl font-semibold leading-snug text-ink">{{ $job->title }}</h2>
                            <p class="mt-3 max-w-3xl text-sm leading-6 text-ink-muted">{{ Str::limit($job->description, 180) }}</p>

                            @if ($job->skills->isNotEmpty())
                                <div class="mt-4 flex flex-wrap gap-2">
                                    @foreach ($job->skills as $skill)
                                        <span class="cv-badge cv-badge-neutral">{{ $skill->name }}</span>
                                    @endforeach
                                </div>
                            @endif

                            <div class="mt-5 flex flex-wrap gap-3 text-xs">
                                <form action="{{ route($isFavorite ? 'candidate.favorites.destroy' : 'candidate.favorites.store', $job) }}" method="POST">
                                    @csrf
                                    @if ($isFavorite)
                                        @method('DELETE')
                                    @endif
                                    <button type="submit" class="font-semibold text-accent hover:underline">{{ $isFavorite ? 'Remover dos favoritos' : 'Guardar nos favoritos' }}</button>
                                </form>
                                <form action="{{ route('candidate.jobs.report', $job) }}" method="POST">
                                    @csrf
                                    <select name="reason" class="cv-input inline-block w-auto py-1 text-xs" aria-label="Motivo da denúncia">
                                        <option value="suspicious">Denunciar vaga</option>
                                        <option value="discriminatory">Conteúdo discriminatório</option>
                                        <option value="fraud">Possível fraude</option>
                                        <option value="expired">Vaga expirada</option>
                                    </select>
                                    <button type="submit" class="font-semibold text-ink-muted hover:underline">Enviar</button>
                                </form>
                            </div>
                        </div>

                        <div class="flex shrink-0 flex-col gap-4 border-t border-line pt-5 lg:w-72 lg:border-l lg:border-t-0 lg:pl-6 lg:pt-0">
                            @if ($alreadyApplied)
                                <span class="cv-badge cv-badge-success justify-center px-4 py-3 text-sm">Candidatura enviada</span>
                            @else
                                <form action="{{ route('candidate.jobs.apply', $job->id) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                                    @csrf
                                    <div>
                                        <label for="resume-{{ $job->id }}" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-[0.12em] text-ink-muted">Currículo (PDF ou DOCX)</label>
                                        <input id="resume-{{ $job->id }}" type="file" name="resume" accept=".pdf,.docx" class="block w-full text-xs text-ink-muted file:mr-3 file:rounded-sm file:border file:border-line file:bg-surface file:px-3 file:py-2 file:text-xs file:font-semibold file:text-ink hover:file:border-ink/40" required>
                                    </div>
                                    <x-primary-button class="w-full">Candidatar-se <span aria-hidden="true">&rarr;</span></x-primary-button>
                                </form>
                            @endif
                        </div>
                    </div>
                </article>
            @empty
                <div class="cv-card border-dashed px-6 py-16 text-center">
                    <p class="cv-eyebrow">Sem vagas</p>
                    <h2 class="mt-4 font-display text-2xl font-semibold text-ink">Não encontrámos vagas com estes filtros</h2>
                    <p class="mx-auto mt-2 max-w-md text-sm text-ink-muted">Experimente outros termos ou volte em breve para descobrir novas oportunidades.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-8">{{ $jobs->links() }}</div>
    </div>
</x-app-layout>
