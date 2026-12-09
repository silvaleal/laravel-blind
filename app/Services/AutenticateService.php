<?php

namespace App\Services;

use App\Models\User;
use Auth;
use Exception;
use Hash;
use Illuminate\Http\Request;

class AutenticateService
{
    public function __construct(
        protected User $userModel
    ) {
    }

    # Método para autenticar um usuário
    public function login(array $data)
    {
        $account = $this->userModel->where([
            "email" => $data['email']
        ])->first();

        if (!$account) {
            throw new Exception(__("auth.failed"));
        }

        if (!Hash::check($data['password'], $account->password)) {
            throw new Exception(__("auth.failed"));
        }

        return $this->attempt($account);

    }

    # Método para registrar um usuário
    public function register(array $data)
    {
        $account = $this->userModel->where([
            "email" => $data['email']
        ])->first();

        if ($account) {
            throw new Exception("email_exists");
        }

        $user = $this->userModel->create([
            "email" => $data['email'],
            "name" => $data['name'],
            "password" => Hash::make($data['password']),
        ]);

        $user['last_acess'] = now();

        return $this->attempt($user);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return to_route("login");
    }

    # Método para salvar a sessão
    public function attempt(User $account)
    {

        $account->last_access = now();
        $account->save();

        return Auth::login($account);
    }

}
