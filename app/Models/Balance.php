<?php

namespace App\Models;

use App\Enum\Balance\Type;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Balance extends Model
{
    use SoftDeletes;

    protected $appends = [
        "display_type"
    ];

    protected $fillable = [
        "user_id",
        "balance",
        "type"
    ];

    protected function casts(): array
    {
        return [
            "type" => Type::class
        ];
    }

    protected function displayType(): Attribute
    {
        return new Attribute(
            get: fn () => $this->type->label()
        );
    }

    public function user():BelongsTo {
        return $this->belongsTo(User::class);
    }
}
