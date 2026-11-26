<x-app-layout>
    <x-slot name="header">
        <a class="text-sm font-semibold text-accent hover:underline" href="{{ route('learning.index') }}">&larr; Formação</a>
        <h2 class="mt-3 font-display text-3xl font-semibold tracking-tight text-ink">{{ $course->title }}</h2>
    </x-slot>

    <div class="cv-container pt-10 space-y-8">
        <article class="cv-card p-6 sm:p-8">
            @if($thumbnailUrl = $course->youtubeThumbnailUrl())
                <img class="mb-6 aspect-video w-full rounded-lg object-cover" src="{{ $thumbnailUrl }}" alt="" loading="lazy">
            @endif
            <div class="flex flex-wrap gap-2">
                <span class="cv-badge cv-badge-neutral">{{ ucfirst(str_replace('_', ' ', $course->level ?: 'geral')) }}</span>
                @if($course->provider)<span class="cv-badge cv-badge-accent">{{ $course->provider }}</span>@endif
                @if($course->duration_hours)<span class="cv-badge cv-badge-success">{{ $course->duration_hours }}h</span>@endif
            </div>
            <p class="mt-5 whitespace-pre-line text-sm leading-7 text-ink-muted">{{ $course->description }}</p>
        </article>

        <section>
            <h3 class="font-display text-2xl font-semibold text-ink">Materiais</h3>
            @if($course->materials->isEmpty())
                <p class="mt-3 text-sm text-ink-muted">Sem materiais disponíveis.</p>
            @else
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    @foreach($course->materials as $material)
                        <a class="cv-card cv-card-hover block p-5" href="{{ route('learning.materials.show', $material) }}">
                            <span class="cv-badge cv-badge-neutral">{{ ucfirst($material->type) }}</span>
                            <h4 class="mt-3 font-semibold text-ink">{{ $material->title }}</h4>
                            @if($material->description)<p class="mt-1 text-sm text-ink-muted">{{ Str::limit($material->description, 100) }}</p>@endif
                        </a>
                    @endforeach
                </div>
            @endif
        </section>

        <section>
            <h3 class="font-display text-2xl font-semibold text-ink">Questionários</h3>
            @if($course->quizzes->isEmpty())
                <p class="mt-3 text-sm text-ink-muted">Sem questionários disponíveis.</p>
            @else
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    @foreach($course->quizzes as $quiz)
                        <a class="cv-card cv-card-hover block p-5" href="{{ route('learning.quizzes.show', $quiz) }}">
                            <h4 class="font-semibold text-ink">{{ $quiz->title }}</h4>
                            @if($quiz->description)<p class="mt-1 text-sm text-ink-muted">{{ Str::limit($quiz->description, 100) }}</p>@endif
                            <p class="mt-3 text-xs text-ink-muted">Nota mínima: {{ $quiz->passing_score }}%</p>
                        </a>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
