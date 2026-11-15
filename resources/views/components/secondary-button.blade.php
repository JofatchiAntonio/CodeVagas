<button {{ $attributes->merge(['type' => 'button', 'class' => 'cv-btn cv-btn-ghost']) }}>
    {{ $slot }}
</button>
