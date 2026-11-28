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
                        @php($firstVideo = $course->firstVideoMaterial())
                        <article class="cv-card cv-card-hover overflow-hidden">
                            @if($thumbnailUrl = $course->youtubeThumbnailUrl())
                                <a class="group relative block aspect-video overflow-hidden bg-black"
                                   href="{{ $firstVideo ? route('learning.materials.show', $firstVideo) : route('learning.courses.show', $course) }}"
                                   aria-label="{{ $firstVideo ? 'Ver vídeo: '.$firstVideo->title : 'Ver curso: '.$course->title }}">
                                    <img class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.03]"
                                         src="{{ $thumbnailUrl }}" alt="" loading="lazy">
                                    <span class="absolute inset-0 grid place-items-center bg-ink/20 transition group-hover:bg-ink/30">
                                        <span class="grid h-12 w-12 place-items-center rounded-full bg-white/95 text-accent shadow-lg">
                                            <svg class="ml-0.5 h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                <path d="M6.3 3.3a1 1 0 0 1 1.5-.87l9 5.7a1 1 0 0 1 0 1.74l-9 5.7a1 1 0 0 1-1.5-.87V3.3Z" />
                                            </svg>
                                        </span>
                                    </span>
                                </a>
                            @endif
                            <div class="p-6">
                                <span class="cv-badge cv-badge-neutral">{{ ucfirst(str_replace('_', ' ', $course->level ?: 'geral')) }}</span>
                                <h4 class="mt-4 font-display text-xl font-semibold text-ink">
                                    <a class="hover:underline" href="{{ route('learning.courses.show', $course) }}">{{ $course->title }}</a>
                                </h4>
                                <p class="mt-2 text-sm leading-6 text-ink-muted">{{ Str::limit($course->description, 140) }}</p>
                                <p class="mt-4 text-xs text-ink-muted">
                                    {{ $course->provider ?: 'CodeVagas' }}
                                    @if($course->duration_hours) · {{ $course->duration_hours }}h @endif
                                </p>
                                @if($firstVideo)
                                    <a class="cv-link mt-4 inline-flex text-sm"
                                       href="{{ route('learning.materials.show', $firstVideo) }}">
                                        Ver vídeo <span aria-hidden="true">&rarr;</span>
                                    </a>
                                @endif
                            </div>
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
                <a class="cv-link mt-4 inline-block text-sm" href="{{ route('learning.internships') }}">Ver todos os estágios &rarr;</a>
            </section>
        @endif
    </div>
</x-app-layout>
