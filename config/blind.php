<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Rules
    |--------------------------------------------------------------------------
    |
    | Regras obrigatórias para o funcionamento do laravel-blind.
    |
    */
    // NÃO PRONTO
    'verify_email_on_login' => false, // Exige email verificado para acessar.
    'verify_password_change' => false, // Exige código para recuperar a senha.
    'verify_email_change' => false, // Exige verificação ao alterar o email.

    'table_reset_password' => 'password_reset_tokens',
    'table_change_email' => 'email_change_tokens',

];