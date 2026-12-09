<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserPasswordUpdate;
use App\Services\UserSecurityService;
use Illuminate\Http\Request;

class ResetPasswordController extends Controller
{
    public function __construct(
        protected UserSecurityService $userSecurityService
    ) {}

    public function store(UserPasswordUpdate $request)
    {
        $data = $request->validated();

        try {
            $this->userSecurityService->updatePassword($data);

            return to_route('user.security')->with("success", "Dados atualizados com sucesso.");
        } catch (\Throwable $th) {
            # TODO: Colocar o tratamento de error
        }
    }
}
