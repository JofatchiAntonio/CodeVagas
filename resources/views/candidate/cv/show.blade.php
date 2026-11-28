<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="cv-eyebrow">O seu currículo</p>
            <h1 class="mt-3 font-display text-3xl font-semibold tracking-tight text-ink sm:text-4xl">Criar o meu CV</h1>
            <p class="mt-2 text-sm text-ink-muted">O documento é gerado a partir do teu perfil. Edita o perfil e vê o resultado em tempo real.</p>
        </div>
    </x-slot>

    <div class="cv-container space-y-8 pt-10">
        <section class="cv-card p-6 sm:p-8">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="font-display text-2xl font-semibold text-ink">Completude do CV</h2>
                    <p class="mt-1 text-sm text-ink-muted">{{ $checklist['percentage'] }}% das secções principais preenchidas.</p>
                </div>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('candidate.profile.edit') }}" class="cv-btn cv-btn-ghost">Editar perfil</a>
                    <a href="{{ route('candidate.cv.print') }}" target="_blank" rel="noopener noreferrer" class="cv-btn cv-btn-primary">Guardar como PDF</a>
                </div>
            </div>

            <div class="mt-6 h-1.5 w-full overflow-hidden rounded-full bg-ink/10" role="progressbar" aria-valuenow="{{ $checklist['percentage'] }}" aria-valuemin="0" aria-valuemax="100">
                <div class="h-full bg-accent" style="width: {{ $checklist['percentage'] }}%"></div>
            </div>

            <ul class="mt-6 grid gap-3 sm:grid-cols-2">
                @foreach ($checklist['items'] as $item)
                    <li>
                        <a href="{{ route('candidate.profile.edit').'#'.$item['anchor'] }}" class="flex items-center gap-3 text-sm">
                            <span class="cv-badge {{ $item['complete'] ? 'cv-badge-success' : 'cv-badge-warning' }}">
                                {{ $item['complete'] ? '✓' : '!' }}
                            </span>
                            <span class="{{ $item['complete'] ? 'text-ink' : 'text-ink-muted' }}">{{ $item['label'] }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </section>

        <section class="cv-card overflow-hidden">
            <div class="border-b border-line/10 bg-ink/5 px-6 py-3 text-xs font-semibold uppercase tracking-[0.18em] text-ink-muted">
                Pré-visualização
            </div>
            @include('candidate.cv.partials.document')
        </section>

        <p class="text-xs text-ink-muted">
            Para guardar em PDF, abre a vista de impressão e escolhe “Guardar como PDF” no diálogo do navegador.
        </p>
    </div>
</x-app-layout>
