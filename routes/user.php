<?php

use App\Http\Controllers\User\ChangeEmailController;
use App\Http\Controllers\User\RecoverPasswordController;
use App\Http\Controllers\User\ResetPasswordController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\User\UserLoginController;
use App\Http\Controllers\User\UserLogoutController;
use App\Http\Controllers\User\UserRegisterController;
use App\Http\Controllers\User\UserSecurityController;
use App\Http\Middleware\EmailNotVerified;
use App\Http\Middleware\NeedEmailVerified;
use Illuminate\Support\Facades\Route;

Route::prefix('/user')->middleware(['auth', NeedEmailVerified::class])->group(function () {
    Route::get('/', [UserController::class, 'index'])->name('user.index');
    Route::get('/security', [UserSecurityController::class, 'index'])->name('user.security');
    Route::put('/security/account', [UserSecurityController::class, 'account'])->name('user.security.account');
    Route::get('/security/change-email/{token}', [ChangeEmailController::class, 'store'])->name('user.security.change-email');
    Route::put('/security/password', [ResetPasswordController::class, 'store'])->name('user.security.password');
    Route::delete('/security', [UserSecurityController::class, 'delete'])->name('user.security.delete');

    Route::post('/logout', [UserLogoutController::class, 'logout'])->name('user.logout');
});

Route::get("/user/email-not-verified", function () {
    return view('user.error.email_not_verified');
})->name("user.email-not-verified")->middleware(EmailNotVerified::class);

Route::middleware('guest')->group(function () {
    Route::get('/login', [UserLoginController::class, 'index'])->name('login');
    Route::post('/login', [UserLoginController::class, 'store'])->name('user.login.store');

    Route::get('/cadastro', [UserRegisterController::class, 'index'])->name('user.register');
    Route::post('/cadastro', [UserRegisterController::class, 'store'])->name('user.register.store');

    Route::get('/recover-password', [RecoverPasswordController::class, 'index'])->name('user.auth.recover-password');
    Route::post('/recover-password', [RecoverPasswordController::class, 'store'])
        ->name('user.auth.recover-password.store');

    Route::get('/reset-password/{token}', [RecoverPasswordController::class, 'reset'])->name('user.password.reset');
    Route::post('/reset-password', [RecoverPasswordController::class, 'update'])
        ->name('user.password.update');
});
