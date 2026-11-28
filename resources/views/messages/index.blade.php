<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="cv-eyebrow">Comunicação</p>
            <h1 class="mt-3 font-display text-3xl font-semibold tracking-tight text-ink sm:text-4xl">Mensagens</h1>
            <p class="mt-2 text-sm text-ink-muted">
                @if (auth()->user()->role === 'company')
                    Converse apenas com candidatos que se candidataram às suas vagas.
                @else
                    Converse com as empresas sobre as suas candidaturas.
                @endif
            </p>
        </div>
    </x-slot>

    <div class="cv-container space-y-8 pt-10">
        @if (session('success'))
            <div role="status" class="cv-badge cv-badge-success px-4 py-3 text-sm">{{ session('success') }}</div>
        @endif

        @if ($unread > 0)
            <div class="cv-badge cv-badge-accent px-4 py-3 text-sm">{{ $unread }} {{ $unread === 1 ? 'mensagem por ler' : 'mensagens por ler' }}</div>
        @endif

        <div class="cv-card overflow-hidden">
            <div class="border-b border-line/10 bg-ink/5 px-6 py-4 text-xs font-semibold uppercase tracking-[0.16em] text-ink-muted">
                Conversas
            </div>
            <div class="divide-y divide-line">
                @forelse ($applications as $application)
                    @php
                        $last = $application->messages->last();
                        $counterpart = auth()->user()->role === 'company'
                            ? $application->candidate->user->name
                            : ($application->job->company->company_name ?? 'Empresa');
                        $unreadCount = $application->messages
                            ->filter(fn ($message): bool => $message->read_at === null && $message->sender_id !== auth()->id())
                            ->count();
                    @endphp
                    <a href="{{ route(auth()->user()->role === 'company' ? 'company.messages.show' : 'candidate.messages.show', $application) }}" class="flex flex-col gap-2 px-6 py-5 transition hover:bg-ink/5 sm:flex-row sm:items-center sm:justify-between">
                        <div class="min-w-0">
                            <p class="font-semibold text-ink">{{ $counterpart }}</p>
                            <p class="text-xs text-ink-muted">{{ $application->job->title }}</p>
                            <p class="mt-1 truncate text-sm text-ink-muted">
                                {{ $last ? $last->body : 'Ainda não há mensagens nesta conversa.' }}
                            </p>
                        </div>
                        <div class="flex shrink-0 items-center gap-3">
                            @if ($last)
                                <span class="text-xs text-ink-muted">{{ $last->created_at->format('d/m/Y H:i') }}</span>
                            @endif
                            @if ($unreadCount > 0)
                                <span class="cv-badge cv-badge-accent">{{ $unreadCount }}</span>
                            @endif
                        </div>
                    </a>
                @empty
                    <p class="px-6 py-12 text-center text-sm text-ink-muted">
                        @if (auth()->user()->role === 'company')
                            Ainda não tem candidaturas. As conversas aparecem aqui quando receber uma candidatura.
                        @else
                            Ainda não tem candidaturas. As conversas aparecem aqui quando se candidatar a uma vaga.
                        @endif
                    </p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
