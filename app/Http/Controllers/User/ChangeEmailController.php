<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Services\UserSecurityService;
use Illuminate\Http\Request;

class ChangeEmailController extends Controller
{
    
    public function __construct(
        protected UserSecurityService $userSecurityService
    ) {}

    public function store(string $token)
    {
        try {
            $this->userSecurityService->updateEmail($token);

            return to_route('user.security')->with("success", "Dados atualizados com sucesso.");

        } catch (\Throwable $th) {
            # TODO: Colocar o tratamento de error
        }

    }
}
