<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="cv-eyebrow">Descoberta transparente</p>
            <h1 class="mt-3 font-display text-3xl font-semibold tracking-tight text-ink sm:text-4xl">Recomendações de emprego</h1>
            <p class="mt-2 max-w-3xl text-sm leading-6 text-ink-muted">
                Sugestões baseadas apenas em critérios da vaga: competências e palavras-chave. O sistema não decide contratações nem usa dados pessoais protegidos.
            </p>
        </div>
    </x-slot>

    <div class="cv-container space-y-8 pt-10">
        <section>
            <h2 class="font-display text-2xl font-semibold text-ink">Vagas sugeridas</h2>
            <div class="mt-5 grid gap-5">
                @forelse ($recommendations as $item)
                    @php $job = $item['job']; $match = $item['match']; @endphp
                    <article class="cv-card p-6">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                            <div>
                                <span class="cv-badge cv-badge-accent">{{ $job->company->company_name }}</span>
                                <h3 class="mt-3 font-display text-xl font-semibold text-ink">{{ $job->title }}</h3>
                                <p class="mt-2 text-sm text-ink-muted">{{ $match['message'] }}</p>
                                @if ($match['matched'])
                                    <p class="mt-2 text-xs text-ink-muted">Critérios encontrados: {{ implode(', ', $match['matched']) }}</p>
                                @endif
                                @if ($match['missing'])
                                    <p class="mt-1 text-xs text-ink-muted">Por desenvolver: {{ implode(', ', $match['missing']) }}</p>
                                @endif
                            </div>
                            <span class="font-display text-3xl font-semibold text-ink">{{ number_format($match['score'], 0) }}%</span>
                        </div>
                    </article>
                @empty
                    <div class="cv-card border-dashed px-6 py-12 text-center">
                        <p class="text-sm text-ink-muted">Ainda não há vagas com critérios suficientes para gerar sugestões.</p>
                    </div>
                @endforelse
            </div>
        </section>

        <section class="cv-card p-6 sm:p-8">
            <h2 class="font-display text-2xl font-semibold text-ink">Competências a desenvolver</h2>
            <p class="mt-2 text-sm text-ink-muted">Baseado na procura atual das vagas visíveis.</p>
            <div class="mt-5 flex flex-wrap gap-2">
                @forelse ($skillsToDevelop as $skill)
                    <span class="cv-badge cv-badge-neutral">{{ $skill['name'] }} · {{ $skill['demand'] }} vaga(s)</span>
                @empty
                    <p class="text-sm text-ink-muted">Não há sugestões de competências neste momento.</p>
                @endforelse
            </div>
            <a href="{{ route('learning.recommendations') }}" class="mt-6 inline-block text-sm font-semibold text-accent hover:text-accent-strong">Ver cursos sugeridos &rarr;</a>
        </section>
    </div>
</x-app-layout>
