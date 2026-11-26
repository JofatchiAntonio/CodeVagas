<x-app-layout>
    <x-slot name="header">
        <a class="text-sm font-semibold text-accent hover:underline" href="{{ route('learning.index') }}">&larr; Formação</a>
        <h2 class="mt-3 font-display text-3xl font-semibold tracking-tight text-ink">Competências recomendadas</h2>
    </x-slot>

    <div class="cv-container pt-10">
        <p class="text-sm leading-7 text-ink-muted">
            Sugestões baseadas nas competências pedidas pelas vagas visíveis. A IA apenas ajuda na descoberta
            de oportunidades e formação — nunca decide candidaturas nem contratações.
        </p>

        @if($skills->isEmpty())
            <div class="cv-card mt-6 border-dashed p-8 text-center text-sm text-ink-muted">
                Não há sugestões neste momento. Atualize o seu perfil com as suas competências atuais.
            </div>
        @else
            <div class="mt-6 grid gap-5 sm:grid-cols-2">
                @foreach($skills as $skill)
                    <article class="cv-card p-6">
                        <h3 class="font-display text-xl font-semibold text-ink">{{ $skill['name'] }}</h3>
                        <p class="mt-1 text-xs text-ink-muted">Pedida em {{ $skill['demand'] }} vagas</p>
                        @if($skill['courses']->isNotEmpty())
                            <ul class="mt-4 space-y-2 text-sm">
                                @foreach($skill['courses'] as $course)
                                    <li>
                                        <a class="font-semibold text-accent hover:underline" href="{{ route('learning.courses.show', $course) }}">{{ $course->title }}</a>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="mt-4 text-sm text-ink-muted">Ainda não existe um curso associado.</p>
                        @endif
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</x-app-layout>
