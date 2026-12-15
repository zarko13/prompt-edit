<?php

namespace App\Repositories\Generation;

use App\Enum\Generation\Status;
use App\Models\Generation;
use App\Models\GenerationBreakdown;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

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

    public static function getNumberOfGenrationByStatusInRange(Status $status, Carbon $fromDate, Carbon $toDate, ?User $user = null): int
    {
        $query = Generation::where("status", $status)
            ->whereBetween($status->dateColumn(), [$fromDate, $toDate]);

        if ($user) {
            $query->where("user_id", $user->id);
        }

        return $query->count();
    }

    public static function getDailyStatsInRange(Carbon $fromDate, Carbon $toDate, ?User $user = null): Collection
    {
        $query = GenerationBreakdown::actualType()
                                    ->join("generations", "generations.id", "=", "generation_breakdowns.generation_id")
                                    ->whereNull("generations.deleted_at")
                                    ->where("generations.status", Status::SUCCEEDED)
                                    ->whereBetween("generations.completed_at", [$fromDate, $toDate]);

        if ($user) {
            $query->where("generations.user_id", $user->id);
        }

        return $query->selectRaw("
                DATE(generations.completed_at) as date,
                COUNT(*) as generations,
                SUM(generation_breakdowns.prompt_tokens) as input_text_tokens,
                SUM(generation_breakdowns.images_tokens) as input_image_tokens,
                SUM(generation_breakdowns.output_tokens) as output_tokens,
                SUM(generation_breakdowns.reasoning_tokens) as reasoning_tokens,
                SUM(generation_breakdowns.tokens) as total_tokens,
                SUM(generation_breakdowns.total) as total,
                SUM(generation_breakdowns.provider_cost) as provider_cost,
                SUM(generation_breakdowns.profit) as profit
            ")
            ->groupByRaw("DATE(generations.completed_at)")
            ->orderBy("date")
            ->toBase()
            ->get();
    }
}
