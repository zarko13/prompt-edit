<?php

namespace App\Models;

use App\Enum\Webhook\Type;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Webhook extends Model
{
    use SoftDeletes;

    protected $fillable = [
        "generation_id",
        "reference",
        "type",
        "payload"
    ];

    protected $appends = [
        "display_type"
    ];

    protected function casts(): array
    {
        return [
            "type" => Type::class,
            "payload" => "array"
        ];
    }

    protected function displayType(): Attribute
    {
        return new Attribute(
            get: fn () => $this->type->label()
        );
    }

    public function generation():BelongsTo {
        return $this->belongsTo(Generation::class);
    }
}
