@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'cv-badge cv-badge-success']) }}>
        {{ $status }}
    </div>
@endif
