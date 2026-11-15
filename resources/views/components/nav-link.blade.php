@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center border-b-2 border-accent px-1 pb-1 pt-1 text-[13px] font-semibold uppercase tracking-[0.12em] text-ink focus:outline-none'
            : 'inline-flex items-center border-b-2 border-transparent px-1 pb-1 pt-1 text-[13px] font-semibold uppercase tracking-[0.12em] text-ink-muted transition hover:border-ink/30 hover:text-ink focus:outline-none';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
