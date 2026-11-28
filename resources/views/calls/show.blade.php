<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="cv-eyebrow">{{ $call->type === 'video' ? 'Videochamada' : 'Chamada de voz' }}</p>
            <h1 class="mt-3 font-display text-3xl font-semibold tracking-tight text-ink sm:text-4xl">
                {{ $peer->name }}
            </h1>
            <p class="mt-2 text-sm text-ink-muted">Candidatura à vaga "{{ $call->application->job->title }}".</p>
        </div>
    </x-slot>

    <div
        class="cv-container pt-10"
        x-data='callRoom(@js([
            "callId" => $call->id,
            "applicationId" => $call->application_id,
            "userId" => auth()->id(),
            "callerId" => $call->caller_id,
            "receiverId" => $call->receiver_id,
            "isCaller" => $call->caller_id === auth()->id(),
            "type" => $call->type,
            "iceServers" => $iceServers,
            "csrfToken" => csrf_token(),
            "conversationUrl" => route(auth()->user()->role === 'company' ? 'company.messages.show' : 'candidate.messages.show', $call->application_id),
        ]))'
    >
        <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_18rem]">
            <section class="cv-card overflow-hidden">
                <div class="relative aspect-video bg-ink">
                    <video
                        x-ref="remoteVideo"
                        autoplay
                        playsinline
                        class="h-full w-full"
                        :class="config.type === 'video' ? 'object-cover' : 'absolute h-px w-px opacity-0'"
                    ></video>

                    <div
                        x-show="status !== 'connected'"
                        class="absolute inset-0 flex flex-col items-center justify-center gap-4 bg-ink text-surface"
                    >
                        <div class="flex h-20 w-20 items-center justify-center rounded-full bg-white/10 font-display text-2xl font-semibold">
                            {{ strtoupper(substr($peer->name, 0, 2)) }}
                        </div>
                        <p class="px-6 text-center text-sm text-white/70" x-text="message">{{ $call->caller_id === auth()->id() ? 'A aguardar que a outra pessoa aceite...' : 'A preparar a chamada...' }}</p>
                        <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-accent"></span>
                    </div>

                    @if ($call->type === 'video')
                        <div class="absolute bottom-4 right-4 h-24 w-40 overflow-hidden rounded-md border border-white/30 bg-black sm:h-32 sm:w-48">
                            <video x-ref="localVideo" autoplay muted playsinline class="h-full w-full object-cover"></video>
                        </div>
                    @else
                        <video x-ref="localVideo" autoplay muted playsinline class="hidden"></video>
                    @endif
                </div>

                <div class="flex flex-wrap items-center justify-between gap-4 border-t border-line/10 px-6 py-5">
                    <div>
                        <p class="text-sm font-semibold text-ink">{{ $peer->name }}</p>
                        <p class="text-xs text-ink-muted" x-text="status === 'connected' ? 'Ligação estabelecida' : message"></p>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <button
                            type="button"
                            @click="toggleMic()"
                            class="cv-btn cv-btn-ghost px-4 py-2"
                            :aria-pressed="micEnabled"
                        >
                            <span x-text="micEnabled ? 'Silenciar microfone' : 'Ativar microfone'">Silenciar microfone</span>
                        </button>

                        @if ($call->type === 'video')
                            <button
                                type="button"
                                @click="toggleCamera()"
                                class="cv-btn cv-btn-ghost px-4 py-2"
                                :aria-pressed="cameraEnabled"
                            >
                                <span x-text="cameraEnabled ? 'Desligar câmara' : 'Ligar câmara'">Desligar câmara</span>
                            </button>
                        @endif

                        <button
                            type="button"
                            @click="endCall()"
                            class="cv-btn bg-rose-700 px-4 py-2 text-white hover:bg-rose-800"
                        >
                            Terminar chamada
                        </button>
                    </div>
                </div>
            </section>

            <aside class="cv-card h-fit p-5">
                <p class="cv-eyebrow">Antes de começar</p>
                <ul class="mt-4 space-y-3 text-sm text-ink-muted">
                    <li>O áudio e o vídeo são enviados diretamente entre navegadores (WebRTC).</li>
                    <li>O WebSocket apenas encaminha a sinalização da ligação.</li>
                    <li>Se a ligação falhar, confirme as permissões de microfone e câmara.</li>
                    <li>Em redes restritivas é necessário configurar um servidor TURN.</li>
                </ul>

                <a href="{{ route(auth()->user()->role === 'company' ? 'company.messages.show' : 'candidate.messages.show', $call->application_id) }}" class="cv-btn cv-btn-quiet mt-6 w-full">
                    Voltar à conversa
                </a>
            </aside>
        </div>
    </div>
</x-app-layout>
