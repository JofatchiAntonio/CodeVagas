@props(['videoId', 'title' => 'Vídeo do YouTube'])

@if($videoId)
    <div class="aspect-video w-full overflow-hidden rounded-lg border border-line/10 bg-black">
        <iframe class="h-full w-full"
                src="{{ \App\Support\YouTube::embedUrl($videoId) }}"
                title="{{ $title }}"
                loading="lazy"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                allowfullscreen
                referrerpolicy="strict-origin-when-cross-origin"></iframe>
    </div>
@endif
