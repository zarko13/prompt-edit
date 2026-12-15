<?php

namespace App\Events;

use App\Models\Generation;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class GenerationUpdated implements ShouldBroadcast, ShouldDispatchAfterCommit
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Generation $generation;

    public function __construct(Generation $generation)
    {
        $this->generation = $generation;
    }

    public function broadcastOn(): array
    {
        $channels = [new PrivateChannel('admin')];

        if ($this->generation->user_id) {
            $channels[] = new PrivateChannel("users." . $this->generation->user_id);
        }

        return $channels;
    }

    public function broadcastAs(): string
    {
        return "generation.updated";
    }

    public function broadcastWith(): array
    {
        return [
            "id" => $this->generation->id,
            "user_id" => $this->generation->user_id,
        ];
    }
}
