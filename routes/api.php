<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PwresetController;
use App\Http\Controllers\LaporanController;

Route::middleware('throttle:5,1')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/login/verify-otp', [AuthController::class, 'verifyOtp']);

    Route::post('/verify-otp', [PwresetController::class, 'verifyOtp']);
    Route::post('/password-reset', [PwresetController::class, 'passwordReset']);
});

Route::middleware('throttle:3,5')->group(function () {
    Route::post('/login/request-otp', [AuthController::class, 'requestOtp']);
    Route::post('/login/resend-otp', [AuthController::class, 'resendOtp']);
    Route::post('/forgot-password', [PwresetController::class, 'sendOtp']);
});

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
    Route::get('/admin/users', [AuthController::class, 'getAllUsers']);
    Route::post('/admin/users', [AuthController::class, 'createUser']);
    Route::put('/admin/users/{id}', [AuthController::class, 'updateUserAdmin']);
    Route::delete('/admin/users/{id}', [AuthController::class, 'deleteUser']);
    Route::put('/admin/users/{id}/role', [AuthController::class, 'ubahRole']);
    Route::put('/admin/users/{id}/password-reset', [AuthController::class, 'resetPasswordUser']);

    Route::get('/admin/laporan', [LaporanController::class, 'indexAdmin']);
    Route::patch('/admin/laporan/{id}/status', [LaporanController::class, 'updateStatus']);
    Route::delete('/admin/laporan/{id}', [LaporanController::class, 'destroy']);
});
