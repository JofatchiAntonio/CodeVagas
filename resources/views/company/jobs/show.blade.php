<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Vaga: {{ $job->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100 space-y-6">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ $job->company->company_name }}</p>
                            <h3 class="text-lg font-semibold">{{ $job->title }}</h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                {{ $job->location }} · {{ ucfirst(str_replace('_', ' ', $job->work_mode ?? '')) }}
                                @if($job->salary_min || $job->salary_max)
                                    · {{ number_format($job->salary_min ?? 0, 2, ',', ' ') }} –
                                    {{ number_format($job->salary_max ?? 0, 2, ',', ' ') }} {{ $job->salary_currency }}
                                @endif
                                @if($job->experience_level)
                                    · {{ ucfirst(str_replace('_', ' ', $job->experience_level)) }}
                                @endif
                            </p>
                            <p class="mt-2 text-xs">
                                Estado: <strong>{{ $job->status }}</strong> ·
                                Moderação: <strong>{{ $job->moderation_status }}</strong>
                            </p>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <a href="{{ route('company.jobs.edit', $job) }}" class="cv-btn cv-btn-primary">{{ __('Editar') }}</a>
                            @if ($job->status === 'open')
                                <form method="POST" action="{{ route('company.jobs.close', $job) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="cv-btn cv-btn-ghost" onclick="return confirm('Encerrar esta vaga? As candidaturas permanecem consultáveis.')">Encerrar vaga</button>
                                </form>
                            @endif
                            <form method="POST" action="{{ route('company.jobs.destroy', $job) }}">
                                @csrf
                                @method('DELETE')
                                <x-danger-button type="submit" onclick="return confirm('Tem a certeza?')">{{ __('Eliminar') }}</x-danger-button>
                            </form>
                        </div>
                    </div>

                    @if (session('success'))
                        <div class="rounded-md bg-green-50 p-4 text-sm text-green-800">{{ session('success') }}</div>
                    @endif

                    <div class="prose dark:prose-invert max-w-none">
                        <p>{{ $job->description }}</p>
                    </div>

                    @if($job->requirements)
                        <div>
                            <h4 class="font-semibold">Requisitos</h4>
                            <p class="whitespace-pre-line">{{ $job->requirements }}</p>
                        </div>
                    @endif

                    @if($job->benefits)
                        <div>
                            <h4 class="font-semibold">Benefícios</h4>
                            <p class="whitespace-pre-line">{{ $job->benefits }}</p>
                        </div>
                    @endif

                    <div>
                        <h4 class="font-semibold mb-2">Candidaturas ({{ $applications->count() }})</h4>
                        @if($applications->isEmpty())
                            <p class="text-sm text-gray-500">Ainda não há candidaturas.</p>
                        @else
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                    <thead>
                                        <tr>
                                            <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Candidato</th>
                                            <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Compatibilidade</th>
                                            <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Estado</th>
                                            <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Data</th>
                                            <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Ações</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                        @foreach($applications as $application)
                                            @php
                                                $match = $explanations[$application->id];
                                                $interview = $application->interviews
                                                    ->whereIn('status', ['scheduled', 'completed'])
                                                    ->sortByDesc('scheduled_at')
                                                    ->first();
                                            @endphp
                                            <tr>
                                                <td class="px-3 py-2">
                                                    <a class="underline" href="{{ route('company.candidates.show', $application->candidate) }}">
                                                        {{ $application->candidate->user->name }}
                                                    </a>
                                                    @if($application->candidate->user->email)
                                                        <div class="text-xs text-gray-500">
                                                            <a href="mailto:{{ $application->candidate->user->email }}" class="underline">{{ $application->candidate->user->email }}</a>
                                                        </div>
                                                    @endif
                                                </td>
                                                <td class="px-3 py-2">
                                                    <span class="font-semibold">{{ number_format($match['score'], 0) }}%</span>
                                                    <div class="text-xs text-gray-500">{{ $match['message'] }}</div>
                                                </td>
                                                <td class="px-3 py-2">{{ ucfirst(str_replace('_', ' ', $application->status)) }}</td>
                                                <td class="px-3 py-2">{{ $application->created_at->format('d/m/Y H:i') }}</td>
                                                <td class="px-3 py-2">
                                                    <div class="flex flex-wrap gap-2 items-center">
                                                        @if($application->candidate->resume_path && isset($cvUrls[$application->id]))
                                                            <a class="underline text-sm" href="{{ $cvUrls[$application->id] }}" target="_blank" rel="noopener noreferrer">Ver CV</a>
                                                        @else
                                                            <span class="text-xs text-gray-400">Sem CV</span>
                                                        @endif
                                                        <a class="underline text-sm" href="{{ route('company.messages.show', $application) }}">Mensagens</a>
                                                        <a class="underline text-sm" href="{{ route('company.jobs.interviews.index', [$job, $application]) }}">Entrevistas</a>
                                                        @if($interview)
                                                            <a class="underline text-sm" href="{{ route('company.jobs.interviews.edit', [$job, $application, $interview]) }}">Última entrevista</a>
                                                        @endif
                                                        <form method="POST" action="{{ route('company.jobs.applications.update', [$job, $application]) }}">
                                                            @csrf
                                                            @method('PATCH')
                                                            <select name="status" class="text-sm rounded border-gray-300 dark:bg-gray-700">
                                                                @foreach(['approved' => 'Aceite', 'rejected' => 'Rejeitado'] as $value => $label)
                                                                    <option value="{{ $value }}" @selected($application->status === $value)>{{ $label }}</option>
                                                                @endforeach
                                                            </select>
                                                            <x-primary-button class="ml-1">{{ __('Atualizar') }}</x-primary-button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
