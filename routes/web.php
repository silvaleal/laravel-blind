<?php

use App\Jobs\UserEmailConfirmation;
use Illuminate\Support\Facades\Route;

include __DIR__ . "/admin.php";
include __DIR__ . "/user.php";

Route::get('/', function () {
    return view('home');
})->name("home");

Route::get('/send-verified-email', function () {

    UserEmailConfirmation::dispatch(Auth::user());

    return to_route('user.email-not-verified')->with('success', 'Enviando pedido de confirmação em seu email.');
})->name("send-confirmation-request")->middleware('auth');

Route::get('/confirmation-email', function () {
    $user = Auth::user();

    if ($user->email_verified_at) {
        return to_route('user.index');
    }

    $user->email_verified_at = now();
    $user->save();

    return to_route('user.index');

});