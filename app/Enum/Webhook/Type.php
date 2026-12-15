<?php

namespace App\Enum\Webhook;

enum Type: string
{
    case PING = "ping";
    case PROCESSING = "generation.processing";
    case SUCCEEDED = "generation.succeeded";
    case FAILED = "generation.failed";


    public function label(): string
    {
        return match ($this) {
            self::PING => "Ping",
            self::PROCESSING => "Processing",
            self::SUCCEEDED => "Succeeded",
            self::FAILED => "Failed"
        };
    }

    public static function options(): array
    {
        return array_map(fn(self $quality) => [
            'value' => $quality->value,
            'label' => $quality->label(),
        ], self::cases());
    }
}
