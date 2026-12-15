<?php

namespace App\Http\Controllers\Admin;

use App\Enum\Generation\Quality;
use App\Enum\Generation\Size;
use App\Enum\Generation\Status;
use App\Http\Controllers\Base\BaseAdminController;
use App\Http\Requests\AdminDashboardProviderReportRequest;
use App\Http\Requests\AdminDashboardReportRequest;
use App\Models\Generation;
use App\Models\User;
use App\Repositories\Generation\GenerationService;
use App\Repositories\PixelForge\PixelForgeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Inertia\Inertia;
use Inertia\Response;

class GenerationController extends BaseAdminController
{

    public function index(Request $request): Response
    {
        $genrations = Generation::with(["user", "estimateBreakdown", "actualBreakdown"])->latest();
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


        return Inertia::render("Auth/Admin/Generations", [
            "genrations" => $genrations->paginate(10)->withQueryString(),
            "sizes" => Size::options(),
            "qualities" => Quality::options(),
            "statuses" => Status::options(),
        ]);
    }

    public function show(int $id): Response
    {
        $generation = Generation::with([
                                        "user",
                                        "estimateBreakdown",
                                        "actualBreakdown",
                                        "transactions.fromBalance",
                                        "transactions.toBalance",
                                        "webhooks"
                                    ])
                                ->findOrFail($id);



        return Inertia::render("Auth/Admin/Generation", [
            "generation" => $generation
        ]);
    }

    public function asyncGenerationsProviderReport(AdminDashboardProviderReportRequest $request):JsonResponse{
        $fromDate = Carbon::parse($request->input("from_date"))->startOfDay();
        $toDate = Carbon::parse($request->input("to_date"))->endOfDay();

        return PixelForgeService::getUsage($fromDate, $toDate)->toAsyncResponse();
    }

    public function asyncGenerationsReport(AdminDashboardReportRequest $request):JsonResponse {
        $fromDate = Carbon::parse($request->input("from_date"))->startOfDay();
        $toDate = Carbon::parse($request->input("to_date"))->endOfDay();
        $user = $request->input("user_id") ? User::findOrFail($request->input("user_id")) : null;
        return GenerationService::getAdminDashboardStats($fromDate, $toDate, $user)->toAsyncResponse();
    }
}
