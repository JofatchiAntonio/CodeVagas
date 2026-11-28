<x-app-layout>
    <x-slot name="header">
        <div>
            <a href="{{ route('company.jobs.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-accent">
                <span aria-hidden="true">&larr;</span> Minhas vagas
            </a>
            <h1 class="mt-3 font-display text-3xl font-semibold tracking-tight text-ink sm:text-4xl">Editar vaga</h1>
            <p class="mt-2 text-sm text-ink-muted">Depois de alterar o conteúdo, a vaga volta para moderação.</p>
        </div>
    </x-slot>

    <div class="cv-container pt-10">
        <div class="cv-card mx-auto max-w-5xl p-6 sm:p-10">
            <form action="{{ route('company.jobs.update', $job) }}" method="POST" class="space-y-7">
                @csrf
                @method('PATCH')

                <div>
                    <x-input-label for="title" value="Título da vaga" />
                    <x-text-input id="title" name="title" :value="old('title', $job->title)" required />
                    <x-input-error :messages="$errors->get('title')" class="mt-2" />
                </div>

                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    <div>
                        <x-input-label for="work_mode" value="Modalidade" />
                        <select id="work_mode" name="work_mode" class="cv-input">
                            @foreach (['remote' => 'Remoto', 'on_site' => 'Presencial', 'hybrid' => 'Híbrido'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('work_mode', $job->work_mode) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <x-input-label for="location" value="Localização" />
                        <x-text-input id="location" name="location" :value="old('location', $job->location)" />
                    </div>
                    <div>
                        <x-input-label for="status" value="Estado" />
                        <select id="status" name="status" class="cv-input">
                            <option value="open" @selected(old('status', $job->status) === 'open')>Aberta</option>
                            <option value="closed" @selected(old('status', $job->status) === 'closed')>Encerrada</option>
                        </select>
                    </div>
                    <div>
                        <x-input-label for="experience_level" value="Nível" />
                        <select id="experience_level" name="experience_level" class="cv-input">
                            @foreach (['internship' => 'Estágio', 'junior' => 'Júnior', 'mid' => 'Médio', 'senior' => 'Sénior', 'lead' => 'Liderança'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('experience_level', $job->experience_level) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <x-input-label for="salary_min" value="Salário mínimo" />
                        <x-text-input id="salary_min" name="salary_min" type="number" step="0.01" :value="old('salary_min', $job->salary_min)" />
                    </div>
                    <div>
                        <x-input-label for="salary_max" value="Salário máximo" />
                        <x-text-input id="salary_max" name="salary_max" type="number" step="0.01" :value="old('salary_max', $job->salary_max)" />
                    </div>
                </div>

                <div>
                    <x-input-label for="description" value="Descrição" />
                    <textarea id="description" name="description" rows="5" class="cv-input leading-6" required>{{ old('description', $job->description) }}</textarea>
                </div>

                <div>
                    <x-input-label for="requirements" value="Requisitos" />
                    <textarea id="requirements" name="requirements" rows="4" class="cv-input leading-6" required>{{ old('requirements', $job->requirements) }}</textarea>
                </div>

                <div>
                    <x-input-label for="keywords" value="Palavras-chave" />
                    <textarea id="keywords" name="keywords" rows="2" class="cv-input leading-6">{{ old('keywords', $job->keywords) }}</textarea>
                </div>

                <fieldset>
                    <legend class="text-sm font-semibold text-ink">Competências necessárias</legend>
                    <div class="mt-4 grid gap-2 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($skills as $skill)
                            <label class="flex cursor-pointer items-center gap-3 rounded-md border border-line/10 bg-ink/5 px-4 py-3">
                                <input type="checkbox" name="skills[]" value="{{ $skill->id }}" @checked(in_array($skill->id, old('skills', $job->skills->pluck('id')->all()))) class="rounded-sm border-line/10 text-accent focus:ring-accent">
                                <span class="text-sm text-ink">{{ $skill->name }}</span>
                            </label>
                        @endforeach
                    </div>
                    <x-input-error :messages="$errors->get('skills')" class="mt-2" />
                </fieldset>

                <div class="flex flex-col-reverse gap-3 border-t border-line/10 pt-6 sm:flex-row sm:items-center sm:justify-between">
                    <form action="{{ route('company.jobs.destroy', $job) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-sm font-semibold text-rose-700 hover:underline">Remover vaga</button>
                    </form>
                    <x-primary-button>Guardar alterações</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
