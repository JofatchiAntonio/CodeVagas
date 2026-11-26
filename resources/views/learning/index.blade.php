<x-app-layout>
    <x-slot name="header">
        <p class="cv-eyebrow">Aprender e crescer</p>
        <h2 class="mt-3 font-display text-3xl font-semibold tracking-tight text-ink sm:text-4xl">Formação e crescimento</h2>
    </x-slot>

    <div class="cv-container pt-10 space-y-10">
        <div class="flex flex-wrap gap-4 text-sm font-semibold text-accent">
            <a href="{{ route('learning.recommendations') }}">Competências recomendadas</a>
            <a href="{{ route('learning.internships') }}">Estágios disponíveis</a>
        </div>

        @if (session('success'))
            <div role="status" class="cv-badge cv-badge-success px-4 py-3 text-sm">{{ session('success') }}</div>
        @endif

        @if($recommendedSkills->isNotEmpty())
            <section>
                <h3 class="font-display text-2xl font-semibold text-ink">Para si</h3>
                <p class="mt-1 text-sm text-ink-muted">Competências mais pedidas que ainda não constam do seu perfil.</p>
                <div class="mt-4 flex flex-wrap gap-2">
                    @foreach($recommendedSkills as $skill)
                        <span class="cv-badge cv-badge-accent">{{ $skill['name'] }} · {{ $skill['demand'] }} vagas</span>
                    @endforeach
                </div>
            </section>
        @endif

        <section>
            <h3 class="font-display text-2xl font-semibold text-ink">Cursos</h3>
            @if($courses->isEmpty())
                <p class="mt-3 text-sm text-ink-muted">Ainda não existem cursos publicados.</p>
            @else
                <div class="mt-4 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($courses as $course)
                        <article class="cv-card cv-card-hover p-6">
                            @if($thumbnailUrl = $course->youtubeThumbnailUrl())
                                <img class="mb-4 aspect-video w-full rounded-lg object-cover" src="{{ $thumbnailUrl }}" alt="" loading="lazy">
                            @endif
                            <span class="cv-badge cv-badge-neutral">{{ ucfirst(str_replace('_', ' ', $course->level ?: 'geral')) }}</span>
                            <h4 class="mt-4 font-display text-xl font-semibold text-ink">
                                <a class="hover:underline" href="{{ route('learning.courses.show', $course) }}">{{ $course->title }}</a>
                            </h4>
                            <p class="mt-2 text-sm leading-6 text-ink-muted">{{ Str::limit($course->description, 140) }}</p>
                            <p class="mt-4 text-xs text-ink-muted">
                                {{ $course->provider ?: 'CodeVagas' }}
                                @if($course->duration_hours) · {{ $course->duration_hours }}h @endif
                            </p>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>

        <section>
            <h3 class="font-display text-2xl font-semibold text-ink">Trilhas de aprendizagem</h3>
            @if($paths->isEmpty())
                <p class="mt-3 text-sm text-ink-muted">Ainda não existem trilhas disponíveis.</p>
            @else
                <div class="mt-4 grid gap-5 sm:grid-cols-2">
                    @foreach($paths as $path)
                        <article class="cv-card cv-card-hover p-6">
                            <h4 class="font-display text-xl font-semibold text-ink">
                                <a class="hover:underline" href="{{ route('learning.paths.show', $path) }}">{{ $path->title }}</a>
                            </h4>
                            <p class="mt-2 text-sm leading-6 text-ink-muted">{{ Str::limit($path->description, 160) }}</p>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>

        @if($internships->isNotEmpty())
            <section>
                <h3 class="font-display text-2xl font-semibold text-ink">Estágios em destaque</h3>
                <div class="mt-4 grid gap-5 sm:grid-cols-2">
                    @foreach($internships as $job)
                        <article class="cv-card p-6">
                            <span class="cv-badge cv-badge-accent">{{ $job->company->company_name }}</span>
                            <h4 class="mt-3 font-display text-xl font-semibold text-ink">{{ $job->title }}</h4>
                            <p class="mt-2 text-sm text-ink-muted">{{ $job->location }}</p>
                        </article>
                    @endforeach
                </div>
                <a class="mt-4 inline-block text-sm font-semibold text-accent hover:underline" href="{{ route('learning.internships') }}">Ver todos os estágios &rarr;</a>
            </section>
        @endif
    </div>
</x-app-layout>
