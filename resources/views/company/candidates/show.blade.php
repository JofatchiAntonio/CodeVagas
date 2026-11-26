<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">{{ __('Perfil do candidato') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-semibold">{{ $candidate->user->name }}</h3>
                    @if($candidate->headline)<p class="text-sm text-gray-500">{{ $candidate->headline }}</p>@endif
                    @if($candidate->location)<p class="mt-1 text-sm text-gray-500">{{ $candidate->location }}</p>@endif
                    <p class="mt-2 text-sm">{{ $candidate->user->email }}</p>
                    @if($candidate->phone)<p class="text-sm">{{ $candidate->phone }}</p>@endif
                    <p class="mt-2 text-sm">
                        <a href="mailto:{{ $candidate->user->email }}" class="underline">Enviar e-mail</a>
                    </p>

                    <div class="mt-4 flex flex-wrap gap-3">
                        @if ($application)
                            <a href="{{ route('company.messages.show', $application) }}" class="cv-btn cv-btn-primary">Enviar mensagem</a>
                        @endif
                        @if ($cvUrl)
                            <a href="{{ $cvUrl }}" target="_blank" rel="noopener noreferrer" class="cv-btn cv-btn-ghost">Ver CV</a>
                        @endif
                    </div>

                    @if($candidate->skills->isNotEmpty())
                        <div class="mt-4 flex flex-wrap gap-2">
                            @foreach($candidate->skills as $skill)
                                <span class="text-xs rounded bg-gray-100 dark:bg-gray-700 px-2 py-1">{{ $skill->name }}</span>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            @if($candidate->bio)
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <h4 class="font-semibold">Sobre</h4>
                        <p class="mt-2 whitespace-pre-line">{{ $candidate->bio }}</p>
                    </div>
                </div>
            @endif

            @if($candidate->educations->isNotEmpty())
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <h4 class="font-semibold">Formação</h4>
                        <ul class="mt-3 space-y-3">
                            @foreach($candidate->educations as $education)
                                <li>
                                    <strong>{{ $education->degree ?? $education->title ?? 'Formação' }}</strong>
                                    <span class="text-sm text-gray-500">{{ $education->institution }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            @if($candidate->experiences->isNotEmpty())
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <h4 class="font-semibold">Experiência</h4>
                        <ul class="mt-3 space-y-3">
                            @foreach($candidate->experiences as $experience)
                                <li>
                                    <strong>{{ $experience->role ?? 'Experiência' }}</strong>
                                    <span class="text-sm text-gray-500">{{ $experience->company }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            @if($candidate->portfolioProjects->isNotEmpty())
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <h4 class="font-semibold">Portfólio</h4>
                        <ul class="mt-3 space-y-3">
                            @foreach($candidate->portfolioProjects as $project)
                                <li>
                                    <strong>{{ $project->title }}</strong>
                                    @if($project->url && Str::startsWith($project->url, ['http://', 'https://']))
                                        <a class="ml-2 underline text-sm" href="{{ $project->url }}" target="_blank" rel="noopener noreferrer">Ver projeto</a>
                                    @endif
                                    @if($project->description)<p class="text-sm text-gray-500">{{ $project->description }}</p>@endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            @foreach(['portfolio_url' => 'Portfólio', 'github_url' => 'GitHub', 'linkedin_url' => 'LinkedIn'] as $field => $label)
                @if($candidate->{$field} && Str::startsWith($candidate->{$field}, ['http://', 'https://']))
                    <a class="underline text-sm" href="{{ $candidate->{$field} }}" target="_blank" rel="noopener noreferrer">{{ $label }}</a>
                @endif
            @endforeach
        </div>
    </div>
</x-app-layout>
