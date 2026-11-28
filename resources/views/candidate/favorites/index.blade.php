<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="cv-eyebrow">A sua shortlist</p>
            <h1 class="mt-3 font-display text-3xl font-semibold tracking-tight text-ink sm:text-4xl">Vagas favoritas</h1>
            <p class="mt-2 text-sm text-ink-muted">Oportunidades que guardou para analisar com calma.</p>
        </div>
    </x-slot>

    <div class="cv-container space-y-5 pt-10">
        @if (session('success'))
            <div role="status" class="cv-badge cv-badge-success px-4 py-3 text-sm">{{ session('success') }}</div>
        @endif

        @forelse ($jobs as $job)
            <article class="cv-card p-6">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <span class="cv-badge cv-badge-accent">{{ $job->company->company_name }}</span>
                        <h2 class="mt-3 font-display text-xl font-semibold text-ink">{{ $job->title }}</h2>
                        <p class="mt-2 text-sm text-ink-muted">{{ $job->location ?: $job->work_mode }}</p>
                    </div>
                    <form action="{{ route('candidate.favorites.destroy', $job) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="cv-btn cv-btn-ghost">Remover dos favoritos</button>
                    </form>
                </div>
            </article>
        @empty
            <div class="cv-card border-dashed px-6 py-16 text-center">
                <p class="cv-eyebrow">Sem favoritos</p>
                <h2 class="mt-4 font-display text-2xl font-semibold text-ink">Ainda não guardou nenhuma vaga</h2>
                <a href="{{ route('candidate.jobs.index') }}" class="cv-btn cv-btn-primary mt-7">Explorar vagas</a>
            </div>
        @endforelse

        {{ $jobs->links() }}
    </div>
</x-app-layout>
