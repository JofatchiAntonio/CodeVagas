<x-app-layout>
    <x-slot name="header">
        <a class="text-sm font-semibold text-accent hover:underline" href="{{ route('admin.learning.courses.index') }}">&larr; Cursos do YouTube</a>
        <h2 class="mt-3 font-display text-3xl font-semibold tracking-tight text-ink">Importar curso do YouTube</h2>
    </x-slot>

    <div class="cv-container pt-10">
        <form method="POST" action="{{ route('admin.learning.courses.store') }}" class="cv-card space-y-6 p-6 sm:p-8">
            @csrf

            <div>
                <label class="block text-sm font-semibold text-ink" for="url">Link do vídeo ou playlist</label>
                <input class="cv-input mt-2 w-full" id="url" name="url" type="url" required
                       value="{{ old('url') }}" placeholder="https://www.youtube.com/watch?v=...">
                <p class="mt-2 text-xs text-ink-muted">Exemplos: watch?v=..., youtu.be/..., /shorts/..., /playlist?list=...</p>
                @error('url')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-ink" for="title">Título do curso</label>
                <input class="cv-input mt-2 w-full" id="title" name="title" type="text" required
                       value="{{ old('title') }}">
                @if($hasApiKey)
                    <p class="mt-2 text-xs text-ink-muted">Quando disponível, o título do YouTube substitui este valor.</p>
                @endif
                @error('title')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-ink" for="description">Descrição</label>
                <textarea class="cv-input mt-2 w-full" id="description" name="description" rows="4">{{ old('description') }}</textarea>
                @error('description')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-ink" for="level">Nível</label>
                <select class="cv-input mt-2 w-full" id="level" name="level">
                    <option value="beginner" @selected(old('level') === 'beginner')>Iniciante</option>
                    <option value="intermediate" @selected(old('level') === 'intermediate')>Intermédio</option>
                    <option value="advanced" @selected(old('level') === 'advanced')>Avançado</option>
                </select>
                @error('level')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <label class="flex items-center gap-3 text-sm font-semibold text-ink">
                <input type="hidden" name="is_published" value="0">
                <input type="checkbox" name="is_published" value="1" class="rounded border-gray-300" @checked(old('is_published', '1') !== '0')>
                Publicar imediatamente
            </label>

            <div class="flex flex-wrap gap-4">
                <x-primary-button>Importar</x-primary-button>
                <a class="cv-btn cv-btn-ghost" href="{{ route('admin.learning.courses.index') }}">Cancelar</a>
            </div>
        </form>
    </div>
</x-app-layout>
