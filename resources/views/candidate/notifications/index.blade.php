<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="cv-eyebrow">Atualizações das empresas</p>
                <h1 class="mt-3 font-display text-3xl font-semibold tracking-tight text-ink sm:text-4xl">Notificações</h1>
                <p class="mt-2 text-sm text-ink-muted">Decisões, novas vagas e convites para entrevista.</p>
            </div>
            @if ($notifications->whereNull('read_at')->isNotEmpty())
                <form action="{{ route('candidate.notifications.read-all') }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="text-sm font-semibold text-accent hover:text-accent-strong">Marcar todas como lidas</button>
                </form>
            @endif
        </div>
    </x-slot>

    <div class="cv-container space-y-5 pt-10">
        @if (session('success'))
            <div role="status" class="cv-badge cv-badge-success px-4 py-3 text-sm">{{ session('success') }}</div>
        @endif

        @forelse ($notifications as $notification)
            <article class="cv-card p-6 sm:p-8">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <span class="cv-badge {{ $notification->read_at ? 'cv-badge-neutral' : 'cv-badge-accent' }}">
                            {{ $notification->read_at ? 'Lida' : 'Nova' }}
                        </span>
                        <h2 class="mt-4 font-display text-xl font-semibold text-ink">{{ $notification->title }}</h2>
                        <p class="mt-2 text-sm leading-6 text-ink-muted">{{ $notification->body }}</p>
                    </div>
                    <div class="flex flex-col items-start gap-3 sm:items-end">
                        <time class="text-sm text-ink-muted" datetime="{{ $notification->created_at->toIso8601String() }}">{{ $notification->created_at->format('d/m/Y') }}</time>
                        @if (! $notification->read_at)
                            <form action="{{ route('candidate.notifications.read', $notification) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="text-xs font-semibold text-accent hover:underline">Marcar como lida</button>
                            </form>
                        @endif
                    </div>
                </div>
            </article>
        @empty
            <div class="cv-card border-dashed px-6 py-16 text-center">
                <p class="cv-eyebrow">Sem notificações</p>
                <h2 class="mt-4 font-display text-2xl font-semibold text-ink">Ainda não há novidades</h2>
                <p class="mx-auto mt-2 max-w-md text-sm text-ink-muted">Quando houver decisões sobre candidaturas ou convites para entrevista, os avisos aparecem aqui.</p>
                <a href="{{ route('candidate.applications.my') }}" class="cv-btn cv-btn-primary mt-7">Ver candidaturas</a>
            </div>
        @endforelse

        {{ $notifications->links() }}

        @if ($applications->isNotEmpty())
            <section class="pt-6">
                <h2 class="font-display text-xl font-semibold text-ink">Histórico de decisões</h2>
                <div class="mt-4 grid gap-3">
                    @foreach ($applications as $application)
                        <div class="cv-card flex flex-col gap-2 p-4 sm:flex-row sm:items-center sm:justify-between">
                            <span class="text-sm text-ink">{{ $application->job?->title ?? 'Vaga indisponível' }}</span>
                            <span class="cv-badge {{ $application->status === 'approved' ? 'cv-badge-success' : 'cv-badge-danger' }}">
                                {{ $application->status === 'approved' ? 'Aceito' : 'Rejeitado' }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-app-layout>
