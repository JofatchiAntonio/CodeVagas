<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="cv-eyebrow">O seu perfil profissional</p>
            <h1 class="mt-3 font-display text-3xl font-semibold tracking-tight text-ink sm:text-4xl">Perfil do candidato</h1>
            <p class="mt-2 text-sm text-ink-muted">Competências, formação, experiência e portfólio num só lugar.</p>
        </div>
    </x-slot>

    <div class="cv-container space-y-8 pt-10">
        @if (session('success'))
            <div role="status" class="cv-badge cv-badge-success px-4 py-3 text-sm">{{ session('success') }}</div>
        @endif

        <section id="dados-principais" class="cv-card p-6 sm:p-8">
            <h2 class="font-display text-2xl font-semibold text-ink">Dados principais</h2>
            <form action="{{ route('candidate.profile.update') }}" method="POST" class="mt-6 space-y-6">
                @csrf
                @method('PATCH')

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <x-input-label for="headline" value="Título profissional" />
                        <x-text-input id="headline" name="headline" :value="old('headline', $candidate->headline)" placeholder="Ex.: Desenvolvedor(a) Laravel" />
                        <x-input-error :messages="$errors->get('headline')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="desired_role" value="Função pretendida" />
                        <x-text-input id="desired_role" name="desired_role" :value="old('desired_role', $candidate->desired_role)" />
                        <x-input-error :messages="$errors->get('desired_role')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="phone" value="Telefone" />
                        <x-text-input id="phone" name="phone" :value="old('phone', $candidate->phone)" />
                        <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="location" value="Localização" />
                        <x-text-input id="location" name="location" :value="old('location', $candidate->location)" />
                        <x-input-error :messages="$errors->get('location')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="portfolio_url" value="Portfólio" />
                        <x-text-input id="portfolio_url" name="portfolio_url" type="url" :value="old('portfolio_url', $candidate->portfolio_url)" />
                        <x-input-error :messages="$errors->get('portfolio_url')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="github_url" value="GitHub" />
                        <x-text-input id="github_url" name="github_url" type="url" :value="old('github_url', $candidate->github_url)" />
                        <x-input-error :messages="$errors->get('github_url')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="linkedin_url" value="LinkedIn" />
                        <x-text-input id="linkedin_url" name="linkedin_url" type="url" :value="old('linkedin_url', $candidate->linkedin_url)" />
                        <x-input-error :messages="$errors->get('linkedin_url')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="expected_salary" value="Remuneração pretendida" />
                        <x-text-input id="expected_salary" name="expected_salary" type="number" step="0.01" min="0" :value="old('expected_salary', $candidate->expected_salary)" />
                        <x-input-error :messages="$errors->get('expected_salary')" class="mt-2" />
                    </div>
                </div>

                <div>
                    <x-input-label for="bio" value="Sobre mim" />
                    <textarea id="bio" name="bio" rows="5" class="cv-input leading-6">{{ old('bio', $candidate->bio) }}</textarea>
                    <x-input-error :messages="$errors->get('bio')" class="mt-2" />
                </div>

                <label class="flex items-center gap-3 text-sm text-ink">
                    <input type="checkbox" name="available_for_internship" value="1" @checked(old('available_for_internship', $candidate->available_for_internship)) class="rounded-sm border-line text-accent focus:ring-accent">
                    Disponível para estágio
                </label>

                <fieldset id="competencias">
                    <legend class="text-sm font-semibold text-ink">Competências técnicas</legend>
                    <div class="mt-4 grid grid-cols-1 gap-2 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($skills as $skill)
                            <label class="flex cursor-pointer items-center gap-3 rounded-md border border-line bg-ink/5 px-4 py-3 hover:border-accent/40">
                                <input type="checkbox" name="skills[]" value="{{ $skill->id }}" @checked(in_array($skill->id, old('skills', $candidate->skills->pluck('id')->all()))) class="rounded-sm border-line text-accent focus:ring-accent">
                                <span class="text-sm text-ink">{{ $skill->name }}</span>
                            </label>
                        @endforeach
                    </div>
                    <x-input-error :messages="$errors->get('skills')" class="mt-2" />
                </fieldset>

                <x-primary-button>Guardar perfil</x-primary-button>
            </form>
        </section>

        <section id="curriculo" class="cv-card p-6 sm:p-8">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="font-display text-2xl font-semibold text-ink">Currículo (PDF)</h2>
                    <p class="mt-1 text-sm text-ink-muted">Gera um CV a partir do perfil ou carrega um ficheiro privado.</p>
                </div>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('candidate.cv.show') }}" class="cv-btn cv-btn-ghost">Criar o meu CV</a>
                    @if ($candidate->resume_path)
                        <a href="{{ route('private.cv.own') }}" class="cv-btn cv-btn-primary">Descarregar CV</a>
                    @endif
                </div>
            </div>

            <form action="{{ route('candidate.profile.cv.store') }}" method="POST" enctype="multipart/form-data" class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-end">
                @csrf
                <div class="flex-1">
                    <x-input-label for="resume" value="Ficheiro PDF ou DOCX" />
                    <input id="resume" type="file" name="resume" accept=".pdf,.docx" class="block w-full text-xs text-ink-muted file:mr-3 file:rounded-sm file:border file:border-line file:bg-surface file:px-3 file:py-2 file:text-xs file:font-semibold file:text-ink">
                </div>
                <x-primary-button>Guardar currículo</x-primary-button>
            </form>
            <x-input-error :messages="$errors->get('resume')" class="mt-2" />

            @if ($candidate->resume_path)
                <form action="{{ route('candidate.profile.cv.destroy') }}" method="POST" class="mt-4">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-sm font-semibold text-rose-700 hover:underline">Remover currículo</button>
                </form>
            @endif
        </section>

        <section id="formacao" class="cv-card p-6 sm:p-8">
            <h2 class="font-display text-2xl font-semibold text-ink">Formação académica</h2>
            <div class="mt-5 space-y-4">
                @forelse ($candidate->educations as $education)
                    <div class="rounded-md border border-line p-4">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                            <div>
                                <h3 class="font-semibold text-ink">{{ $education->institution }}</h3>
                                <p class="text-sm text-ink-muted">{{ $education->degree }} {{ $education->field_of_study ? '· '.$education->field_of_study : '' }}</p>
                                <p class="mt-1 text-xs text-ink-muted">{{ $education->start_date?->format('m/Y') }} — {{ $education->is_current ? 'atual' : $education->end_date?->format('m/Y') }}</p>
                            </div>
                            <form action="{{ route('candidate.educations.destroy', $education) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-rose-700 hover:underline">Remover</button>
                            </form>
                        </div>
                        <form action="{{ route('candidate.educations.update', $education) }}" method="POST" class="mt-4 grid gap-2 sm:grid-cols-4">
                            @csrf
                            @method('PATCH')
                            <x-text-input name="institution" :value="$education->institution" placeholder="Instituição" />
                            <x-text-input name="degree" :value="$education->degree" placeholder="Grau" />
                            <x-text-input name="field_of_study" :value="$education->field_of_study" placeholder="Área" />
                            <x-primary-button>Atualizar</x-primary-button>
                        </form>
                    </div>
                @empty
                    <p class="text-sm text-ink-muted">Ainda não adicionou formação académica.</p>
                @endforelse
            </div>

            <form action="{{ route('candidate.educations.store') }}" method="POST" class="mt-6 grid gap-3 sm:grid-cols-2">
                @csrf
                <x-text-input name="institution" :value="old('institution')" placeholder="Instituição *" required />
                <x-text-input name="degree" :value="old('degree')" placeholder="Grau" />
                <x-text-input name="field_of_study" :value="old('field_of_study')" placeholder="Área de estudo" />
                <x-text-input name="start_date" type="date" :value="old('start_date')" />
                <x-text-input name="end_date" type="date" :value="old('end_date')" />
                <x-primary-button>Adicionar formação</x-primary-button>
            </form>
        </section>

        <section id="experiencia" class="cv-card p-6 sm:p-8">
            <h2 class="font-display text-2xl font-semibold text-ink">Experiência profissional</h2>
            <div class="mt-5 space-y-4">
                @forelse ($candidate->experiences as $experience)
                    <div class="rounded-md border border-line p-4">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                            <div>
                                <h3 class="font-semibold text-ink">{{ $experience->role }} · {{ $experience->company }}</h3>
                                <p class="mt-1 text-xs text-ink-muted">{{ $experience->start_date?->format('m/Y') }} — {{ $experience->is_current ? 'atual' : $experience->end_date?->format('m/Y') }}</p>
                            </div>
                            <form action="{{ route('candidate.experiences.destroy', $experience) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-rose-700 hover:underline">Remover</button>
                            </form>
                        </div>
                        <form action="{{ route('candidate.experiences.update', $experience) }}" method="POST" class="mt-4 grid gap-2 sm:grid-cols-4">
                            @csrf
                            @method('PATCH')
                            <x-text-input name="company" :value="$experience->company" placeholder="Empresa" />
                            <x-text-input name="role" :value="$experience->role" placeholder="Função" />
                            <x-text-input name="start_date" type="date" :value="$experience->start_date?->toDateString()" />
                            <x-primary-button>Atualizar</x-primary-button>
                        </form>
                    </div>
                @empty
                    <p class="text-sm text-ink-muted">Ainda não adicionou experiências.</p>
                @endforelse
            </div>

            <form action="{{ route('candidate.experiences.store') }}" method="POST" class="mt-6 grid gap-3 sm:grid-cols-2">
                @csrf
                <x-text-input name="company" :value="old('company')" placeholder="Empresa *" required />
                <x-text-input name="role" :value="old('role')" placeholder="Função *" required />
                <x-text-input name="start_date" type="date" :value="old('start_date')" />
                <x-text-input name="end_date" type="date" :value="old('end_date')" />
                <x-primary-button>Adicionar experiência</x-primary-button>
            </form>
        </section>

        <section id="portfolio" class="cv-card p-6 sm:p-8">
            <h2 class="font-display text-2xl font-semibold text-ink">Portfólio profissional</h2>
            <div class="mt-5 grid gap-4 sm:grid-cols-2">
                @forelse ($candidate->portfolioProjects as $project)
                    <div class="rounded-md border border-line p-4">
                        <h3 class="font-semibold text-ink">{{ $project->title }}</h3>
                        <p class="mt-1 text-sm text-ink-muted">{{ $project->description }}</p>
                        <div class="mt-3 flex gap-4 text-xs">
                            @if ($project->url && \Illuminate\Support\Str::startsWith($project->url, ['http://', 'https://']))
                                <a href="{{ $project->url }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-accent">Ver projeto</a>
                            @endif
                            @if ($project->repository_url && \Illuminate\Support\Str::startsWith($project->repository_url, ['http://', 'https://']))
                                <a href="{{ $project->repository_url }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-accent">Código</a>
                            @endif
                            <form action="{{ route('candidate.portfolio.destroy', $project) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-semibold text-rose-700">Remover</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-ink-muted">Ainda não adicionou projetos.</p>
                @endforelse
            </div>

            <form action="{{ route('candidate.portfolio.store') }}" method="POST" class="mt-6 grid gap-3 sm:grid-cols-2">
                @csrf
                <x-text-input name="title" :value="old('title')" placeholder="Título do projeto *" required />
                <x-text-input name="technologies" :value="old('technologies')" placeholder="Tecnologias" />
                <x-text-input name="url" type="url" :value="old('url')" placeholder="URL do projeto" />
                <x-text-input name="repository_url" type="url" :value="old('repository_url')" placeholder="URL do repositório" />
                <textarea name="description" rows="2" class="cv-input sm:col-span-2" placeholder="Descrição">{{ old('description') }}</textarea>
                <x-primary-button>Adicionar projeto</x-primary-button>
            </form>
        </section>
    </div>
</x-app-layout>
