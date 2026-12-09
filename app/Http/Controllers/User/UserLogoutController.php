<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Services\AutenticateService;
use Illuminate\Http\Request;

class UserLogoutController extends Controller
{

    public function __construct(
        protected AutenticateService $authService
    ) {
    }

    public function logout(Request $request)
    {
        $this->authService->logout($request);

        return to_route('login');
    }
}
