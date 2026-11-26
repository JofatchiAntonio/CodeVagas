# Chamadas de voz e vídeo (WebRTC + WebSocket)

As conversas entre empresas e candidatos permitem iniciar **chamadas de voz** e **videochamadas** em tempo real.

- **WebRTC** transporta o áudio/vídeo diretamente entre os navegadores (peer-to-peer).
- **Laravel Reverb** fornece o servidor **WebSocket** usado apenas para sinalização (convite, aceitação, SDP, ICE e fim da chamada).

## Configuração

As dependências já estão instaladas (`laravel/reverb`, `laravel-echo`, `pusher-js`). Para um ambiente novo:

```bash
composer install
npm install
php artisan migrate
npm run build
```

No `.env` (ver `.env.example`):

```dotenv
BROADCAST_CONNECTION=reverb

REVERB_APP_ID=
REVERB_APP_KEY=
REVERB_APP_SECRET=
REVERB_HOST=localhost
REVERB_PORT=8080
REVERB_SCHEME=http

VITE_REVERB_APP_KEY="${REVERB_APP_KEY}"
VITE_REVERB_HOST="${REVERB_HOST}"
VITE_REVERB_PORT="${REVERB_PORT}"
VITE_REVERB_SCHEME="${REVERB_SCHEME}"
```

Para gerar novas credenciais Reverb:

```bash
php artisan reverb:install
```

### Servidores ICE (STUN/TURN)

Por omissão é usado `stun:stun.l.google.com:19302`. Em redes com NAT restritivo é **necessário** um servidor TURN:

```dotenv
WEBRTC_STUN_SERVERS="stun:stun.l.google.com:19302"
WEBRTC_TURN_URL="turn:turn.exemplo.com:3478"
WEBRTC_TURN_USERNAME="utilizador"
WEBRTC_TURN_CREDENTIAL="segredo"
```

## Executar em desenvolvimento

São necessários três processos:

```bash
php artisan serve        # aplicação Laravel
php artisan reverb:start # servidor WebSocket (porta 8080)
npm run dev              # assets Vite
```

> `getUserMedia()` só funciona em `localhost` ou em contexto HTTPS. Em produção, use `REVERB_SCHEME=https` e um proxy/WSS.

## Como usar

1. Abrir uma conversa em **Mensagens**.
2. Clicar em **Chamada de voz** ou **Videochamada**.
3. Quem inicia é encaminhado para a sala e vê "A aguardar que a outra pessoa aceite...".
4. Quem recebe vê uma notificação no canto inferior direito com **Aceitar** / **Recusar**.
5. Após aceitar, ambos são ligados. Os controlos permitem silenciar o microfone, desligar a câmara e terminar a chamada.

## Arquitetura

| Elemento | Finalidade |
| --- | --- |
| `calls` | Registo da chamada (`caller`, `receiver`, `type`, `status`, início/fim) |
| `App\Events\IncomingCall` | Aviso no canal privado `user.{id}` |
| `App\Events\CallAccepted`, `CallRejected`, `CallEnded` | Estado no canal privado `call.{id}` |
| `presence-call.{id}` | Presença dos participantes e *whispers* WebRTC (`offer`, `answer`, `ice-candidate`, `hangup`) |
| Gates `view-call` / `answer-call` | Autorização da sala, resposta e canais WebSocket |
| `resources/js/calls.js` | Componentes Alpine: `startCall`, `incomingCall`, `callRoom` |

Os eventos usam `ShouldBroadcastNow` porque a sinalização não pode esperar por um *queue worker*.

## Segurança

- Apenas os dois participantes da candidatura podem criar, ver, aceitar, recusar ou terminar uma chamada.
- As rotas HTTP usam `auth`, `verified` e o limitador `throttle:calls`.
- A autorização dos canais privados/presença usa os mesmos gates (`routes/channels.php`).
- O WebSocket **nunca** transporta media; apenas SDP/ICE e eventos de estado.

## Testes

```bash
php artisan test --filter='CallTest|CallChannelTest'
```
