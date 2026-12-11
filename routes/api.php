<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PwresetController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\AdminController;

Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,5');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,5');

Route::post('/login/request-otp', [AuthController::class, 'requestOtp'])->middleware('throttle:3,5');
Route::post('/login/resend-otp', [AuthController::class, 'resendOtp'])->middleware('throttle:3,5');
Route::post('/login/verify-otp', [AuthController::class, 'verifyOtp'])->middleware('throttle:5,1');

Route::post('/forgot-password', [PwresetController::class, 'sendOtp'])->middleware('throttle:3,1');
Route::post('/verify-otp', [PwresetController::class, 'verifyOtp'])->middleware('throttle:5,1');
Route::post('/password-reset', [PwresetController::class, 'passwordReset'])->middleware('throttle:5,1');

Route::get('/email/verify/{id}/{hash}', [AuthController::class, 'verifyEmail'])->middleware(['signed', 'throttle:6,1'])->name('verification.verify');
Route::post('/email/resend-verification', [AuthController::class, 'resendVerificationEmail'])->middleware('throttle:5,1');

Route::middleware('auth:api')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profil', [ProfileController::class, 'getProfile']);
    Route::put('/profil/update', [ProfileController::class, 'updateProfile']);
    Route::post('/profil/foto', [ProfileController::class, 'updateFoto']);
    Route::delete('/profil/foto', [ProfileController::class, 'hapusFoto']);
    Route::post('/laporan', [LaporanController::class, 'store']);

    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->middleware('throttle:5,1');
    Route::post('/profil/email/request-otp', [ProfileController::class, 'requestEmailOtp'])->middleware('throttle:5,3');
    Route::post('/profil/email/verify-otp', [ProfileController::class, 'verifyEmailOtp'])->middleware('throttle:5,5');
    Route::delete('/profil', [ProfileController::class, 'deleteAkun']);
});

Route::middleware(['auth:api', 'role:admin', 'throttle:60,1'])->group(function () {
    Route::get('/admin/users', [AdminController::class, 'getAllUsers']);
    Route::get('/admin/filter-options', [AdminController::class, 'getFilterOptions']);
    Route::post('/admin/users', [AdminController::class, 'createUser']);
    Route::post('/admin/users/manyDelete', [AdminController::class, 'manyDelete']);
    Route::post('/admin/users/manyUpdate', [AdminController::class, 'manyUpdate']);
    Route::put('/admin/users/manyResetPassword', [AdminController::class, 'manyResetPassword']);
    Route::put('/admin/users/{id}', [AdminController::class, 'updateUserAdmin']);
    Route::delete('/admin/users/{id}', [AdminController::class, 'deleteUser']);
    Route::put('/admin/users/{id}/role', [AdminController::class, 'ubahRole']);
    Route::put('/admin/users/{id}/password-reset', [AdminController::class, 'resetPasswordUser']);
});
