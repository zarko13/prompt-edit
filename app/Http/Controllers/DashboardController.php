<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Base\BaseAuthController;
use Inertia\Inertia;

class DashboardController extends BaseAuthController
{

    public function index()
    {
        return Inertia::render("Auth/Dashboard");
    }
}
