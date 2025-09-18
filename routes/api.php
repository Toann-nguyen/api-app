<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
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

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });


// Route::middleware(['auth:sanctum', 'auth.satum'])->group(function () {
//      Route::get('/satum-only', function () {
//         return response()->json(['message' => 'Xin chào Satum user']);
//     });
//     Route::get('/users', [UserController::class, 'index']);
// });
Route::middleware(['auth.satum'])->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
});
    // Route::get('/user', [UserController::class, 'index']);

    Route::get('/hello', function(){
        return response()->json('okay');
    });

Route::middleware('auth.satum')->get('/me', function (Request $request) {
    return $request->user();
});
    // Route::get('/satum-only', function () {
    //     return response()->json(['message' => 'Xin chào Satum user']);
    // });
