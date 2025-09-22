<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\UserController as UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/
Route::post('/login', [AuthController::class, 'login']);

// Password Reset (no auth required)
Route::post('/password/email', [PasswordResetController::class, 'sendResetLink']);
Route::post('/password/reset', [PasswordResetController::class, 'resetPassword']);
Route::post('/register', [AuthController::class, 'register']);

// Authenticated router de check quyen da login bang token
Route::middleware(['auth.satum'])->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('users.index');

        // User management with permission checks
    Route::middleware(['permission:users.view'])->group(function () {
        Route::get('/users', [UserController::class, 'index']);
        Route::get('/users/{id}', [UserController::class, 'show']);
        Route::get('/users/{id}/permissions', [UserController::class, 'getUserPermissions']);
    });


    Route::middleware(['permission:users.create'])->group(function () {
        Route::post('/users', [UserController::class, 'store']);
    });

    Route::middleware(['permission:users.update'])->group(function () {
        Route::put('/users/{id}', [UserController::class, 'update']);
        Route::post('/users/{id}/change-role', [UserController::class, 'changeRole']);
    });

    Route::middleware(['permission:users.delete'])->group(function () {
        Route::delete('/users/{id}', [UserController::class, 'destroy']);
        Route::delete('/users/{id}/force', [UserController::class, 'forceDelete']);
    });

    Route::middleware(['permission:users.restore'])->group(function () {
        Route::post('/users/{id}/restore', [UserController::class, 'restore']);
    });

    Route::middleware(['permission:users.lock'])->group(function () {
        Route::post('/users/{id}/lock', [UserController::class, 'lockUser']);
    });

    Route::middleware(['permission:users.unlock'])->group(function () {
        Route::post('/users/{id}/unlock', [UserController::class, 'unlockUser']);
    });
});