<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="cv-eyebrow">Área da empresa</p>
            <h1 class="mt-3 font-display text-3xl font-semibold tracking-tight text-ink sm:text-4xl">Dados da organização</h1>
            <p class="mt-2 text-sm text-ink-muted">Estes dados alimentam a sua página institucional pública.</p>
        </div>
    </x-slot>

    <div class="cv-container space-y-8 pt-10">
        @if (session('success'))
            <div role="status" class="cv-badge cv-badge-success px-4 py-3 text-sm">{{ session('success') }}</div>
        @endif

        <section class="cv-card p-6 sm:p-8">
            <p class="cv-eyebrow">Ferramentas de recrutamento</p>
            <h2 class="mt-3 font-display text-2xl font-semibold text-ink">Gerir a sua empresa</h2>
            <p class="mt-2 text-sm text-ink-muted">Aceda ao painel, aos candidatos, às entrevistas e às mensagens.</p>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('company.dashboard') }}" class="cv-btn cv-btn-primary">Painel e estatísticas</a>
                <a href="{{ route('company.candidates.index') }}" class="cv-btn cv-btn-ghost">Pesquisar candidatos</a>
                <a href="{{ route('company.interviews.all') }}" class="cv-btn cv-btn-ghost">Entrevistas</a>
                <a href="{{ route('company.messages.index') }}" class="cv-btn cv-btn-ghost">Mensagens</a>
                <a href="{{ route('company.jobs.index') }}" class="cv-btn cv-btn-quiet">Minhas vagas</a>
            </div>
        </section>

        <div class="cv-card flex flex-col gap-3 p-6 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="cv-eyebrow">Verificação</p>
                <p class="mt-2 text-sm text-ink">
                    Estado atual:
                    <span class="cv-badge {{ $company->isVerified() ? 'cv-badge-success' : 'cv-badge-warning' }}">{{ ucfirst($company->verification_status) }}</span>
                </p>
                @if ($company->verification_notes)
                    <p class="mt-2 text-xs text-ink-muted">{{ $company->verification_notes }}</p>
                @endif
            </div>
            @if ($company->isVerified() && $company->slug)
                <a href="{{ route('companies.show', $company) }}" class="cv-btn">Ver página pública</a>
            @endif
        </div>

        <section class="cv-card p-6 sm:p-8">
            <h2 class="font-display text-2xl font-semibold text-ink">Informações gerais</h2>
            <form action="{{ route('company.profile.update') }}" method="POST" enctype="multipart/form-data" class="mt-6 space-y-6">
                @csrf
                @method('PATCH')

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <x-input-label for="company_name" value="Nome da empresa" />
                        <x-text-input id="company_name" name="company_name" :value="old('company_name', $company->company_name)" required />
                        <x-input-error :messages="$errors->get('company_name')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="website" value="Site" />
                        <x-text-input id="website" name="website" type="url" :value="old('website', $company->website)" />
                        <x-input-error :messages="$errors->get('website')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="sector" value="Setor" />
                        <x-text-input id="sector" name="sector" :value="old('sector', $company->sector)" />
                    </div>
                    <div>
                        <x-input-label for="company_size" value="Dimensão" />
                        <x-text-input id="company_size" name="company_size" :value="old('company_size', $company->company_size)" placeholder="Ex.: 11-50" />
                    </div>
                    <div>
                        <x-input-label for="headquarters" value="Sede" />
                        <x-text-input id="headquarters" name="headquarters" :value="old('headquarters', $company->headquarters)" />
                    </div>
                    <div>
                        <x-input-label for="founded_year" value="Ano de fundação" />
                        <x-text-input id="founded_year" name="founded_year" type="number" :value="old('founded_year', $company->founded_year)" />
                    </div>
                    <div class="sm:col-span-2">
                        <x-input-label for="tagline" value="Frase de apresentação" />
                        <x-text-input id="tagline" name="tagline" :value="old('tagline', $company->tagline)" />
                    </div>
                    <div class="sm:col-span-2">
                        <x-input-label for="logo" value="Logótipo" />
                        <input id="logo" type="file" name="logo" accept=".jpg,.jpeg,.png,.webp" class="block w-full text-xs text-ink-muted">
                        <x-input-error :messages="$errors->get('logo')" class="mt-2" />
                    </div>
                </div>

                <div>
                    <x-input-label for="description" value="Sobre a empresa" />
                    <textarea id="description" name="description" rows="6" class="cv-input leading-6">{{ old('description', $company->description) }}</textarea>
                </div>

                <x-primary-button>Guardar dados</x-primary-button>
            </form>
        </section>

        <section class="cv-card p-6 sm:p-8">
            <h2 class="font-display text-2xl font-semibold text-ink">Pedir verificação</h2>
            <p class="mt-2 text-sm text-ink-muted">Documentos ficam num disco privado e são usados apenas para validação.</p>
            <form action="{{ route('company.verification.store') }}" method="POST" enctype="multipart/form-data" class="mt-6 space-y-5">
                @csrf
                <div>
                    <x-input-label for="documents" value="Documentos (até 5)" />
                    <input id="documents" type="file" name="documents[]" multiple accept=".pdf,.jpg,.jpeg,.png" class="block w-full text-xs text-ink-muted">
                    <x-input-error :messages="$errors->get('documents')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="notes" value="Notas para o administrador" />
                    <textarea id="notes" name="notes" rows="3" class="cv-input">{{ old('notes') }}</textarea>
                </div>
                <x-primary-button>Enviar pedido</x-primary-button>
            </form>
        </section>
    </div>
</x-app-layout>
