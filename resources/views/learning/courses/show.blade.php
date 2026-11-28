<x-app-layout>
    <x-slot name="header">
        <a class="cv-link text-sm" href="{{ route('learning.index') }}">&larr; Formação</a>
        <h2 class="mt-3 font-display text-3xl font-semibold tracking-tight text-ink">{{ $course->title }}</h2>
    </x-slot>

    <div class="cv-container pt-10 space-y-8">
        @php($firstVideo = $course->firstVideoMaterial())

        <article class="cv-card overflow-hidden p-6 sm:p-8">
            @if($thumbnailUrl = $course->youtubeThumbnailUrl())
                <a class="group relative mb-6 block aspect-video overflow-hidden rounded-lg bg-black"
                   href="{{ $firstVideo ? route('learning.materials.show', $firstVideo) : '#materiais' }}"
                   aria-label="{{ $firstVideo ? 'Ver vídeo: '.$firstVideo->title : 'Ver materiais do curso' }}">
                    <img class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.03]"
                         src="{{ $thumbnailUrl }}" alt="" loading="lazy">
                    <span class="absolute inset-0 grid place-items-center rounded-lg bg-ink/20 transition group-hover:bg-ink/30">
                        <span class="grid h-14 w-14 place-items-center rounded-full bg-white/95 text-accent shadow-lg">
                            <svg class="ml-0.5 h-6 w-6" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path d="M6.3 3.3a1 1 0 0 1 1.5-.87l9 5.7a1 1 0 0 1 0 1.74l-9 5.7a1 1 0 0 1-1.5-.87V3.3Z" />
                            </svg>
                        </span>
                    </span>
                </a>
            @endif
            <div class="flex flex-wrap gap-2">
                <span class="cv-badge cv-badge-neutral">{{ ucfirst(str_replace('_', ' ', $course->level ?: 'geral')) }}</span>
                @if($course->provider)<span class="cv-badge cv-badge-accent">{{ $course->provider }}</span>@endif
                @if($course->duration_hours)<span class="cv-badge cv-badge-success">{{ $course->duration_hours }}h</span>@endif
            </div>
            <p class="mt-5 whitespace-pre-line text-sm leading-7 text-ink-muted">{{ $course->description }}</p>
        </article>

        <section id="materiais">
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
