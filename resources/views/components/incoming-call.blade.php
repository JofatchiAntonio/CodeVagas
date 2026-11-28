@auth
    <div
        x-data='incomingCall(@js([
            "userId" => auth()->id(),
            "csrfToken" => csrf_token(),
        ]))'
        x-cloak
        class="fixed bottom-4 right-4 z-50 w-full max-w-sm px-4 sm:px-0"
    >
        <div x-show="call" role="alertdialog" aria-live="assertive" class="cv-card border-accent/40 p-5 shadow-lift">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="cv-eyebrow">Chamada recebida</p>
                    <p class="mt-2 font-display text-lg font-semibold text-ink" x-text="call?.caller_name"></p>
                    <p class="mt-1 text-xs text-ink-muted" x-text="call?.type === 'video' ? 'Videochamada' : 'Chamada de voz'"></p>
                </div>
                <button type="button" @click="call = null" aria-label="Fechar notificação" class="text-ink-muted hover:text-ink">
                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z" />
                    </svg>
                </button>
            </div>

            <p class="mt-3 text-sm text-ink-muted" x-text="call?.job_title ? 'Sobre a vaga: ' + call.job_title : ''"></p>
            <p x-show="error" x-text="error" class="mt-3 text-xs text-rose-700"></p>

            <div class="mt-5 flex gap-2">
                <button type="button" @click="respond('reject')" :disabled="busy" class="cv-btn cv-btn-ghost flex-1">Recusar</button>
                <button type="button" @click="respond('accept')" :disabled="busy" class="cv-btn cv-btn-primary flex-1">Aceitar</button>
            </div>
        </div>
    </div>
@endauth
