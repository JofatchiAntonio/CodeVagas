<x-app-layout>
    <x-slot name="header">
        <a class="text-sm font-semibold text-accent hover:underline" href="{{ route('learning.index') }}">&larr; Formação</a>
        <h2 class="mt-3 font-display text-3xl font-semibold tracking-tight text-ink">{{ $path->title }}</h2>
    </x-slot>

    <div class="cv-container pt-10">
        <article class="cv-card p-6 sm:p-8">
            <p class="whitespace-pre-line text-sm leading-7 text-ink-muted">{{ $path->description }}</p>

            <h3 class="mt-8 font-display text-xl font-semibold text-ink">Percurso</h3>
            @if($path->courses->isEmpty())
                <p class="mt-3 text-sm text-ink-muted">Ainda não existem cursos nesta trilha.</p>
            @else
                <ol class="mt-4 space-y-3">
                    @foreach($path->courses as $course)
                        <li class="rounded-md border border-line p-4">
                            <a class="font-semibold text-accent hover:underline" href="{{ route('learning.courses.show', $course) }}">
                                {{ $loop->iteration }}. {{ $course->title }}
                            </a>
                            @if($course->description)
                                <p class="mt-1 text-sm text-ink-muted">{{ Str::limit($course->description, 140) }}</p>
                            @endif
                        </li>
                    @endforeach
                </ol>
            @endif
        </article>
    </div>
</x-app-layout>
