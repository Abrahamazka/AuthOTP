<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PwresetController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\AdminController;

Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1,register_limit');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1,login_limit');

Route::post('/login/request-otp', [AuthController::class, 'requestOtp'])->middleware('throttle:3,5,login_req_otp');
Route::post('/login/resend-otp', [AuthController::class, 'resendOtp'])->middleware('throttle:3,5,login_req_otp');
Route::post('/login/verify-otp', [AuthController::class, 'verifyOtp'])->middleware('throttle:5,1,login_verify_otp');

Route::post('/forgot-password', [PwresetController::class, 'sendOtp'])->middleware('throttle:3,5,forgot_pw_req');
Route::post('/verify-otp', [PwresetController::class, 'verifyOtp'])->middleware('throttle:5,1,forgot_pw_verify');
Route::post('/password-reset', [PwresetController::class, 'passwordReset'])->middleware('throttle:5,1,forgot_pw_reset');

Route::middleware(['auth:api', 'throttle:60,1'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profil', [ProfileController::class, 'getProfile']);
    Route::put('/profil/update', [ProfileController::class, 'updateProfile']);
    Route::post('/profil/foto', [ProfileController::class, 'updateFoto']);
    Route::delete('/profil/foto', [ProfileController::class, 'hapusFoto']);
    Route::post('/laporan', [LaporanController::class, 'store']);

    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->middleware('throttle:5,1');
    Route::post('/profil/email/request-otp', [ProfileController::class, 'requestEmailOtp'])->middleware('throttle:3,5');
    Route::post('/profil/email/verify-otp', [ProfileController::class, 'verifyEmailOtp'])->middleware('throttle:5,1');
});

Route::middleware(['auth:api', 'role:admin', 'throttle:60,1'])->group(function () {
    Route::get('/admin/users', [AdminController::class, 'getAllUsers']);
    Route::post('/admin/users', [AdminController::class, 'createUser']);
    Route::put('/admin/users/{id}', [AdminController::class, 'updateUserAdmin']);
    Route::delete('/admin/users/{id}', [AdminController::class, 'deleteUser']);
    Route::put('/admin/users/{id}/role', [AdminController::class, 'ubahRole']);
    Route::put('/admin/users/{id}/password-reset', [AdminController::class, 'resetPasswordUser']);
});
    // Route::get('/admin/laporan', [LaporanController::class, 'indexAdmin']);
    // Route::patch('/admin/laporan/{id}/status', [LaporanController::class, 'updateStatus']);
    // Route::delete('/admin/laporan/{id}', [LaporanController::class, 'destroy']);
