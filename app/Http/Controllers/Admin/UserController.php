<?php

namespace App\Http\Controllers\Admin;

use App\Enum\User\Type;
use App\Http\Controllers\Base\BaseAdminController;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends BaseAdminController
{

    public function index(Request $request): Response
    {
        $users = User::where("type", Type::CLIENT)->latest();
        if($request->filled("email")){
            $users->where("email", "like", "%" . $request->input("email") . "%");
        }


        //return Inertia::render("Auth/Credits", ["credits" => $credits->paginate(10)->withQueryString()]);
    }
}
