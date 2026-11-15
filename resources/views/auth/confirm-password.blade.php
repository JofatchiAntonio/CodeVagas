<x-guest-layout>
    <div class="mb-7">
        <p class="cv-eyebrow">Área segura</p>
        <h1 class="mt-3 font-display text-3xl font-semibold tracking-tight text-ink">Confirme a sua palavra-passe</h1>
        <p class="mt-2 text-sm leading-6 text-ink-muted">Por segurança, confirme a sua palavra-passe antes de continuar.</p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="password" value="Palavra-passe" />
            <x-text-input id="password" type="password" name="password" required autocomplete="current-password" placeholder="A sua palavra-passe" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <x-primary-button class="w-full">Confirmar</x-primary-button>
    </form>
</x-guest-layout>
