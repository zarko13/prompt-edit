<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Base\BaseAdminController;
use App\Models\Credit;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Inertia\Inertia;
use Inertia\Response;

class CreditController extends BaseAdminController
{

    public function index(Request $request): Response
    {
        $credits = Credit::with("user")->latest();
        if($request->filled("from_date")){
            $credits->where("created_at", ">=", Carbon::parse($request->input("from_date"))->startOfDay());
        }

        if($request->filled("to_date")){
            $credits->where("created_at", "<=", Carbon::parse($request->input("to_date"))->endOfDay());
        }


        return Inertia::render("Auth/Admin/Credits", ["credits" => $credits->paginate(10)->withQueryString()]);
    }


    public function show(int $id): Response
    {
        $credit = Credit::with("user")->findOrFail($id);



        return Inertia::render("Auth/Admin/Credit", [
            "credit" => $credit,
            "transaction" => $credit->transaction
        ]);
    }
}
