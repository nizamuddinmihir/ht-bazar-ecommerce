<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Support\Facades\Route;

/*  
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::middleware('XSS', 'guest')->group(function () {
    Route::get('management-portAl12QwER/login',                        [AuthController::class, 'loginForm'])->name('loginForm');
    Route::get('login',                              [AuthController::class, 'customerLoginForm'])->name('customerloginForm');

    Route::post('login',                             [AuthController::class, 'login'])->name('login');
    Route::get('login/token/verify',                 [AuthController::class, 'tokenForm'])->name('login.tokenForm');
    Route::post('login/token/verify',                [AuthController::class, 'verifyToken'])->name('login.verifyToken');

    // token resend 
    Route::post('token/resend',                      [AuthController::class, 'resendToken'])->name('token.resend')->withoutMiddleware('guest');


    // registration 
    Route::get('signup',                             [RegisterController::class, 'signupForm'])->name('signupForm');
    Route::post('signup',                            [RegisterController::class, 'signup'])->name('signup');
    Route::get('signup/token/verify',                [RegisterController::class, 'tokenForm'])->name('signup.tokenForm');
    Route::post('signup/token/verify',               [RegisterController::class, 'verifyToken'])->name('signup.verifyToken');



    //Admin password reset 
    Route::get('admin/password/verify/email',        [PasswordController::class, 'passwordForgotForm'])->name('password.forgotForm');
    Route::post('admin/password/verify/email',       [PasswordController::class, 'verifyEmail'])->name('password.verify.email');

    Route::get('admin/password/verify/token',        [PasswordController::class, 'tokenForm'])->name('password.tokenForm');
    Route::post('admin/password/verify/token',       [PasswordController::class, 'verifyToken'])->name('password.verifyToken');

    Route::get('admin/password/reset',               [PasswordController::class, 'passwordResetForm'])->name('password.resetForm');
    Route::post('password/reset',                    [PasswordController::class, 'passwordReset'])->name('password.reset');


    // Customer  password reset
    Route::get('password/verify/email',             [PasswordController::class, 'customerPasswordForgotForm'])->name('customer.password.forgotForm');
    Route::post('password/verify/email',            [PasswordController::class, 'customerVerifyEmail'])->name('customer.password.verify.email');
    Route::get('password/verify/token',             [PasswordController::class, 'customerTokenForm'])->name('customer.password.tokenForm');
    Route::post('password/verify/token',            [PasswordController::class, 'customerVerifyToken'])->name('customer.password.verifyToken');
    Route::get('password/reset',                    [PasswordController::class, 'customerPasswordResetForm'])->name('customer.password.resetForm');
});
