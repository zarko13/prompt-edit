<?php

namespace App\Repositories\User;

use App\Enum\User\Type;
use App\Models\User;
use App\Repositories\Balance\BalanceService;
use App\Repositories\ServiceResponse;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class UserService
{

    public static function register(string $name, string $email, string $password): ServiceResponse
    {
        $errors = null;
        $data = [];

        try {

            $emailExists = UserRepository::getUserByEmail($email);
            if($emailExists){
                return new ServiceResponse(["User with same email already exists"], $data);
            }

            DB::beginTransaction();

            $user = User::create([
                "name" => $name,
                "email" => $email,
                "password" => $password,
                "type" => Type::CLIENT
            ]);

            BalanceService::createUserBalances($user)->returnOrFail();

            DB::commit();

            Auth::login($user);

            $data['user'] = $user;
        } catch (Exception $error) {
            DB::rollBack();
            Log::error("Failed to register user.Error:" . $error);
            $errors[] = "Failed to process registration";
        }

        return new ServiceResponse($errors, $data);
    }


    public static function login(string $email, string $password): ServiceResponse
    {
        $errors = null;
        $data = [];

        try {

            if(!Auth::attempt(['email' => $email, 'password' => $password])) {
                return new ServiceResponse(["Invalid credentials"], $data);
            }

            $data['user'] = Auth::user();

        } catch (Exception $error) {
            Log::error("Failed to process login.Error:" . $error);
            $errors[] = "Failed to process login";
        }

        return new ServiceResponse($errors, $data);
    }
}
