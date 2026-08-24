<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PwresetController;
use App\Http\Controllers\LaporanController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/login/request-otp', [AuthController::class, 'requestOtp']);
Route::post('/login/resend-otp', [AuthController::class, 'resendOtp']);
// ->middleware('throttle:3,1')
Route::post('/login/verify-otp', [AuthController::class, 'verifyOtp']);

Route::post('/forgot-password', [PwresetController::class, 'sendOtp']);
Route::post('/verify-otp', [PwresetController::class, 'verifyOtp']);
Route::post('/password-reset', [PwresetController::class, 'passwordReset']);


Route::middleware('auth:api')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profil', [ProfileController::class, 'getProfile']);
    Route::put('/profil/update', [ProfileController::class, 'updateProfile']);
    Route::post('/profil/foto', [ProfileController::class, 'updateFoto']);
    Route::delete('/profil/foto', [ProfileController::class, 'hapusFoto']);
    Route::put('/profil/password', [ProfileController::class, 'updatePassword']);
    Route::post('/profil/email/request-otp', [ProfileController::class, 'requestEmailOtp']);
    Route::post('/profil/email/verify-otp', [ProfileController::class, 'verifyEmailOtp']);
    Route::post('/laporan', [LaporanController::class, 'store']);
});

Route::middleware(['auth:api', 'role:admin'])->group(function () {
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
