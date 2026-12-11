<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\AutenticateRequest;
use App\Services\AutenticateService;
use Exception;
use Illuminate\Http\Request;

class UserLoginController extends Controller
{
    public function __construct(
        protected AutenticateService $authService
    ) {
    }

    public function index()
    {
        return view('user.auth.login');
    }

    public function store(AutenticateRequest $request)
    {
        try {
            $data = $request->validated();

            $this->authService->login($data);

            return to_route('user.index');
        } catch (Exception $e) {
            return to_route('login')->with('error', $e->getMessage());
            // dd($e->getMessage());
        }
    }
}
