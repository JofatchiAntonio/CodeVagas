<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="cv-eyebrow">Comunicação</p>
            <h1 class="mt-3 font-display text-3xl font-semibold tracking-tight text-ink sm:text-4xl">
                @if (auth()->user()->role === 'company')
                    {{ $application->candidate->user->name }}
                @else
                    {{ $application->job->company->company_name ?? 'Empresa' }}
                @endif
            </h1>
            <p class="mt-2 text-sm text-ink-muted">Candidatura à vaga "{{ $application->job->title }}".</p>
        </div>
    </x-slot>

    <div class="cv-container space-y-8 pt-10">
        @if (session('success'))
            <div role="status" class="cv-badge cv-badge-success px-4 py-3 text-sm">{{ session('success') }}</div>
        @endif

        <div class="flex flex-wrap gap-3">
            <a href="{{ route(auth()->user()->role === 'company' ? 'company.messages.index' : 'candidate.messages.index') }}" class="cv-btn cv-btn-ghost">Todas as conversas</a>
            @if (auth()->user()->role === 'company')
                <a href="{{ route('company.candidates.show', $application->candidate) }}" class="cv-btn cv-btn-quiet">Ver perfil do candidato</a>
            @else
                <a href="{{ route('candidate.jobs.index') }}" class="cv-btn cv-btn-quiet">Ver vagas</a>
            @endif
        </div>

        <div
            class="cv-card p-6 sm:p-8"
            x-data='startCall(@js([
                "storeUrl" => route("calls.store"),
                "applicationId" => $application->id,
                "csrfToken" => csrf_token(),
            ]))'
        >
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="cv-eyebrow">Chamadas</p>
                    <p class="mt-2 text-sm text-ink-muted">
                        Fale em tempo real com
                        {{ auth()->user()->role === 'company' ? $application->candidate->user->name : ($application->job->company->company_name ?? 'a empresa') }}.
                    </p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <button type="button" @click="begin('audio')" :disabled="starting" class="cv-btn cv-btn-ghost">
                        Chamada de voz
                    </button>
                    <button type="button" @click="begin('video')" :disabled="starting" class="cv-btn cv-btn-primary">
                        Videochamada
                    </button>
                </div>
            </div>
            <p x-show="error" x-text="error" x-cloak class="mt-3 text-sm text-rose-700"></p>
        </div>

        <section class="cv-card p-6 sm:p-8">
            <div class="space-y-4">
                @forelse ($application->messages as $message)
                    <div class="flex {{ $message->sender_id === auth()->id() ? 'justify-end' : 'justify-start' }}">
                        <div class="min-w-0 max-w-[85%] rounded-md border border-line/10 px-4 py-3 sm:max-w-xl">
                            <p class="break-words text-xs font-semibold text-ink-muted">{{ $message->sender->name }}</p>
                            <p class="mt-1 break-words whitespace-pre-line text-sm text-ink">{{ $message->body }}</p>
                            <p class="mt-2 text-xs text-ink-muted">{{ $message->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-sm text-ink-muted">Ainda não há mensagens. Envie a primeira mensagem.</p>
                @endforelse
            </div>

            <form action="{{ route(auth()->user()->role === 'company' ? 'company.messages.store' : 'candidate.messages.store', $application) }}" method="POST" class="mt-8 space-y-3">
                @csrf
                <x-input-label for="body" value="Nova mensagem" />
                <textarea id="body" name="body" rows="4" maxlength="2000" required class="cv-input" placeholder="Escreva a sua mensagem...">{{ old('body') }}</textarea>
                <x-input-error :messages="$errors->get('body')" class="mt-2" />
                <x-primary-button>Enviar mensagem</x-primary-button>
            </form>
        </section>
    </div>
</x-app-layout>
