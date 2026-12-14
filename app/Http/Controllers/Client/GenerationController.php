<?php

namespace App\Http\Controllers\Client;

use App\Constants\Number;
use App\Enum\Generation\Quality;
use App\Enum\Generation\Size;
use App\Enum\Generation\Status;
use App\Http\Controllers\Base\BaseClientController;
use App\Http\Requests\CreateGenerationRequest;
use App\Http\Requests\UserGenerationDashboardStatsRequest;
use App\Repositories\Generation\GenerationService;
use App\Repositories\ServiceResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Inertia\Inertia;
use Inertia\Response;

class GenerationController extends BaseClientController
{
    public function index(Request $request): Response
    {
        $genrations = $this->user->generations()->latest();

        if($request->filled("from_date")){
            $genrations->where("created_at", ">=", Carbon::parse($request->input("from_date"))->startOfDay());
        }

        if($request->filled("to_date")){
            $genrations->where("created_at", "<=", Carbon::parse($request->input("to_date"))->endOfDay());
        }

        if($request->filled("status")){
            $genrations->where("status", $request->input("status"));
        }

        if($request->filled("quality")){
            $genrations->where("quality", $request->input("quality"));
        }

        if($request->filled("size")){
            $genrations->where("size", $request->input("size"));
        }

        return Inertia::render("Auth/Client/Generations", [
            "sizes" => Size::options(),
            "qualities" => Quality::options(),
            "statuses" => Status::options(),
            "max_prompt_length" => Number::MAX_CHARS,
            "max_reference_images" => Number::MAX_REFERENCE_IMAGES,
            "genrations" => $genrations->paginate(12)->withQueryString()
        ]);
    }

    public function show(int $id): Response
    {

        return Inertia::render("Auth/Client/Generation", [
            "generation" => $this->user->generations()->findOrFail($id)
        ]);
    }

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

    public function asyncEstimateGenration(CreateGenerationRequest $request): JsonResponse
    {
        return GenerationService::estimateGenration($request->input("prompt"), $request->enum("size", Size::class), $request->enum("quality", Quality::class), $request->input("reference_images"))->toAsyncResponse();
    }

    public function asyncCreateGenration(CreateGenerationRequest $request): JsonResponse
    {
        return GenerationService::createGenration($this->user, $request->input("prompt"), $request->enum("size", Size::class), $request->enum("quality", Quality::class), $request->input("reference_images"))->toAsyncResponse();
    }
}
