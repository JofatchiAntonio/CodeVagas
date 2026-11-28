<x-app-layout>
    <x-slot name="header">
        <p class="cv-eyebrow">Administração · Formação</p>
        <h2 class="mt-3 font-display text-3xl font-semibold tracking-tight text-ink">Cursos do YouTube</h2>
    </x-slot>

    <div class="cv-container pt-10 space-y-6">
        @if (session('success'))
            <div role="status" class="cv-badge cv-badge-success px-4 py-3 text-sm">{{ session('success') }}</div>
        @endif

        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-sm text-ink-muted">
                    @if($hasApiKey)
                        Os dados dos vídeos e playlists são obtidos automaticamente da YouTube Data API.
                    @else
                        Sem chave de API: os títulos e descrições introduzidos são usados tal como estão.
                        Para importar playlists completas, configure <code>YOUTUBE_API_KEY</code>.
                    @endif
                </p>
            </div>
            <a class="cv-btn cv-btn-primary" href="{{ route('admin.learning.courses.create') }}">Importar curso &rarr;</a>
        </div>

        <div class="cv-card divide-y divide-line">
            @forelse($courses as $course)
                <div class="flex flex-wrap items-center justify-between gap-4 p-5">
                    <div>
                        <p class="font-semibold text-ink">{{ $course->title }}</p>
                        <p class="mt-1 text-xs text-ink-muted">
                            {{ $course->slug }} · {{ $course->materials_count }} {{ Str::plural('vídeo', $course->materials_count) }}
                            · {{ $course->is_published ? 'Publicado' : 'Rascunho' }}
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <a class="cv-btn cv-btn-ghost px-3 py-2 text-xs" href="{{ route('learning.courses.show', $course) }}">Ver curso &rarr;</a>
                        <form method="POST" action="{{ route('admin.learning.courses.toggle', $course) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="cv-btn cv-btn-ghost px-3 py-2 text-xs">{{ $course->is_published ? 'Retirar publicação' : 'Publicar' }}</button>
                        </form>
                        <form method="POST" action="{{ route('admin.learning.courses.destroy', $course) }}" onsubmit="return confirm('Remover este curso e os seus vídeos?')">
                            @csrf
                            @method('DELETE')
                            <x-danger-button class="px-3 py-2 text-xs">Remover</x-danger-button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="p-6 text-sm text-ink-muted">Ainda não existem cursos do YouTube importados.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>
