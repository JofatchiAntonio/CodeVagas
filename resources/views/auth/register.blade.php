<x-guest-layout>
    <div class="mb-7">
        <p class="cv-eyebrow">Comece hoje</p>
        <h1 class="mt-3 font-display text-3xl font-semibold tracking-tight text-ink">Crie a sua conta</h1>
        <p class="mt-2 text-sm leading-6 text-ink-muted">Encontre a oportunidade certa ou publique as suas vagas.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5" x-data="{ role: @js(old('role', $selectedRole ?? 'candidate')) }">
        @csrf

        <div>
            <x-input-label for="role" value="Tipo de conta" />
            <select id="role" name="role" x-model="role" class="cv-input">
                <option value="candidate" @selected(old('role', $selectedRole ?? 'candidate') === 'candidate')>Candidato — quero procurar vagas</option>
                <option value="company" @selected(old('role', $selectedRole ?? 'candidate') === 'company')>Empresa — quero publicar vagas</option>
            </select>
            <x-input-error :messages="$errors->get('role')" class="mt-2" />
        </div>

        <div x-cloak x-show="role === 'company'">
            <x-input-label for="company_name" value="Nome da empresa" />
            <x-text-input id="company_name" type="text" name="company_name" :value="old('company_name')" placeholder="Ex.: CodeVagas, Lda." />
            <x-input-error :messages="$errors->get('company_name')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="name" value="Nome completo" />
            <x-text-input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="O seu nome" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="email" value="Endereço de e-mail" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="voce@exemplo.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" value="Palavra-passe" />
            <x-text-input id="password" type="password" name="password" required autocomplete="new-password" placeholder="Crie uma palavra-passe" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password_confirmation" value="Confirmar palavra-passe" />
            <x-text-input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Repita a palavra-passe" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <x-primary-button class="w-full">Criar conta</x-primary-button>
    </form>

    <p class="mt-7 border-t border-line/10 pt-6 text-center text-sm text-ink-muted">
        Já tem uma conta?
        <a href="{{ route('login') }}" class="font-semibold text-accent underline-offset-4 transition hover:underline">Entrar</a>
    </p>
</x-guest-layout>
