<?php

namespace App\Http\Controllers\Admin;

use App\Enum\Webhook\Type;
use App\Http\Controllers\Base\BaseAdminController;
use App\Models\Webhook;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Inertia\Inertia;
use Inertia\Response;

class WebhookController extends BaseAdminController
{

    public function index(Request $request): Response
    {
        $webhooks = Webhook::latest();
        if($request->filled("from_date")){
            $webhooks->where("created_at", ">=", Carbon::parse($request->input("from_date"))->startOfDay());
        }

        if($request->filled("to_date")){
            $webhooks->where("created_at", "<=", Carbon::parse($request->input("to_date"))->endOfDay());
        }

        if($request->filled("reference")){
            $webhooks->where("reference", "like", "%" . $request->input("reference") . "%");
        }

        if($request->filled("type")){
            $webhooks->where("type", $request->input("type"));
        }


        return Inertia::render("Auth/Admin/Webhooks", [
            "webhooks" => $webhooks->paginate(10)->withQueryString(),
            "types" => Type::options()
        ]);
    }


    public function show(int $id): Response
    {
        $webhook = Webhook::findOrFail($id);



        return Inertia::render("Auth/Admin/Webhook", [
            "webhook" => $webhook
        ]);
    }
}
