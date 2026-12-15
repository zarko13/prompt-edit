<?php

namespace App\Models;

use App\Enum\Transaction\Type;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transaction extends Model
{
    use SoftDeletes;

    protected $fillable = [
        "user_id",
        "from_balance_id",
        "to_balance_id",
        "amount",
        "type",
        "transactionable_id",
        "transactionable_type"
    ];

    protected $appends = [
        "display_type",
        "display_from_balance",
        "display_to_balance"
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

    protected function displayFromBalance(): Attribute
    {
        return new Attribute(
            get: fn () => $this->fromBalance?->display_type
        );
    }

    protected function displayToBalance(): Attribute
    {
        return new Attribute(
            get: fn () => $this->toBalance?->display_type
        );
    }

    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }

    public function fromBalance(): BelongsTo {
        return $this->belongsTo(Balance::class, "from_balance_id");
    }

    public function toBalance(): BelongsTo {
        return $this->belongsTo(Balance::class, "to_balance_id");
    }

    public function transactionable(): MorphTo {
        return $this->morphTo();
    }
}
