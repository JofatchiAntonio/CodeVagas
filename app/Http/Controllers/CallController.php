<?php

namespace App\Http\Controllers;

use App\Events\CallAccepted;
use App\Events\CallEnded;
use App\Events\CallRejected;
use App\Events\IncomingCall;
use App\Http\Requests\StoreCallRequest;
use App\Models\Application;
use App\Models\Call;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CallController extends Controller
{
    public function store(StoreCallRequest $request): JsonResponse
    {
        $application = Application::findOrFail($request->validated('application_id'));

        Gate::authorize('view-application', $application);

        $receiver = $application->recipientFor(auth()->user());
        abort_unless($receiver !== null, 404);

        abort_if(
            $application->calls()->where('caller_id', auth()->id())->ringing()->exists(),
            409,
            'Já existe uma chamada em curso nesta conversa.',
        );

        $call = $application->calls()->create([
            'caller_id' => auth()->id(),
            'receiver_id' => $receiver->id,
            'type' => $request->validated('type'),
            'status' => Call::STATUS_RINGING,
        ]);

        IncomingCall::dispatch($call);

        return response()->json([
            'id' => $call->id,
            'redirect' => route('calls.show', $call),
        ], 201);
    }

    public function show(Call $call): View
    {
        Gate::authorize('view-call', $call);

        $call->loadMissing(['caller', 'receiver', 'application.job']);

        return view('calls.show', [
            'call' => $call,
            'peer' => $call->peerFor(auth()->user()),
            'iceServers' => $this->iceServers(),
        ]);
    }

    public function accept(Call $call): JsonResponse
    {
        Gate::authorize('answer-call', $call);
        abort_unless($call->status === Call::STATUS_RINGING, 409, 'Esta chamada já não está disponível.');

        $call->forceFill([
            'status' => Call::STATUS_ACTIVE,
            'started_at' => now(),
        ])->save();

        CallAccepted::dispatch($call);

        return response()->json(['redirect' => route('calls.show', $call)]);
    }

    public function reject(Call $call): JsonResponse
    {
        Gate::authorize('answer-call', $call);
        abort_unless($call->status === Call::STATUS_RINGING, 409, 'Esta chamada já não está disponível.');

        $call->forceFill([
            'status' => Call::STATUS_REJECTED,
            'ended_at' => now(),
        ])->save();

        CallRejected::dispatch($call);

        return response()->json(['redirect' => $this->conversationUrl($call)]);
    }

    public function end(Call $call): JsonResponse
    {
        Gate::authorize('view-call', $call);
        abort_if($call->ended_at !== null, 409, 'Esta chamada já foi terminada.');

        $call->forceFill([
            'status' => $call->started_at === null ? Call::STATUS_MISSED : Call::STATUS_COMPLETED,
            'ended_at' => now(),
        ])->save();

        CallEnded::dispatch($call);

        return response()->json(['redirect' => $this->conversationUrl($call)]);
    }

    private function conversationUrl(Call $call): string
    {
        $route = auth()->user()->role === 'company'
            ? 'company.messages.show'
            : 'candidate.messages.show';

        return route($route, $call->application_id);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function iceServers(): array
    {
        $servers = [['urls' => config('webrtc.stun')]];

        $turn = config('webrtc.turn');

        if (! empty($turn['urls'])) {
            $servers[] = array_filter($turn);
        }

        return $servers;
    }
}
