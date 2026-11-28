<x-app-layout>
    <x-slot name="header">
        <div class="max-w-5xl">
            <p class="cv-eyebrow">Encontre o próximo talento da sua equipa</p>
            <h1 class="mt-3 font-display text-3xl font-semibold tracking-tight text-ink sm:text-4xl">Publicar nova vaga</h1>
            <p class="mt-2 text-sm text-ink-muted">Partilhe os detalhes da oportunidade para chegar às pessoas certas.</p>
        </div>
    </x-slot>

    <div class="cv-container pt-10">
        <div class="cv-card mx-auto max-w-5xl p-6 sm:p-10">
            <form action="{{ route('company.jobs.store') }}" method="POST" class="space-y-8">
                @csrf

                <div>
                    <x-input-label for="title" value="Título da vaga" />
                    <x-text-input id="title" type="text" name="title" :value="old('title')" required placeholder="Ex.: Desenvolvedor(a) Laravel Sênior" />
                    <x-input-error :messages="$errors->get('title')" class="mt-2" />
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <x-input-label for="work_mode" value="Modalidade" />
                        <select id="work_mode" name="work_mode" class="cv-input">
                            <option value="remote" @selected(old('work_mode', 'remote') === 'remote')>Remoto</option>
                            <option value="on_site" @selected(old('work_mode') === 'on_site')>Presencial</option>
                            <option value="hybrid" @selected(old('work_mode') === 'hybrid')>Híbrido</option>
                        </select>
                        <x-input-error :messages="$errors->get('work_mode')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="location" value="Localização" />
                        <x-text-input id="location" type="text" name="location" :value="old('location')" placeholder="Ex.: Luanda, Angola" />
                        <p class="mt-2 text-xs text-ink-muted">Opcional para vagas remotas.</p>
                        <x-input-error :messages="$errors->get('location')" class="mt-2" />
                    </div>
                </div>

                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    <div>
                        <x-input-label for="experience_level" value="Nível de experiência" />
                        <select id="experience_level" name="experience_level" class="cv-input">
                            @foreach (['internship' => 'Estágio', 'junior' => 'Júnior', 'mid' => 'Médio', 'senior' => 'Sénior', 'lead' => 'Liderança'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('experience_level', 'junior') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <x-input-label for="salary_currency" value="Moeda" />
                        <x-text-input id="salary_currency" name="salary_currency" :value="old('salary_currency', 'AOA')" maxlength="3" />
                    </div>
                    <div>
                        <x-input-label for="salary_min" value="Salário mínimo" />
                        <x-text-input id="salary_min" name="salary_min" type="number" step="0.01" min="0" :value="old('salary_min')" />
                    </div>
                    <div>
                        <x-input-label for="salary_max" value="Salário máximo" />
                        <x-text-input id="salary_max" name="salary_max" type="number" step="0.01" min="0" :value="old('salary_max')" />
                    </div>
                </div>

                <div>
                    <x-input-label for="description" value="Sobre a oportunidade" />
                    <textarea id="description" name="description" rows="5" class="cv-input leading-6" required placeholder="Descreva as responsabilidades, a equipa e o impacto desta função...">{{ old('description') }}</textarea>
                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="requirements" value="Requisitos" />
                    <textarea id="requirements" name="requirements" rows="4" class="cv-input leading-6" required placeholder="Quais competências, experiências ou qualificações são importantes?">{{ old('requirements') }}</textarea>
                    <x-input-error :messages="$errors->get('requirements')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="keywords" value="Palavras-chave (opcional)" />
                    <textarea id="keywords" name="keywords" rows="2" class="cv-input leading-6" placeholder="Ex.: PHP, Laravel, REST API, Git">{{ old('keywords') }}</textarea>
                    <p class="mt-2 text-xs leading-5 text-ink-muted">Separe por vírgulas. O sistema compara estas palavras-chave com o texto do currículo enviado pelo candidato para calcular a compatibilidade.</p>
                    <x-input-error :messages="$errors->get('keywords')" class="mt-2" />
                </div>

                <fieldset>
                    <legend class="text-sm font-semibold text-ink">Competências necessárias</legend>
                    <p class="mt-1 text-sm text-ink-muted">Selecione as competências para ajudar a identificar os perfis mais compatíveis.</p>
                    <div class="mt-4 grid grid-cols-1 gap-2 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($skills as $skill)
                            <label class="flex cursor-pointer items-center gap-3 rounded-md border border-line/10 bg-ink/5 px-4 py-3 transition hover:border-accent/40 hover:bg-accent-tint">
                                <input type="checkbox" name="skills[]" value="{{ $skill->id }}" @checked(in_array($skill->id, old('skills', []))) class="rounded-sm border-line/10 text-accent shadow-sm focus:ring-accent">
                                <span class="text-sm font-medium text-ink">{{ $skill->name }}</span>
                            </label>
                        @endforeach
                    </div>
                    <x-input-error :messages="$errors->get('skills')" class="mt-2" />
                </fieldset>

                <div class="flex flex-col-reverse gap-3 border-t border-line/10 pt-6 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-xs leading-5 text-ink-muted">A vaga será enviada para moderação antes de ficar visível aos candidatos.</p>
                    <x-primary-button>
                        Publicar vaga
                        <span aria-hidden="true">&rarr;</span>
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
