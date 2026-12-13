<?php

namespace App\Repositories\Generation;

use App\Models\Generation;
use App\Models\User;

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
}
