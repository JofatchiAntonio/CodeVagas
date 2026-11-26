<x-app-layout>
    <x-slot name="header">
        <a class="text-sm font-semibold text-accent hover:underline" href="{{ route('learning.index') }}">&larr; Formação</a>
        <h2 class="mt-3 font-display text-3xl font-semibold tracking-tight text-ink">Estágios disponíveis</h2>
    </x-slot>

    <div class="cv-container pt-10">
        @if($jobs->isEmpty())
            <div class="cv-card border-dashed p-8 text-center text-sm text-ink-muted">Não existem estágios publicados neste momento.</div>
        @else
            <div class="grid gap-5 sm:grid-cols-2">
                @foreach($jobs as $job)
                    <article class="cv-card p-6">
                        <span class="cv-badge cv-badge-accent">{{ $job->company->company_name }}</span>
                        <h3 class="mt-3 font-display text-xl font-semibold text-ink">{{ $job->title }}</h3>
                        <p class="mt-2 text-sm text-ink-muted">{{ $job->location }}</p>
                        @if($job->skills->isNotEmpty())
                            <div class="mt-3 flex flex-wrap gap-2">
                                @foreach($job->skills as $skill)
                                    <span class="cv-badge cv-badge-neutral">{{ $skill->name }}</span>
                                @endforeach
                            </div>
                        @endif
                        <a class="mt-4 inline-block text-sm font-semibold text-accent hover:underline" href="{{ route('candidate.jobs.index', ['q' => $job->title]) }}">Ver vaga &rarr;</a>
                    </article>
                @endforeach
            </div>
            <div class="mt-8">{{ $jobs->links() }}</div>
        @endif
    </div>
</x-app-layout>
