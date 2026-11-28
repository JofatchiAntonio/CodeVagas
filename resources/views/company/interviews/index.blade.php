<x-app-layout>
    <x-slot name="header">
        <a class="cv-link text-sm" href="{{ route('company.jobs.show', $job) }}">&larr; Voltar à vaga</a>
        <p class="cv-eyebrow mt-3">Agenda de recrutamento</p>
        <h1 class="mt-3 font-display text-3xl font-semibold tracking-tight text-ink sm:text-4xl">Entrevistas</h1>
        <p class="mt-2 break-words text-sm text-ink-muted">
            {{ $application->candidate->user->name }} · {{ $job->title }}
        </p>
    </x-slot>

    <div class="cv-container space-y-6 pt-10">
        @if (session('success'))
            <div role="status" class="cv-badge cv-badge-success px-4 py-3 text-sm">{{ session('success') }}</div>
        @endif

        <section class="cv-card overflow-hidden">
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-line/10 p-6 sm:p-8">
                <div>
                    <p class="cv-eyebrow">Marcação</p>
                    <h2 class="mt-2 font-display text-xl font-semibold text-ink">Entrevistas agendadas</h2>
                </div>
                <a href="{{ route('company.jobs.interviews.create', [$job, $application]) }}" class="cv-btn cv-btn-primary px-4 py-2 text-xs">
                    Nova entrevista <span aria-hidden="true">&rarr;</span>
                </a>
            </div>

            @if ($interviews->isEmpty())
                <div class="px-6 py-14 text-center sm:px-8">
                    <p class="cv-eyebrow">Sem agenda</p>
                    <p class="mt-3 text-sm text-ink-muted">Ainda não há entrevistas agendadas para este candidato.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-line/10 bg-ink/5 text-xs uppercase tracking-[0.14em] text-ink-muted">
                            <tr>
                                <th scope="col" class="px-5 py-4 font-semibold">Data</th>
                                <th scope="col" class="px-5 py-4 font-semibold">Duração</th>
                                <th scope="col" class="px-5 py-4 font-semibold">Local / link</th>
                                <th scope="col" class="px-5 py-4 font-semibold">Estado</th>
                                <th scope="col" class="px-5 py-4 font-semibold">Ações</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line/10">
                            @foreach ($interviews as $interview)
                                <tr class="transition hover:bg-ink/5">
                                    <td class="whitespace-nowrap px-5 py-4 text-ink">{{ $interview->scheduled_at?->format('d/m/Y H:i') ?? 'Por agendar' }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-ink-muted">{{ $interview->duration_minutes }} min</td>
                                    <td class="px-5 py-4">
                                        @if ($interview->meeting_url)
                                            <a class="cv-link break-words" href="{{ $interview->meeting_url }}" target="_blank" rel="noopener noreferrer">Reunião online <span aria-hidden="true">&nearr;</span></a>
                                        @else
                                            <span class="break-words text-ink-muted">{{ $interview->location ?: '—' }}</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4">
                                        <span class="cv-badge {{ $interview->status === 'scheduled' ? 'cv-badge-success' : 'cv-badge-neutral' }}">
                                            {{ ucfirst($interview->status) }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="flex flex-wrap items-center gap-3">
                                            <a class="cv-link text-xs" href="{{ route('company.jobs.interviews.edit', [$job, $application, $interview]) }}">Gerir</a>
                                            <form method="POST" action="{{ route('company.jobs.interviews.destroy', [$job, $application, $interview]) }}">
                                                @csrf
                                                @method('DELETE')
                                                <x-danger-button type="submit" class="px-3 py-2 text-xs" onclick="return confirm('Remover esta entrevista?')">Remover</x-danger-button>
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
