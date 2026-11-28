<x-guest-layout>
    <div class="mb-7">
        <p class="cv-eyebrow">Bem-vindo de volta</p>
        <h1 class="mt-3 font-display text-3xl font-semibold tracking-tight text-ink">Entre na sua conta</h1>
        <p class="mt-2 text-sm leading-6 text-ink-muted">Aceda às suas oportunidades e continue de onde parou.</p>
    </div>

    <x-auth-session-status class="mb-5" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" value="Endereço de e-mail" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="voce@exemplo.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <div class="flex items-center justify-between">
                <x-input-label for="password" value="Palavra-passe" />
                @if (Route::has('password.request'))
                    <a class="text-sm font-semibold text-accent underline-offset-4 transition hover:underline" href="{{ route('password.request') }}">Esqueceu-se?</a>
                @endif
            </div>
            <x-text-input id="password" type="password" name="password" required autocomplete="current-password" placeholder="A sua palavra-passe" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <label for="remember_me" class="inline-flex items-center gap-2.5">
            <input id="remember_me" type="checkbox" class="rounded-sm border-line/10 text-accent shadow-sm focus:ring-accent" name="remember">
            <span class="text-sm text-ink-muted">Manter sessão iniciada</span>
        </label>

        <x-primary-button class="w-full">Entrar na conta</x-primary-button>
    </form>

    @if (Route::has('register'))
        <p class="mt-7 border-t border-line/10 pt-6 text-center text-sm text-ink-muted">
            Ainda não tem conta?
            <a href="{{ route('register') }}" class="font-semibold text-accent underline-offset-4 transition hover:underline">Criar conta gratuita</a>
        </p>
    @endif
</x-guest-layout>
