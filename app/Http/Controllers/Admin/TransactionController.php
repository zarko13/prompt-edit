<?php

namespace App\Http\Controllers\Admin;

use App\Enum\Transaction\Type;
use App\Http\Controllers\Base\BaseAdminController;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Inertia\Inertia;
use Inertia\Response;

class TransactionController extends BaseAdminController
{

    public function index(Request $request): Response
    {
        $transactions = Transaction::with(["user", "fromBalance", "toBalance"])->latest();
        if($request->filled("from_date")){
            $transactions->where("created_at", ">=", Carbon::parse($request->input("from_date"))->startOfDay());
        }

        if($request->filled("to_date")){
            $transactions->where("created_at", "<=", Carbon::parse($request->input("to_date"))->endOfDay());
        }

        if($request->filled("type")){
            $transactions->where("type", $request->input("type"));
        }


        return Inertia::render("Auth/Admin/Transactions", [
            "transactions" => $transactions->paginate(10)->withQueryString(),
            "types" => Type::options()
        ]);
    }
}
