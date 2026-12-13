<?php

namespace App\Models;

use App\Enum\GenerationBreakdown\Type;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class GenerationBreakdown extends Model
{
    use SoftDeletes;

    protected $fillable = [
        "generation_id",
        "type",
        "prompt_tokens",
        "prompt_rate",
        "prompt_cost",
        "images_tokens",
        "images_rate",
        "images_cost",
        "output_tokens",
        "output_rate",
        "output_cost",
        "reasoning_tokens",
        "reasoning_rate",
        "reasoning_cost",
        "tokens",
        "provider_cost",
        "profit",
        "total",
    ];

    protected function casts(): array
    {
        return [
            "type" => Type::class,
        ];
    }

    protected function displayType(): Attribute
    {
        return new Attribute(
            get: fn () => $this->type->label()
        );
    }

    public function generation(): BelongsTo
    {
        return $this->belongsTo(Generation::class);
    }

    public function scopeEstimateType(Builder $query): Builder
    {
        return $query->where("type", Type::ESTIMATE);
    }

    public function scopeActualType(Builder $query): Builder
    {
        return $query->where("type", Type::ACTUAL);
    }
}
