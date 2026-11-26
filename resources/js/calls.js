import Alpine from 'alpinejs';

/**
 * Botões "Iniciar chamada" na conversa.
 */
Alpine.data('startCall', (config) => ({
    starting: false,
    error: '',

    async begin(type) {
        if (this.starting) {
            return;
        }

        this.starting = true;
        this.error = '';

        try {
            const response = await fetch(config.storeUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': config.csrfToken,
                },
                body: JSON.stringify({ application_id: config.applicationId, type }),
            });

            const data = await response.json().catch(() => ({}));

            if (! response.ok) {
                this.error = data.message ?? 'Não foi possível iniciar a chamada.';

                return;
            }

            window.location.assign(data.redirect);
        } catch (error) {
            this.error = 'Não foi possível contactar o servidor.';
        } finally {
            this.starting = false;
        }
    },
}));

/**
 * Notificação global de chamada recebida.
 */
Alpine.data('incomingCall', (config) => ({
    call: null,
    busy: false,
    error: '',

    init() {
        if (! window.Echo) {
            return;
        }

        window.Echo.private(`user.${config.userId}`)
            .listen('.call.incoming', (event) => {
                if (! this.call) {
                    this.call = event;
                }
            });
    },

    async respond(action) {
        if (! this.call || this.busy) {
            return;
        }

        this.busy = true;
        this.error = '';

        try {
            const response = await fetch(`/calls/${this.call.id}/${action}`, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': config.csrfToken,
                },
            });

            const data = await response.json().catch(() => ({}));

            if (! response.ok) {
                if (response.status === 409) {
                    this.call = null;

                    return;
                }

                this.error = data.message ?? 'Não foi possível responder à chamada.';

                return;
            }

            if (action === 'accept') {
                window.location.assign(data.redirect);
            } else {
                this.call = null;
            }
        } catch (error) {
            this.error = 'Não foi possível contactar o servidor.';
        } finally {
            this.busy = false;
        }
    },
}));

/**
 * Sala de chamada: negociação WebRTC sobre os canais WebSocket do Reverb.
 */
