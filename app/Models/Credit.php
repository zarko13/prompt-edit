<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Credit extends Model
{
    use SoftDeletes;

    protected $fillable = [
        "user_id",
        "amount"
    ];

    public function user() : BelongsTo {
        return $this->belongsTo(User::class);
    }

    public function transaction() : MorphOne {
        return $this->morphOne(Transaction::class, 'transactionable');
    }
}
