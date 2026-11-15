<x-guest-layout>
    <div class="mb-7">
        <p class="cv-eyebrow">Quase lá</p>
        <h1 class="mt-3 font-display text-3xl font-semibold tracking-tight text-ink">Verifique o seu e-mail</h1>
        <p class="mt-2 text-sm leading-6 text-ink-muted">Enviámos um link de verificação para o seu e-mail. Confirme-o para começar a usar a plataforma.</p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-5 rounded-md border border-emerald-600/20 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
            Enviámos um novo link de verificação para o endereço indicado no registo.
        </div>
    @endif

    <div class="space-y-4">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-primary-button class="w-full">Reenviar e-mail de verificação</x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <x-secondary-button class="w-full" type="submit">Terminar sessão</x-secondary-button>
        </form>
    </div>
</x-guest-layout>
