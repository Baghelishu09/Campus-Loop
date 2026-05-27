<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::post('/register',[AuthController::class, 'register'])->name('register');
Route::post('/login',[AuthController::class, 'login'])->name('login');
Route::post('/forget-password',[AuthController::class, 'forgetPassword'])->name('forgetPassword');
Route::post('/reset-password/{token}',[AuthController::class, 'resetPassword'])->name('resetPassword');