Alpine.data('callRoom', (config) => ({
    config,
    status: 'ringing',
    message: config.isCaller
        ? 'A aguardar que a outra pessoa aceite...'
        : 'A preparar a chamada...',
    micEnabled: true,
    cameraEnabled: config.type === 'video',
    ended: false,
    localStream: null,
    remoteStream: null,
    peer: null,
    presence: null,
    members: [],
    pendingCandidates: [],

    async init() {
        if (! navigator.mediaDevices?.getUserMedia) {
            this.fail('O seu navegador não suporta chamadas WebRTC.');

            return;
        }

        try {
            this.localStream = await navigator.mediaDevices.getUserMedia({
                audio: true,
                video: config.type === 'video'
                    ? { width: { ideal: 1280 }, height: { ideal: 720 } }
                    : false,
            });
        } catch (error) {
            this.fail('Não foi possível aceder ao microfone/câmara. Verifique as permissões do navegador.');

            return;
        }

        if (this.$refs.localVideo) {
            this.$refs.localVideo.srcObject = this.localStream;
        }

        this.localStream.getAudioTracks().forEach((track) => {
            track.enabled = this.micEnabled;
        });
        this.localStream.getVideoTracks().forEach((track) => {
            track.enabled = this.cameraEnabled;
        });

        this.connectSignaling();
    },

    connectSignaling() {
        if (! window.Echo) {
            this.fail('O servidor de sinalização não está disponível.');

            return;
        }

        window.Echo.private(`call.${config.callId}`)
            .listen('.call.accepted', () => {
                if (! this.ended) {
                    this.message = 'Chamada aceite. A estabelecer a ligação...';
                }
            })
            .listen('.call.rejected', () => {
                this.finish('A chamada foi recusada.', config.conversationUrl);
            })
            .listen('.call.ended', () => {
                this.finish('A chamada terminou.', config.conversationUrl);
            });

        this.presence = window.Echo.join(`call.${config.callId}`)
            .here((users) => {
                this.members = users;
                this.checkPeers();
            })
            .joining((user) => {
                this.members.push(user);
                this.checkPeers();
            })
            .leaving(() => {
                if (! this.ended && ['connecting', 'connected'].includes(this.status)) {
                    this.finish('A outra pessoa saiu da chamada.', config.conversationUrl);
                }
            })
            .listenForWhisper('offer', (data) => this.receiveOffer(data))
            .listenForWhisper('answer', (data) => this.receiveAnswer(data))
            .listenForWhisper('ice-candidate', (data) => this.receiveCandidate(data))
            .listenForWhisper('hangup', () => {
                this.finish('A chamada terminou.', config.conversationUrl);
            });
    },

    bothPresent() {
        return this.members.some((member) => member.id === config.callerId)
            && this.members.some((member) => member.id === config.receiverId);
    },

    async checkPeers() {
        if (! config.isCaller || this.peer || this.ended || ! this.bothPresent()) {
            return;
        }

        this.status = 'connecting';
        this.message = 'A estabelecer a ligação...';

        try {
            await this.createOffer();
        } catch (error) {
            this.fail('Não foi possível iniciar a ligação WebRTC.');
        }
    },

    createPeerConnection() {
        if (this.peer) {
            return this.peer;
        }

        const peer = new RTCPeerConnection({ iceServers: config.iceServers });

        this.localStream.getTracks().forEach((track) => {
            peer.addTrack(track, this.localStream);
        });

        peer.ontrack = (event) => {
            this.remoteStream = event.streams[0] ?? new MediaStream([event.track]);

            if (this.$refs.remoteVideo) {
                this.$refs.remoteVideo.srcObject = this.remoteStream;
            }

            this.status = 'connected';
            this.message = '';
        };

        peer.onicecandidate = (event) => {
            if (event.candidate) {
                this.whisper('ice-candidate', {
                    candidate: {
                        candidate: event.candidate.candidate,
                        sdpMid: event.candidate.sdpMid,
                        sdpMLineIndex: event.candidate.sdpMLineIndex,
                        usernameFragment: event.candidate.usernameFragment,
                    },
                });
            }
        };

        peer.onconnectionstatechange = () => {
            if (peer.connectionState === 'failed') {
                this.message = 'A ligação falhou. A tentar recuperar...';

                if (typeof peer.restartIce === 'function') {
                    peer.restartIce();
                }
            } else if (peer.connectionState === 'disconnected') {
                this.message = 'Ligação instável. A aguardar a rede...';
            }
        };

        this.peer = peer;

        return peer;
    },

    async createOffer() {
        const peer = this.createPeerConnection();
        const offer = await peer.createOffer();

        await peer.setLocalDescription(offer);

        this.whisper('offer', {
            sdp: { type: peer.localDescription.type, sdp: peer.localDescription.sdp },
        });
        this.message = 'A aguardar resposta...';
    },

    async receiveOffer(data) {
        if (this.ended || ! data?.sdp) {
            return;
        }

        try {
            const peer = this.createPeerConnection();

            await peer.setRemoteDescription(data.sdp);
            await this.flushCandidates();

            const answer = await peer.createAnswer();

            await peer.setLocalDescription(answer);

            this.status = 'connecting';
            this.message = 'A ligar...';

            this.whisper('answer', {
                sdp: { type: peer.localDescription.type, sdp: peer.localDescription.sdp },
            });
        } catch (error) {
            this.fail('Não foi possível aceitar a ligação WebRTC.');
        }
    },

    async receiveAnswer(data) {
        if (this.ended || ! data?.sdp || ! this.peer) {
            return;
        }

        try {
            await this.peer.setRemoteDescription(data.sdp);
            await this.flushCandidates();
        } catch (error) {
            this.fail('Não foi possível concluir a ligação WebRTC.');
        }
    },

    async receiveCandidate(data) {
        if (! data?.candidate) {
            return;
        }

        if (! this.peer || ! this.peer.remoteDescription) {
            this.pendingCandidates.push(data.candidate);

            return;
        }

        try {
            await this.peer.addIceCandidate(data.candidate);
        } catch (error) {
            // Candidatos tardios podem ser ignorados com segurança.
        }
    },

    async flushCandidates() {
        const candidates = this.pendingCandidates.splice(0);

        for (const candidate of candidates) {
            try {
                await this.peer.addIceCandidate(candidate);
            } catch (error) {
                // Ignora candidatos que já não são válidos.
            }
        }
    },

    whisper(event, payload) {
        this.presence?.whisper(event, { ...payload, from: config.userId });
    },

    toggleMic() {
        this.micEnabled = ! this.micEnabled;
        this.localStream?.getAudioTracks().forEach((track) => {
            track.enabled = this.micEnabled;
        });
    },

    toggleCamera() {
        this.cameraEnabled = ! this.cameraEnabled;
        this.localStream?.getVideoTracks().forEach((track) => {
            track.enabled = this.cameraEnabled;
        });
    },

    async endCall() {
        if (this.ended) {
            return;
        }

        this.whisper('hangup', {});

        try {
            await fetch(`/calls/${config.callId}/end`, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': config.csrfToken,
                },
            });
        } catch (error) {
            // A limpeza local acontece mesmo que o servidor não responda.
        }

        this.finish('Chamada terminada.', config.conversationUrl);
    },

    finish(message, url) {
        if (this.ended) {
            return;
        }

        this.ended = true;
        this.status = 'ended';
        this.message = message;

        this.localStream?.getTracks().forEach((track) => track.stop());
        this.peer?.close();
        window.Echo?.leave(`call.${config.callId}`);

        window.setTimeout(() => window.location.assign(url), 1200);
    },

    fail(message) {
        this.status = 'error';
        this.message = message;
    },
}));
