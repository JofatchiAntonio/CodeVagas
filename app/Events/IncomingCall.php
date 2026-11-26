<?php

namespace App\Events;

use App\Models\Call;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class IncomingCall implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public Call $call) {}

    public function broadcastOn(): Channel
    {
        return new PrivateChannel('user.'.$this->call->receiver_id);
    }

    public function broadcastAs(): string
    {
        return 'call.incoming';
    }

    /**
     * @return array<string, mixed>
     */
    public function broadcastWith(): array
    {
        return [
            'id' => $this->call->id,
            'type' => $this->call->type,
            'caller_name' => $this->call->caller?->name ?? 'Alguém',
            'job_title' => $this->call->application?->job?->title ?? 'uma vaga',
        ];
    }
}
