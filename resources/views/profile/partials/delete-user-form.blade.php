<section class="space-y-6">
    <header>
        <h2 class="font-display text-xl font-semibold text-ink">
            Eliminar conta
        </h2>

        <p class="mt-1 text-sm text-ink-muted">
            Depois de eliminar a conta, todos os dados e recursos associados serão removidos permanentemente. Antes de continuar, descarregue qualquer informação que queira manter.
        </p>
    </header>

    <x-danger-button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
    >Eliminar conta</x-danger-button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <h2 class="font-display text-xl font-semibold text-ink">
                Tem a certeza de que quer eliminar a conta?
            </h2>

            <p class="mt-1 text-sm text-ink-muted">
                Esta ação é permanente. Introduza a sua palavra-passe para confirmar.
            </p>

            <div class="mt-6">
                <x-input-label for="password" value="Palavra-passe" class="sr-only" />

                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    class="w-3/4"
                    placeholder="Palavra-passe"
                />

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <x-secondary-button x-on:click="$dispatch('close')">
                    Cancelar
                </x-secondary-button>

                <x-danger-button>
                    Eliminar conta
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</section>
