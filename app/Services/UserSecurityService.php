<?php

namespace App\Services;

use App\Jobs\UserChangeEmail;
use App\Models\User;
use Auth;
use DB;
use Exception;
use Hash;

class UserSecurityService
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        protected User $userModel
    ) {
    }

    public function updateAccount(array $data)
    {
        if (array_key_exists("email", $data) && $data['email'] != Auth::user()->email) {
            UserChangeEmail::dispatch(Auth::user(), $data['email']);

            unset($data['email']);
            $message = "Pedido de email enviado, confirme no seu novo email.";
        }

        $this->userModel->where("email", Auth::user()->email)->update($data);

        return $message ?? null;
    }

    public function updateEmail(string $token)
    {
        $order = DB::table(config('blind.table_change_email'))->where("token", $token)->first();

        if (!$order) {
            throw new Exception("Nenhum pedido foi realizado com este email.");
        }

        $this->userModel->where("email", Auth::user()->email)->update(["email"=>$order->target_email, "email_verified_at"=>null]);

        DB::table(config('blind.table_change_email'))->where("token", $token)->delete();
    }

    public function updatePassword(array $data)
    {
        $password = Hash::make($data['password']);

        $this->userModel->where("email", Auth::user()->email)->update([
            "password" => $password
        ]);
    }

    public function delete(array $data)
    {
        $password = $data['password'];

        $user = $this->userModel->where("email", Auth::user()->email)->first();

        if (!$user) {
            throw new Exception("Usuário não encontrado");
        }

        if (!Hash::check($password, $user->password)) {
            throw new Exception("Senha inválida");
        }

        $user->destroy($user->id);

    }
}
