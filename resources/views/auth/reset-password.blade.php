<x-guest-layout>
    <div class="mb-7">
        <p class="cv-eyebrow">Nova palavra-passe</p>
        <h1 class="mt-3 font-display text-3xl font-semibold tracking-tight text-ink">Defina uma nova palavra-passe</h1>
        <p class="mt-2 text-sm leading-6 text-ink-muted">Escolha uma palavra-passe forte para proteger a sua conta.</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <x-input-label for="email" value="Endereço de e-mail" />
            <x-text-input id="email" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" value="Nova palavra-passe" />
            <x-text-input id="password" type="password" name="password" required autocomplete="new-password" placeholder="Crie uma palavra-passe" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password_confirmation" value="Confirmar palavra-passe" />
            <x-text-input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Repita a palavra-passe" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <x-primary-button class="w-full">Redefinir palavra-passe</x-primary-button>
    </form>
</x-guest-layout>
