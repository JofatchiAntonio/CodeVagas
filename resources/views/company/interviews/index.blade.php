<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">{{ __('Entrevistas') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <p class="mb-4 text-sm">
                        Candidato: <strong>{{ $application->candidate->user->name }}</strong> ·
                        Vaga: <strong>{{ $job->title }}</strong>
                    </p>

                    @if (session('success'))
                        <div class="mb-4 rounded-md bg-green-50 p-4 text-sm text-green-800">{{ session('success') }}</div>
                    @endif

                    <div class="mb-4">
                        <a href="{{ route('company.jobs.interviews.create', [$job, $application]) }}" class="cv-btn cv-btn-primary">
                            {{ __('Nova entrevista') }}
                        </a>
                        <a class="ml-3 underline text-sm" href="{{ route('company.jobs.show', $job) }}">{{ __('Voltar à vaga') }}</a>
                    </div>

                    @if($interviews->isEmpty())
                        <p class="text-sm text-gray-500">Ainda não há entrevistas agendadas.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead>
                                    <tr>
                                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Data</th>
                                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Duração</th>
                                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Local</th>
                                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Estado</th>
                                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Ações</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                    @foreach($interviews as $interview)
                                        <tr>
                                            <td class="px-3 py-2">{{ $interview->scheduled_at?->format('d/m/Y H:i') ?? 'Por agendar' }}</td>
                                            <td class="px-3 py-2">{{ $interview->duration_minutes }} min</td>
                                            <td class="px-3 py-2">{{ $interview->meeting_url ?: $interview->location ?: '—' }}</td>
                                            <td class="px-3 py-2">{{ ucfirst($interview->status) }}</td>
                                            <td class="px-3 py-2">
                                                <div class="flex items-center gap-3">
                                                    <a class="underline" href="{{ route('company.jobs.interviews.edit', [$job, $application, $interview]) }}">{{ __('Gerir') }}</a>
                                                    <form method="POST" action="{{ route('company.jobs.interviews.destroy', [$job, $application, $interview]) }}">
                                                        @csrf
                                                        @method('DELETE')
                                                        <x-danger-button type="submit" onclick="return confirm('Remover esta entrevista?')">{{ __('Remover') }}</x-danger-button>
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
</x-app-layout>
