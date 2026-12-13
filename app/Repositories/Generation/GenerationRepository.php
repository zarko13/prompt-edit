<?php

namespace App\Repositories\Generation;

use App\Enum\Generation\Status;
use App\Models\Generation;
use App\Models\GenerationBreakdown;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

class GenerationRepository
{
    public static function getUserUnresolvedGenrationsCount(User $user): int
    {
        return Generation::where("user_id", $user->id)
            ->unresolved()
            ->count();
    }

    public static function getGenerationByProiderReferenceOrFail(string $reference): Generation
    {
        return Generation::where("provider_reference", $reference)->firstOrFail();
    }

    public static function getUserGenerationsCountByStatusInRange(User $user, Status $status, Carbon $fromDate, Carbon $toDate): int
    {
        return Generation::where("user_id", $user->id)
            ->where("status", $status)
            ->whereBetween($status->dateColumn(), [$fromDate, $toDate])
            ->count();
    }

    public static function getUserTotalInRange(User $user, Carbon $fromDate, Carbon $toDate): string
    {
        return GenerationBreakdown::actualType()
            ->whereHas("generation", function (Builder $query) use ($user, $fromDate, $toDate): void {
                $query->where("user_id", $user->id)
                    ->where("status", Status::SUCCEEDED)
                    ->whereBetween(Status::SUCCEEDED->dateColumn(), [$fromDate, $toDate]);
            })
            ->sum("total");
    }
}
