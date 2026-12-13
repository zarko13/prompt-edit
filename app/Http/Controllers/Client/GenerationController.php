<?php

namespace App\Http\Controllers\Client;


use App\Http\Controllers\Base\BaseClientController;
use App\Http\Requests\UserGenerationDashboardStatsRequest;
use App\Repositories\Generation\GenerationService;
use App\Repositories\ServiceResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Carbon;

class GenerationController extends BaseClientController
{

    public function asyncDashboardStats(UserGenerationDashboardStatsRequest $request): JsonResponse
    {
        $fromDate = Carbon::parse($request->input("from_date"))->startOfDay();
        $toDate = Carbon::parse($request->input("to_date"))->endOfDay();

        return GenerationService::getUserDashboardStats($this->user, $fromDate, $toDate)->toAsyncResponse();
    }

    public function asyncRecentGenerations(): JsonResponse
    {
        return (
            new ServiceResponse(
                data: [
                    "generations" => $this->user->generations()->latest()->limit(5)->get()
                ]
            )
        )->toAsyncResponse();
    }
}
