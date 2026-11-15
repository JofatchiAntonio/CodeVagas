@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full border-l-2 border-accent bg-accent-tint px-3 py-2.5 text-sm font-semibold text-accent-strong focus:outline-none'
            : 'block w-full border-l-2 border-transparent px-3 py-2.5 text-sm font-semibold text-ink-muted transition hover:border-ink/20 hover:bg-ink/5 hover:text-ink focus:outline-none';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
