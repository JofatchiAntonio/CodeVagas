<x-app-layout>
    @php($youtubeVideoId = $material->youtubeVideoId())

    <x-slot name="header">
        <a class="text-sm font-semibold text-accent hover:underline" href="{{ route('learning.courses.show', $material->course) }}">&larr; {{ $material->course->title }}</a>
        <h2 class="mt-3 font-display text-3xl font-semibold tracking-tight text-ink">{{ $material->title }}</h2>
    </x-slot>

    <div class="cv-container pt-10">
        <article class="cv-card p-6 sm:p-8">
            <span class="cv-badge cv-badge-neutral">{{ ucfirst($material->type) }}</span>
            @if($material->description)
                <p class="mt-5 whitespace-pre-line text-sm leading-7 text-ink-muted">{{ $material->description }}</p>
            @endif

            @if($youtubeVideoId)
                <div class="mt-6">
                    <x-youtube-player :video-id="$youtubeVideoId" :title="$material->title" />
                </div>
            @endif

            <div class="mt-6 flex flex-wrap gap-4">
                @if($material->url && Str::startsWith($material->url, ['http://', 'https://']))
                    <a class="font-semibold text-accent hover:underline" href="{{ $material->url }}" target="_blank" rel="noopener noreferrer">
                        {{ $youtubeVideoId ? 'Ver no YouTube' : 'Abrir recurso externo' }} &rarr;
                    </a>
                @endif
                @if($downloadUrl)
                    <a class="font-semibold text-accent hover:underline" href="{{ $downloadUrl }}">Descarregar material &rarr;</a>
                @endif
            </div>
        </article>
    </div>
</x-app-layout>
