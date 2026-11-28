<x-guest-layout>
    <div class="mb-7">
        <p class="cv-eyebrow">Recuperar acesso</p>
        <h1 class="mt-3 font-display text-3xl font-semibold tracking-tight text-ink">Esqueceu-se da palavra-passe?</h1>
        <p class="mt-2 text-sm leading-6 text-ink-muted">Indique o seu e-mail e enviaremos um link para definir uma nova palavra-passe.</p>
    </div>

    <x-auth-session-status class="mb-5" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" value="Endereço de e-mail" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus placeholder="voce@exemplo.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <x-primary-button class="w-full">Enviar link de recuperação</x-primary-button>
    </form>

    <p class="mt-7 border-t border-line/10 pt-6 text-center text-sm text-ink-muted">
        Lembrou-se da palavra-passe?
        <a href="{{ route('login') }}" class="font-semibold text-accent underline-offset-4 transition hover:underline">Voltar a entrar</a>
    </p>
</x-guest-layout>
