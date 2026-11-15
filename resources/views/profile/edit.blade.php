<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="cv-eyebrow">A sua conta</p>
            <h1 class="mt-3 font-display text-3xl font-semibold tracking-tight text-ink sm:text-4xl">Meu perfil</h1>
            <p class="mt-2 text-sm text-ink-muted">Gira as suas informações pessoais e a segurança da conta.</p>
        </div>
    </x-slot>

    <div class="cv-container space-y-6 pt-10">
        <div class="cv-card p-6 sm:p-8">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="cv-card p-6 sm:p-8">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="cv-card p-6 sm:p-8">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
