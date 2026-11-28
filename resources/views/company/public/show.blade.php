<x-guest-layout>
    <div class="cv-container py-14">
        <div class="cv-card p-8 sm:p-12">
            <p class="cv-eyebrow">Página institucional</p>
            <div class="mt-4 flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="font-display text-4xl font-semibold tracking-tight text-ink">{{ $company->company_name }}</h1>
                    @if ($company->tagline)
                        <p class="mt-2 text-lg text-ink-muted">{{ $company->tagline }}</p>
                    @endif
                </div>
                <span class="cv-badge cv-badge-success">Empresa verificada</span>
            </div>

            @if ($company->description)
                <p class="mt-8 max-w-3xl text-sm leading-7 text-ink-muted">{{ $company->description }}</p>
            @endif

            <dl class="mt-8 grid gap-4 border-t border-line/10 pt-6 text-sm sm:grid-cols-3">
                @if ($company->sector)<div><dt class="text-xs uppercase tracking-widest text-ink-muted">Setor</dt><dd class="mt-1 font-semibold text-ink">{{ $company->sector }}</dd></div>@endif
                @if ($company->headquarters)<div><dt class="text-xs uppercase tracking-widest text-ink-muted">Sede</dt><dd class="mt-1 font-semibold text-ink">{{ $company->headquarters }}</dd></div>@endif
                @if ($company->founded_year)<div><dt class="text-xs uppercase tracking-widest text-ink-muted">Fundação</dt><dd class="mt-1 font-semibold text-ink">{{ $company->founded_year }}</dd></div>@endif
            </dl>

            @if ($company->website && \Illuminate\Support\Str::startsWith($company->website, ['http://', 'https://']))
                <a href="{{ $company->website }}" target="_blank" rel="noopener noreferrer" class="mt-6 inline-block text-sm font-semibold text-accent">Visitar site &nearr;</a>
            @endif
        </div>

        <section class="mt-10">
            <h2 class="font-display text-2xl font-semibold text-ink">Vagas abertas</h2>
            <div class="mt-5 grid gap-4">
                @forelse ($jobs as $job)
                    <div class="cv-card p-6">
                        <h3 class="font-display text-xl font-semibold text-ink">{{ $job->title }}</h3>
                        <p class="mt-2 text-sm text-ink-muted">{{ $job->location ?: $job->work_mode }}</p>
                    </div>
                @empty
                    <p class="text-sm text-ink-muted">Esta empresa ainda não tem vagas abertas.</p>
                @endforelse
            </div>
        </section>
    </div>
</x-guest-layout>
