<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">{{ __('Central de administração') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="rounded-md bg-green-50 p-4 text-sm text-green-800">{{ session('success') }}</div>
            @endif

            <a class="cv-link text-sm font-semibold" href="{{ route('admin.learning.courses.index') }}">Gerir cursos do YouTube &rarr;</a>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-semibold mb-4">Empresas por verificar ({{ $pendingCompanies->count() }})</h3>
                    @if($pendingCompanies->isEmpty())
                        <p class="text-sm text-gray-500">Sem pedidos pendentes.</p>
                    @else
                        <div class="space-y-4">
                            @foreach($pendingCompanies as $company)
                                <div class="border rounded p-4">
                                    <p class="font-semibold">{{ $company->company_name }}</p>
                                    <p class="text-sm text-gray-500">{{ $company->user?->email }} · {{ $company->sector ?: 'Setor não indicado' }}</p>
                                    @if($company->verification_documents)
                                        <p class="text-xs text-gray-500">Documentos:</p>
                                        <ul class="mt-1 space-y-1">
                                            @foreach($company->verification_documents as $index => $document)
                                                <li>
                                                    <a class="text-sm underline text-accent"
                                                       href="{{ $company->document_urls[$index] ?? '#' }}"
                                                       target="_blank" rel="noopener noreferrer">
                                                        Abrir documento {{ $loop->iteration }}
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                    <div class="mt-3 flex flex-wrap gap-3 items-start">
                                        <form method="POST" action="{{ route('admin.companies.approve', $company) }}" class="flex flex-wrap gap-3 items-center">
                                            @csrf
                                            @method('PATCH')
                                            @if($company->verification_documents)
                                                <label class="text-sm text-gray-700 dark:text-gray-300">
                                                    <input type="checkbox" name="documents_reviewed" value="1" required>
                                                    Documentos analisados
                                                </label>
                                            @endif
                                            <x-primary-button>{{ __('Aprovar') }}</x-primary-button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.companies.reject', $company) }}" class="flex gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <input type="text" name="notes" required placeholder="Motivo"
                                                   class="text-sm rounded border-gray-300 dark:bg-gray-700">
                                            <x-danger-button type="submit">{{ __('Rejeitar') }}</x-danger-button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-semibold mb-4">Vagas em moderação ({{ $pendingJobs->count() }})</h3>
                    @if($pendingJobs->isEmpty())
                        <p class="text-sm text-gray-500">Sem vagas pendentes.</p>
                    @else
                        <div class="space-y-4">
                            @foreach($pendingJobs as $job)
                                <div class="border rounded p-4">
                                    <p class="font-semibold">{{ $job->title }}</p>
                                    <p class="text-sm text-gray-500">{{ $job->company?->company_name }} · {{ $job->location }}</p>
                                    <div class="mt-3 flex flex-wrap gap-3 items-start">
                                        <form method="POST" action="{{ route('admin.jobs.approve', $job) }}">
                                            @csrf
                                            @method('PATCH')
                                            <x-primary-button>{{ __('Aprovar') }}</x-primary-button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.jobs.reject', $job) }}" class="flex gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <input type="text" name="notes" required placeholder="Motivo"
                                                   class="text-sm rounded border-gray-300 dark:bg-gray-700">
                                            <x-danger-button type="submit">{{ __('Rejeitar') }}</x-danger-button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-semibold mb-4">Denúncias por analisar ({{ $pendingReports->count() }})</h3>
                    @if($pendingReports->isEmpty())
                        <p class="text-sm text-gray-500">Sem denúncias pendentes.</p>
                    @else
                        <div class="space-y-4">
                            @foreach($pendingReports as $report)
                                <div class="border rounded p-4">
                                    <p class="font-semibold">{{ $report->job?->title }}</p>
                                    <p class="text-sm">Motivo: {{ $report->reason }}</p>
                                    @if($report->details)
                                        <p class="text-sm text-gray-500">{{ $report->details }}</p>
                                    @endif
                                    <form method="POST" action="{{ route('admin.reports.resolve', $report) }}" class="mt-3 flex flex-wrap gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" class="text-sm rounded border-gray-300 dark:bg-gray-700">
                                            <option value="reviewed">Analisada</option>
                                            <option value="dismissed">Arquivada</option>
                                        </select>
                                        <input type="text" name="notes" placeholder="Notas de resolução"
                                               class="text-sm rounded border-gray-300 dark:bg-gray-700">
                                        <x-primary-button type="submit">{{ __('Guardar') }}</x-primary-button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-semibold mb-4">Registo de atividade</h3>
                    @if($auditLogs->isEmpty())
                        <p class="text-sm text-gray-500">Sem registos.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead>
                                    <tr>
                                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Data</th>
                                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Ação</th>
                                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Utilizador</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                    @foreach($auditLogs as $log)
                                        <tr>
                                            <td class="px-3 py-2">{{ $log->created_at?->format('d/m/Y H:i') }}</td>
                                            <td class="px-3 py-2">{{ $log->action }}</td>
                                            <td class="px-3 py-2">{{ $log->user?->email ?: 'Sistema' }}</td>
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
