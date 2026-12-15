<?php

namespace App\Http\Controllers\Admin;

use App\Enum\User\Type;
use App\Http\Controllers\Base\BaseAdminController;
use App\Models\User;
use App\Repositories\ServiceResponse;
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


        return Inertia::render("Auth/Admin/Users", ["users" => $users->paginate(10)->withQueryString()]);
    }


    public function show(int $id): Response
    {
        $user = User::where("type", Type::CLIENT)->findOrFail($id);



        return Inertia::render("Auth/Admin/User", [
            "user" => $user,
            "balances" => $user->balances,
            "credits" => $user->credits()->latest()->paginate(10, ['*'], 'credits_page')->withQueryString(),
            "generations" => $user->generations()->latest()->paginate(10, ['*'], 'generations_page')->withQueryString(),
        ]);
    }


    public function asyncUsers():JsonResponse {
        return (new ServiceResponse(null, ["users" => User::where("type", Type::CLIENT)->get()]))->toAsyncResponse();
    }
}
