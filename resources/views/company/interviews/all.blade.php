<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="cv-eyebrow">Agenda de recrutamento</p>
            <h1 class="mt-3 font-display text-3xl font-semibold tracking-tight text-ink sm:text-4xl">Entrevistas</h1>
            <p class="mt-2 text-sm text-ink-muted">Todas as entrevistas agendadas para as vagas da sua empresa.</p>
        </div>
    </x-slot>

    <div class="cv-container space-y-8 pt-10">
        <section class="cv-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-line/10 bg-ink/5 text-xs uppercase tracking-[0.14em] text-ink-muted">
                        <tr>
                            <th class="px-5 py-4">Data</th>
                            <th class="px-5 py-4">Candidato</th>
                            <th class="px-5 py-4">Vaga</th>
                            <th class="px-5 py-4">Estado</th>
                            <th class="px-5 py-4">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($interviews as $interview)
                            <tr>
                                <td class="px-5 py-4">{{ $interview->scheduled_at?->format('d/m/Y H:i') }}</td>
                                <td class="px-5 py-4 font-semibold text-ink">{{ $interview->application->candidate->user->name }}</td>
                                <td class="px-5 py-4 text-ink-muted">{{ $interview->job->title }}</td>
                                <td class="px-5 py-4">
                                    <span class="cv-badge {{ $interview->status === 'scheduled' ? 'cv-badge-success' : 'cv-badge-neutral' }}">
                                        {{ ucfirst($interview->status) }}
                                    </span>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex flex-wrap items-center gap-3">
                                        <a href="{{ route('company.jobs.interviews.index', [$interview->job, $interview->application]) }}" class="cv-link">Gerir</a>
                                        <a href="{{ route('company.jobs.show', $interview->job) }}" class="cv-link">Vaga</a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-12 text-center text-ink-muted">Ainda não existem entrevistas agendadas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <p class="text-xs text-ink-muted">Para agendar uma nova entrevista, abra a vaga e escolha o candidato pretendido.</p>

        <div>{{ $interviews->links() }}</div>
    </div>
</x-app-layout>
