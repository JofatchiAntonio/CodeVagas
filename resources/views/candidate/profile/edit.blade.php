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
                    <input type="checkbox" name="available_for_internship" value="1" @checked(old('available_for_internship', $candidate->available_for_internship)) class="rounded-sm border-line/10 text-accent focus:ring-accent">
                    Disponível para estágio
                </label>

                <fieldset id="competencias">
                    <legend class="text-sm font-semibold text-ink">Competências técnicas</legend>
                    <div class="mt-4 grid grid-cols-1 gap-2 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($skills as $skill)
                            <label class="flex cursor-pointer items-center gap-3 rounded-md border border-line/10 bg-ink/5 px-4 py-3 hover:border-accent/40">
                                <input type="checkbox" name="skills[]" value="{{ $skill->id }}" @checked(in_array($skill->id, old('skills', $candidate->skills->pluck('id')->all()))) class="rounded-sm border-line/10 text-accent focus:ring-accent">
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
                    <input id="resume" type="file" name="resume" accept=".pdf,.docx" class="cv-file-input">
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
            <p class="cv-eyebrow">Histórico</p>
            <h2 class="mt-2 font-display text-2xl font-semibold text-ink">Formação académica</h2>
            <div class="mt-6 space-y-4">
                @forelse ($candidate->educations as $education)
                    <div class="rounded-md border border-line/10 bg-paper p-4">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                            <div class="min-w-0">
                                <h3 class="break-words font-semibold text-ink">{{ $education->institution }}</h3>
                                <p class="mt-1 break-words text-sm text-ink-muted">{{ $education->degree }} {{ $education->field_of_study ? '· '.$education->field_of_study : '' }}</p>
                                <p class="mt-1 text-xs text-ink-muted">{{ $education->start_date?->format('m/Y') }} — {{ $education->is_current ? 'atual' : $education->end_date?->format('m/Y') }}</p>
                            </div>
                            <form action="{{ route('candidate.educations.destroy', $education) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="cv-link text-xs text-rose-700">Remover</button>
                            </form>
                        </div>
                        <form action="{{ route('candidate.educations.update', $education) }}" method="POST" class="mt-4 grid gap-4 sm:grid-cols-4">
                            @csrf
                            @method('PATCH')
                            <div class="min-w-0">
                                <x-input-label for="education-institution-{{ $education->id }}" value="Instituição" />
                                <x-text-input id="education-institution-{{ $education->id }}" name="institution" :value="$education->institution" />
                            </div>
                            <div class="min-w-0">
                                <x-input-label for="education-degree-{{ $education->id }}" value="Grau" />
                                <x-text-input id="education-degree-{{ $education->id }}" name="degree" :value="$education->degree" />
                            </div>
                            <div class="min-w-0">
                                <x-input-label for="education-field-{{ $education->id }}" value="Área" />
                                <x-text-input id="education-field-{{ $education->id }}" name="field_of_study" :value="$education->field_of_study" />
                            </div>
                            <div class="flex items-end">
                                <x-primary-button class="w-full justify-center px-3 py-2 text-xs">Atualizar</x-primary-button>
                            </div>
                        </form>
                    </div>
                @empty
                    <p class="text-sm text-ink-muted">Ainda não adicionou formação académica.</p>
                @endforelse
            </div>

            <form action="{{ route('candidate.educations.store') }}" method="POST" class="mt-8 grid gap-4 border-t border-line/10 pt-6 sm:grid-cols-2">
                @csrf
                <div class="min-w-0">
                    <x-input-label for="new-education-institution" value="Instituição *" />
                    <x-text-input id="new-education-institution" name="institution" :value="old('institution')" required />
                </div>
                <div class="min-w-0">
                    <x-input-label for="new-education-degree" value="Grau" />
                    <x-text-input id="new-education-degree" name="degree" :value="old('degree')" />
                </div>
                <div class="min-w-0">
                    <x-input-label for="new-education-field" value="Área de estudo" />
                    <x-text-input id="new-education-field" name="field_of_study" :value="old('field_of_study')" />
                </div>
                <div class="min-w-0">
                    <x-input-label for="new-education-start" value="Início" />
                    <x-text-input id="new-education-start" name="start_date" type="date" :value="old('start_date')" />
                </div>
                <div class="min-w-0">
                    <x-input-label for="new-education-end" value="Fim" />
                    <x-text-input id="new-education-end" name="end_date" type="date" :value="old('end_date')" />
                </div>
                <div class="flex items-end">
                    <x-primary-button class="w-full justify-center sm:w-auto">Adicionar formação</x-primary-button>
                </div>
            </form>
        </section>

        <section id="experiencia" class="cv-card p-6 sm:p-8">
            <p class="cv-eyebrow">Histórico</p>
            <h2 class="mt-2 font-display text-2xl font-semibold text-ink">Experiência profissional</h2>
            <div class="mt-6 space-y-4">
                @forelse ($candidate->experiences as $experience)
                    <div class="rounded-md border border-line/10 bg-paper p-4">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                            <div class="min-w-0">
                                <h3 class="break-words font-semibold text-ink">{{ $experience->role }} · {{ $experience->company }}</h3>
                                <p class="mt-1 text-xs text-ink-muted">{{ $experience->start_date?->format('m/Y') }} — {{ $experience->is_current ? 'atual' : $experience->end_date?->format('m/Y') }}</p>
                            </div>
                            <form action="{{ route('candidate.experiences.destroy', $experience) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="cv-link text-xs text-rose-700">Remover</button>
                            </form>
                        </div>
                        <form action="{{ route('candidate.experiences.update', $experience) }}" method="POST" class="mt-4 grid gap-4 sm:grid-cols-4">
                            @csrf
                            @method('PATCH')
                            <div class="min-w-0">
                                <x-input-label for="experience-company-{{ $experience->id }}" value="Empresa" />
                                <x-text-input id="experience-company-{{ $experience->id }}" name="company" :value="$experience->company" />
                            </div>
                            <div class="min-w-0">
                                <x-input-label for="experience-role-{{ $experience->id }}" value="Função" />
                                <x-text-input id="experience-role-{{ $experience->id }}" name="role" :value="$experience->role" />
                            </div>
                            <div class="min-w-0">
                                <x-input-label for="experience-start-{{ $experience->id }}" value="Início" />
                                <x-text-input id="experience-start-{{ $experience->id }}" name="start_date" type="date" :value="$experience->start_date?->toDateString()" />
                            </div>
                            <div class="flex items-end">
                                <x-primary-button class="w-full justify-center px-3 py-2 text-xs">Atualizar</x-primary-button>
                            </div>
                        </form>
                    </div>
                @empty
                    <p class="text-sm text-ink-muted">Ainda não adicionou experiências.</p>
                @endforelse
            </div>

            <form action="{{ route('candidate.experiences.store') }}" method="POST" class="mt-8 grid gap-4 border-t border-line/10 pt-6 sm:grid-cols-2">
                @csrf
                <div class="min-w-0">
                    <x-input-label for="new-experience-company" value="Empresa *" />
                    <x-text-input id="new-experience-company" name="company" :value="old('company')" required />
                </div>
                <div class="min-w-0">
                    <x-input-label for="new-experience-role" value="Função *" />
                    <x-text-input id="new-experience-role" name="role" :value="old('role')" required />
                </div>
                <div class="min-w-0">
                    <x-input-label for="new-experience-start" value="Início" />
                    <x-text-input id="new-experience-start" name="start_date" type="date" :value="old('start_date')" />
                </div>
                <div class="min-w-0">
                    <x-input-label for="new-experience-end" value="Fim" />
                    <x-text-input id="new-experience-end" name="end_date" type="date" :value="old('end_date')" />
                </div>
                <div class="flex items-end">
                    <x-primary-button class="w-full justify-center sm:w-auto">Adicionar experiência</x-primary-button>
                </div>
            </form>
        </section>

        <section id="portfolio" class="cv-card p-6 sm:p-8">
            <p class="cv-eyebrow">Trabalhos</p>
            <h2 class="mt-2 font-display text-2xl font-semibold text-ink">Portfólio profissional</h2>
            <div class="mt-6 grid gap-4 sm:grid-cols-2">
                @forelse ($candidate->portfolioProjects as $project)
                    <div class="min-w-0 rounded-md border border-line/10 bg-paper p-4">
                        <h3 class="break-words font-semibold text-ink">{{ $project->title }}</h3>
                        <p class="mt-1 break-words text-sm text-ink-muted">{{ $project->description }}</p>
                        <div class="mt-3 flex flex-wrap gap-x-4 gap-y-2 text-xs">
                            @if ($project->url && \Illuminate\Support\Str::startsWith($project->url, ['http://', 'https://']))
                                <a href="{{ $project->url }}" target="_blank" rel="noopener noreferrer" class="cv-link text-xs">Ver projeto</a>
                            @endif
                            @if ($project->repository_url && \Illuminate\Support\Str::startsWith($project->repository_url, ['http://', 'https://']))
                                <a href="{{ $project->repository_url }}" target="_blank" rel="noopener noreferrer" class="cv-link text-xs">Código</a>
                            @endif
                            <form action="{{ route('candidate.portfolio.destroy', $project) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="cv-link text-xs text-rose-700">Remover</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-ink-muted">Ainda não adicionou projetos.</p>
                @endforelse
            </div>

            <form action="{{ route('candidate.portfolio.store') }}" method="POST" class="mt-8 grid gap-4 border-t border-line/10 pt-6 sm:grid-cols-2">
                @csrf
                <div class="min-w-0">
                    <x-input-label for="new-project-title" value="Título do projeto *" />
                    <x-text-input id="new-project-title" name="title" :value="old('title')" required />
                </div>
                <div class="min-w-0">
                    <x-input-label for="new-project-technologies" value="Tecnologias" />
                    <x-text-input id="new-project-technologies" name="technologies" :value="old('technologies')" />
                </div>
                <div class="min-w-0">
                    <x-input-label for="new-project-url" value="URL do projeto" />
                    <x-text-input id="new-project-url" name="url" type="url" :value="old('url')" />
                </div>
                <div class="min-w-0">
                    <x-input-label for="new-project-repository" value="URL do repositório" />
                    <x-text-input id="new-project-repository" name="repository_url" type="url" :value="old('repository_url')" />
                </div>
                <div class="min-w-0 sm:col-span-2">
                    <x-input-label for="new-project-description" value="Descrição" />
                    <textarea id="new-project-description" name="description" rows="2" class="cv-input">{{ old('description') }}</textarea>
                </div>
                <div class="flex items-end sm:col-span-2">
                    <x-primary-button>Adicionar projeto</x-primary-button>
                </div>
            </form>
        </section>
    </div>
</x-app-layout>
