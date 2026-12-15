<?php

namespace App\Models;

use App\Enum\Generation\Quality;
use App\Enum\Generation\Size;
use App\Enum\Generation\Status;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Generation extends Model
{
    use SoftDeletes;

    protected $appends = [
        "tokens",
        "total",
        "display_status",
        "display_size",
        "display_quality",
        "has_image",
        "status_class",
        "provider_cost",
        "profit"
    ];

    protected $fillable = [
        "user_id",
        "reference",
        "provider_reference",
        "prompt",
        "size",
        "quality",
        "reference_images",
        "status",
        "image_url",
        "image_url_expires_at",
        "completed_at",
        "markup_percentage",
        "error"
    ];

    protected function casts(): array
    {
        return [
            "size" => Size::class,
            "quality" => Quality::class,
            "status" => Status::class,
            "image_url_expires_at" => "datetime",
            "completed_at" => "datetime",
            "error" => "array",
            "reference_images" => "array"
        ];
    }

    protected function displaySize(): Attribute
    {
        return new Attribute(
            get: fn () => $this->size->label()
        );
    }

    protected function displayQuality(): Attribute
    {
        return new Attribute(
            get: fn () => $this->quality->label()
        );
    }

    protected function displayStatus(): Attribute
    {
        return new Attribute(
            get: fn () => $this->status->label()
        );
    }

    protected function statusClass(): Attribute
    {
        return new Attribute(
            get: fn () => $this->status->badgeClass()
        );
    }

    protected function hasImage(): Attribute
    {
        return new Attribute(
            get: fn () => $this->image_url && $this->image_url_expires_at && $this->image_url_expires_at->isNowOrFuture()
        );
    }

    protected function tokens(): Attribute
    {
        return new Attribute(
            get: fn (): int => (int) ($this->breakdownForDisplay()?->tokens ?? 0)
        );
    }

    protected function total(): Attribute
    {
        return new Attribute(
            get: fn (): string => (string) ($this->breakdownForDisplay()?->total ?? 0)
        );
    }

    protected function providerCost(): Attribute
    {
        return new Attribute(
            get: fn (): string => (string) ($this->breakdownForDisplay()?->provider_cost ?? 0)
        );
    }

    protected function profit(): Attribute
    {
        return new Attribute(
            get: fn (): string => (string) ($this->breakdownForDisplay()?->profit ?? 0)
        );
    }

    private function breakdownForDisplay(): ?GenerationBreakdown
    {
        return match ($this->status) {
            Status::QUEUED, Status::PROCESSING => $this->estimateBreakdown,
            Status::SUCCEEDED => $this->actualBreakdown,
            default => null
        };
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function transactions(): MorphMany
    {
        return $this->morphMany(Transaction::class, 'transactionable');
    }

    public function webhooks(): HasMany
    {
        return $this->hasMany(Webhook::class);
    }

    public function generationBreakdowns(): HasMany
    {
        return $this->hasMany(GenerationBreakdown::class);
    }

    public function estimateBreakdown(): HasOne
    {
        return $this->hasOne(GenerationBreakdown::class)->estimateType();
    }

    public function actualBreakdown(): HasOne
    {
        return $this->hasOne(GenerationBreakdown::class)->actualType();
    }

    public function scopeUnresolved(Builder $query): Builder
    {
        return $query->whereIn("status", [Status::QUEUED, Status::PROCESSING]);
    }
}
