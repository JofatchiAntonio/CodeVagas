<button {{ $attributes->merge(['type' => 'submit', 'class' => 'cv-btn cv-btn-primary']) }}>
    {{ $slot }}
</button>
