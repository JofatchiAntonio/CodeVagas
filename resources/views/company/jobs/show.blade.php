<x-app-layout>
    <x-slot name="header">
        <a class="cv-link text-sm" href="{{ route('company.jobs.index') }}">&larr; Minhas vagas</a>
        <p class="cv-eyebrow mt-3">Detalhe da vaga</p>
        <h1 class="mt-3 break-words font-display text-3xl font-semibold tracking-tight text-ink sm:text-4xl">
            {{ $job->title }}
        </h1>
        <p class="mt-2 break-words text-sm text-ink-muted">{{ $job->company->company_name }}</p>
    </x-slot>

    <div class="cv-container space-y-6 pt-10">
        @if (session('success'))
            <div role="status" class="cv-badge cv-badge-success px-4 py-3 text-sm">{{ session('success') }}</div>
        @endif

        <section class="cv-card min-w-0 p-6 sm:p-8">
            <div class="flex flex-wrap items-start justify-between gap-4 border-b border-line/10 pb-5">
                <div class="min-w-0">
                    <div class="flex flex-wrap gap-2">
                        <span class="cv-badge {{ $job->status === 'open' ? 'cv-badge-success' : 'cv-badge-neutral' }}">
                            {{ ucfirst($job->status) }}
                        </span>
                        <span class="cv-badge {{ $job->moderation_status === 'approved' ? 'cv-badge-accent' : 'cv-badge-warning' }}">
                            {{ ucfirst(str_replace('_', ' ', $job->moderation_status)) }}
                        </span>
                        @if ($job->experience_level)
                            <span class="cv-badge cv-badge-neutral">{{ ucfirst(str_replace('_', ' ', $job->experience_level)) }}</span>
                        @endif
                    </div>
                    <p class="mt-4 break-words text-sm text-ink-muted">
                        {{ $job->location ?: 'Localização não indicada' }} ·
                        {{ ucfirst(str_replace('_', ' ', $job->work_mode ?? '')) }}
                        @if ($job->salary_min || $job->salary_max)
                            · {{ number_format($job->salary_min ?? 0, 2, ',', ' ') }} –
                            {{ number_format($job->salary_max ?? 0, 2, ',', ' ') }} {{ $job->salary_currency }}
                        @endif
                    </p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('company.jobs.edit', $job) }}" class="cv-btn cv-btn-primary px-4 py-2 text-xs">Editar</a>
                    @if ($job->status === 'open')
                        <form method="POST" action="{{ route('company.jobs.close', $job) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="cv-btn cv-btn-ghost px-4 py-2 text-xs" onclick="return confirm('Encerrar esta vaga? As candidaturas permanecem consultáveis.')">Encerrar vaga</button>
                        </form>
                    @endif
                    <form method="POST" action="{{ route('company.jobs.destroy', $job) }}">
                        @csrf
                        @method('DELETE')
                        <x-danger-button type="submit" class="px-4 py-2 text-xs" onclick="return confirm('Tem a certeza?')">Eliminar</x-danger-button>
                    </form>
                </div>
            </div>

            <div class="mt-6 grid gap-6 md:grid-cols-2">
                <div class="min-w-0">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-ink-muted">Descrição</p>
                    <p class="mt-2 whitespace-pre-line text-sm leading-7 text-ink">{{ $job->description }}</p>
                </div>
                @if ($job->requirements)
                    <div class="min-w-0">
                        <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-ink-muted">Requisitos</p>
                        <p class="mt-2 whitespace-pre-line break-words text-sm leading-7 text-ink">{{ $job->requirements }}</p>
                    </div>
                @endif
                @if ($job->benefits)
                    <div class="min-w-0 md:col-span-2">
                        <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-ink-muted">Benefícios</p>
                        <p class="mt-2 whitespace-pre-line break-words text-sm leading-7 text-ink">{{ $job->benefits }}</p>
                    </div>
                @endif
            </div>
        </section>

        <section class="cv-card overflow-hidden">
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-line/10 p-6 sm:p-8">
                <div>
                    <p class="cv-eyebrow">Pipeline</p>
                    <h2 class="mt-2 font-display text-xl font-semibold text-ink">Candidaturas ({{ $applications->count() }})</h2>
                </div>
            </div>

            @if ($applications->isEmpty())
                <div class="px-6 py-14 text-center sm:px-8">
                    <p class="text-sm text-ink-muted">Ainda não há candidaturas.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-line/10 bg-ink/5 text-xs uppercase tracking-[0.14em] text-ink-muted">
                            <tr>
                                <th scope="col" class="px-5 py-4 font-semibold">Candidato</th>
                                <th scope="col" class="px-5 py-4 font-semibold">Compatibilidade</th>
                                <th scope="col" class="px-5 py-4 font-semibold">Estado</th>
                                <th scope="col" class="px-5 py-4 font-semibold">Data</th>
                                <th scope="col" class="px-5 py-4 font-semibold">Ações</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line/10">
                            @foreach ($applications as $application)
                                @php
                                    $match = $explanations[$application->id];
                                    $interview = $application->interviews
                                        ->whereIn('status', ['scheduled', 'completed'])
                                        ->sortByDesc('scheduled_at')
                                        ->first();
                                @endphp
                                <tr class="transition hover:bg-ink/5">
                                    <td class="min-w-0 px-5 py-4">
                                        <a class="cv-link break-words" href="{{ route('company.candidates.show', $application->candidate) }}">
                                            {{ $application->candidate->user->name }}
                                        </a>
                                        @if ($application->candidate->user->email)
                                            <div class="mt-1 break-words text-xs text-ink-muted">
                                                <a class="cv-link" href="mailto:{{ $application->candidate->user->email }}">{{ $application->candidate->user->email }}</a>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4">
                                        <span class="font-semibold text-ink">{{ number_format($match['score'], 0) }}%</span>
                                        <div class="mt-1 max-w-xs break-words text-xs text-ink-muted">{{ $match['message'] }}</div>
                                    </td>
                                    <td class="px-5 py-4">
                                        <span class="cv-badge cv-badge-neutral">{{ ucfirst(str_replace('_', ' ', $application->status)) }}</span>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-ink-muted">{{ $application->created_at->format('d/m/Y H:i') }}</td>
                                    <td class="px-5 py-4">
                                        <div class="flex min-w-0 flex-wrap items-center gap-2">
                                            @if ($application->candidate->resume_path && isset($cvUrls[$application->id]))
                                                <a class="cv-link text-xs" href="{{ $cvUrls[$application->id] }}" target="_blank" rel="noopener noreferrer">Ver CV</a>
                                            @else
                                                <span class="text-xs text-ink-muted">Sem CV</span>
                                            @endif
                                            <a class="cv-link text-xs" href="{{ route('company.messages.show', $application) }}">Mensagens</a>
                                            <a class="cv-link text-xs" href="{{ route('company.jobs.interviews.index', [$job, $application]) }}">Entrevistas</a>
                                            @if ($interview)
                                                <a class="cv-link text-xs" href="{{ route('company.jobs.interviews.edit', [$job, $application, $interview]) }}">Última entrevista</a>
                                            @endif
                                            <form method="POST" action="{{ route('company.jobs.applications.update', [$job, $application]) }}" class="flex flex-wrap items-center gap-2">
                                                @csrf
                                                @method('PATCH')
                                                <select name="status" class="cv-input inline-block w-auto py-1.5 text-xs" aria-label="Estado da candidatura">
                                                    @foreach (['approved' => 'Aceite', 'rejected' => 'Rejeitado'] as $value => $label)
                                                        <option value="{{ $value }}" @selected($application->status === $value)>{{ $label }}</option>
                                                    @endforeach
                                                </select>
                                                <x-primary-button class="px-3 py-1.5 text-xs">Atualizar</x-primary-button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
