<?php

namespace App\Events;

use App\Models\Balance;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Events\ShouldHandleEventsAfterCommit;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class BalanceUpdated implements ShouldBroadcast, ShouldHandleEventsAfterCommit
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Balance $balance;

    public function __construct(Balance $balance)
    {
        $this->balance = $balance;
    }

    public function broadcastOn(): array
    {
        $channels = [new PrivateChannel('admin')];

        if ($this->balance->user_id) {
            $channels[] = new PrivateChannel("users." . $this->balance->user_id);
        }

        return $channels;
    }

    public function broadcastAs(): string
    {
        return "balance.updated";
    }

    public function broadcastWith(): array
    {
        return [
            "id" => $this->balance->id,
            "user_id" => $this->balance->user_id,
        ];
    }

    public function broadcastQueue(): string
    {
        return 'brodcasting';
    }
}
