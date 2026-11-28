<x-app-layout>
    <x-slot name="header">
        <p class="cv-eyebrow">Administração</p>
        <h2 class="mt-3 font-display text-3xl font-semibold tracking-tight text-ink sm:text-4xl">Central de moderação</h2>
        <p class="mt-3 max-w-2xl text-sm leading-relaxed text-ink-muted">
            Acompanhe os pedidos de verificação, as vagas em moderação, as denúncias e a atividade recente da plataforma.
        </p>
    </x-slot>

    <div class="cv-container pt-10">
        @if (session('success'))
            <div role="status" class="cv-badge cv-badge-success px-4 py-3 text-sm">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div role="alert" class="cv-alert-danger mt-4">
                <p class="font-semibold">Não foi possível concluir a ação.</p>
                <ul class="mt-2 list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section aria-label="Resumo da moderação" class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="cv-card cv-card-hover p-5">
                <p class="cv-eyebrow">Verificação</p>
                <p class="mt-4 font-display text-4xl font-semibold tracking-tight text-ink">{{ $pendingCompanies->count() }}</p>
                <p class="mt-2 text-xs text-ink-muted">Empresas por verificar</p>
            </div>
            <div class="cv-card cv-card-hover p-5">
                <p class="cv-eyebrow">Moderação</p>
                <p class="mt-4 font-display text-4xl font-semibold tracking-tight text-ink">{{ $pendingJobs->count() }}</p>
                <p class="mt-2 text-xs text-ink-muted">Vagas pendentes</p>
            </div>
            <div class="cv-card cv-card-hover p-5">
                <p class="cv-eyebrow">Denúncias</p>
                <p class="mt-4 font-display text-4xl font-semibold tracking-tight text-ink">{{ $pendingReports->count() }}</p>
                <p class="mt-2 text-xs text-ink-muted">Por analisar</p>
            </div>
            <div class="cv-card cv-card-hover p-5">
                <p class="cv-eyebrow">Histórico</p>
                <p class="mt-4 font-display text-4xl font-semibold tracking-tight text-ink">{{ $auditLogs->count() }}</p>
                <p class="mt-2 text-xs text-ink-muted">Registos recentes</p>
            </div>
        </section>

        <div class="mt-8 flex flex-wrap items-center justify-between gap-4 border-b border-line/10 pb-6">
            <div>
                <p class="cv-eyebrow">Atalhos</p>
                <p class="mt-2 text-sm text-ink-muted">Gerir cursos e materiais de aprendizagem importados.</p>
            </div>
            <a class="cv-btn cv-btn-ghost" href="{{ route('admin.learning.courses.index') }}">
                Gerir cursos do YouTube <span aria-hidden="true">&rarr;</span>
            </a>
        </div>

        <div class="mt-6 grid gap-6 lg:grid-cols-2">
            <section class="cv-card min-w-0 p-6">
                <div class="flex flex-wrap items-start justify-between gap-4 border-b border-line/10 pb-4">
                    <div>
                        <p class="cv-eyebrow">Verificação</p>
                        <h3 class="mt-2 font-display text-xl font-semibold tracking-tight text-ink">Empresas por verificar</h3>
                    </div>
                    <span class="cv-badge cv-badge-warning">{{ $pendingCompanies->count() }} pendente(s)</span>
                </div>

                @if ($pendingCompanies->isEmpty())
                    <p class="mt-6 rounded-md border border-dashed border-line/10 bg-paper px-4 py-8 text-center text-sm text-ink-muted">
                        Sem pedidos pendentes.
                    </p>
                @else
                    <div class="mt-5 space-y-4">
                        @foreach ($pendingCompanies as $company)
                            <article class="rounded-md border border-line/10 bg-paper p-4">
                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <div>
                                        <h4 class="break-words font-semibold text-ink">{{ $company->company_name }}</h4>
                                        <p class="mt-1 break-words text-xs text-ink-muted">
                                            {{ $company->user?->email }} · {{ $company->sector ?: 'Setor não indicado' }}
                                        </p>
                                    </div>
                                    <span class="cv-badge cv-badge-neutral">Pendente</span>
                                </div>

                                @if ($company->verification_documents)
                                    <div class="mt-4">
                                        <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-ink-muted">Documentos</p>
                                        <ul class="mt-2 flex flex-wrap gap-2">
                                            @foreach ($company->verification_documents as $index => $document)
                                                <li>
                                                    <a class="cv-badge cv-badge-accent"
                                                       href="{{ $company->document_urls[$index] ?? '#' }}"
                                                       target="_blank" rel="noopener noreferrer">
                                                        Abrir documento {{ $loop->iteration }} <span aria-hidden="true">&nearr;</span>
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <div class="mt-4 flex flex-col gap-3 border-t border-line/10 pt-4 md:flex-row md:items-end">
                                    <form method="POST" action="{{ route('admin.companies.approve', $company) }}" class="flex flex-wrap items-center gap-3">
                                        @csrf
                                        @method('PATCH')
                                        @if ($company->verification_documents)
                                            <label class="flex items-center gap-2 text-xs font-semibold text-ink">
                                                <input type="checkbox" name="documents_reviewed" value="1"
                                                       class="rounded border-line/10 text-accent focus:ring-accent" required>
                                                Documentos analisados
                                            </label>
                                        @endif
                                        <x-primary-button class="px-4 py-2 text-xs">Aprovar</x-primary-button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.companies.reject', $company) }}" class="flex flex-1 flex-wrap gap-2 md:justify-end">
                                        @csrf
                                        @method('PATCH')
                                        <input type="text" name="notes" required placeholder="Motivo da rejeição"
                                               class="min-w-0 flex-1 rounded-md border-line/10 bg-paper text-xs text-ink shadow-sm placeholder:text-ink-muted/60 focus:border-accent focus:ring-accent">
                                        <x-danger-button class="px-4 py-2 text-xs">Rejeitar</x-danger-button>
                                    </form>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>

            <section class="cv-card min-w-0 p-6">
                <div class="flex flex-wrap items-start justify-between gap-4 border-b border-line/10 pb-4">
                    <div>
                        <p class="cv-eyebrow">Moderação</p>
                        <h3 class="mt-2 font-display text-xl font-semibold tracking-tight text-ink">Vagas em moderação</h3>
                    </div>
                    <span class="cv-badge cv-badge-warning">{{ $pendingJobs->count() }} pendente(s)</span>
                </div>

                @if ($pendingJobs->isEmpty())
                    <p class="mt-6 rounded-md border border-dashed border-line/10 bg-paper px-4 py-8 text-center text-sm text-ink-muted">
                        Sem vagas pendentes.
                    </p>
                @else
                    <div class="mt-5 space-y-4">
                        @foreach ($pendingJobs as $job)
                            <article class="rounded-md border border-line/10 bg-paper p-4">
                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <div>
                                        <h4 class="break-words font-semibold text-ink">{{ $job->title }}</h4>
                                        <p class="mt-1 break-words text-xs text-ink-muted">
                                            {{ $job->company?->company_name }} · {{ $job->location ?: 'Localização não indicada' }}
                                        </p>
                                    </div>
                                    <span class="cv-badge cv-badge-neutral">Em análise</span>
                                </div>

                                <div class="mt-4 flex flex-col gap-3 border-t border-line/10 pt-4 md:flex-row md:items-end">
                                    <form method="POST" action="{{ route('admin.jobs.approve', $job) }}">
                                        @csrf
                                        @method('PATCH')
                                        <x-primary-button class="px-4 py-2 text-xs">Aprovar</x-primary-button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.jobs.reject', $job) }}" class="flex flex-1 flex-wrap gap-2 md:justify-end">
                                        @csrf
                                        @method('PATCH')
                                        <input type="text" name="notes" required placeholder="Motivo da rejeição"
                                               class="min-w-0 flex-1 rounded-md border-line/10 bg-paper text-xs text-ink shadow-sm placeholder:text-ink-muted/60 focus:border-accent focus:ring-accent">
                                        <x-danger-button class="px-4 py-2 text-xs">Rejeitar</x-danger-button>
                                    </form>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>

        <div class="mt-6 grid gap-6 lg:grid-cols-2">
            <section class="cv-card min-w-0 p-6">
                <div class="flex flex-wrap items-start justify-between gap-4 border-b border-line/10 pb-4">
                    <div>
                        <p class="cv-eyebrow">Denúncias</p>
                        <h3 class="mt-2 font-display text-xl font-semibold tracking-tight text-ink">Denúncias por analisar</h3>
                    </div>
                    <span class="cv-badge cv-badge-warning">{{ $pendingReports->count() }} pendente(s)</span>
                </div>

                @if ($pendingReports->isEmpty())
                    <p class="mt-6 rounded-md border border-dashed border-line/10 bg-paper px-4 py-8 text-center text-sm text-ink-muted">
                        Sem denúncias pendentes.
                    </p>
                @else
                    <div class="mt-5 space-y-4">
                        @foreach ($pendingReports as $report)
                            <article class="rounded-md border border-line/10 bg-paper p-4">
                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <div>
                                        <h4 class="break-words font-semibold text-ink">{{ $report->job?->title }}</h4>
                                        @if ($report->details)
                                            <p class="mt-1 break-words text-xs leading-relaxed text-ink-muted">{{ $report->details }}</p>
                                        @endif
                                    </div>
                                    <span class="cv-badge cv-badge-danger">{{ $report->reason }}</span>
                                </div>

                                <form method="POST" action="{{ route('admin.reports.resolve', $report) }}" class="mt-4 flex flex-col gap-3 border-t border-line/10 pt-4 md:flex-row md:items-end">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status"
                                            class="rounded-md border-line/10 bg-paper text-xs text-ink shadow-sm focus:border-accent focus:ring-accent">
                                        <option value="reviewed">Analisada</option>
                                        <option value="dismissed">Arquivada</option>
                                    </select>
                                    <input type="text" name="notes" placeholder="Notas de resolução"
                                           class="min-w-0 flex-1 rounded-md border-line/10 bg-paper text-xs text-ink shadow-sm placeholder:text-ink-muted/60 focus:border-accent focus:ring-accent">
                                    <x-primary-button class="px-4 py-2 text-xs">Guardar</x-primary-button>
                                </form>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>

            <section class="cv-card min-w-0 p-6">
                <div class="flex flex-wrap items-start justify-between gap-4 border-b border-line/10 pb-4">
                    <div>
                        <p class="cv-eyebrow">Histórico</p>
                        <h3 class="mt-2 font-display text-xl font-semibold tracking-tight text-ink">Registo de atividade</h3>
                    </div>
                    <span class="cv-badge cv-badge-neutral">{{ $auditLogs->count() }} registo(s)</span>
                </div>

                @if ($auditLogs->isEmpty())
                    <p class="mt-6 rounded-md border border-dashed border-line/10 bg-paper px-4 py-8 text-center text-sm text-ink-muted">
                        Sem registos.
                    </p>
                @else
                    <div class="mt-5 overflow-x-auto">
                        <table class="min-w-full divide-y divide-line text-left text-sm">
                            <thead>
                                <tr class="text-[11px] font-semibold uppercase tracking-[0.18em] text-ink-muted">
                                    <th scope="col" class="px-3 py-2 font-semibold">Data</th>
                                    <th scope="col" class="px-3 py-2 font-semibold">Ação</th>
                                    <th scope="col" class="px-3 py-2 font-semibold">Utilizador</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-line">
                                @foreach ($auditLogs as $log)
                                    <tr class="transition hover:bg-ink/5">
                                        <td class="whitespace-nowrap px-3 py-2.5 text-xs text-ink-muted">{{ $log->created_at?->format('d/m/Y H:i') }}</td>
                                        <td class="px-3 py-2.5 font-medium text-ink">{{ $log->action }}</td>
                                        <td class="px-3 py-2.5 text-xs text-ink-muted">{{ $log->user?->email ?: 'Sistema' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>
