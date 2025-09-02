<?php

use App\Http\Controllers\GatewayAuthController;
use App\Http\Controllers\GatewayController;
use App\Http\Controllers\ServiceController;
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

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });

Route::any('/g/{any}' , [GatewayController::class , 'handle'])->where('any' , '.*');

// Auth routes
Route::prefix('auth')->group(function() {
    Route::post('/login' , [GatewayAuthController::class , 'login'])->name('login');
    Route::post('/logout' , [GatewayAuthController::class , 'logout'])->name('logout');
});

// User routes
Route::prefix('users')->group(function() {
    Route::get('/show-one/{user}' , [UserController::class , 'showOne'])->name('showOneUser');
    Route::get('/show-all' , [UserController::class , 'showAll'])->name('showAllUsers');
    Route::post('/register' , [UserController::class , 'register'])->name('register');
    Route::put('/update/{user}' , [UserController::class , 'update'])->name('updateUser');
    Route::delete('/delete/{user}' , [UserController::class , 'remove'])->name('deleteUser');
});

// Service routes
Route::prefix('services')->group(function() {
    Route::get('/show-all' , [ServiceController::class , 'showAll'])->name('showAllServices');
    Route::get('/show-one/{service}' , [ServiceController::class , 'showOne'])->name('showOneService');
    Route::post('/create' , [ServiceController::class , 'create'])->name('createService');
    Route::delete('/delete-service/{service}' , [ServiceController::class , 'delete'])->name('deleteService');
});

// Fallback Route
// Fallback Route
Route::fallback(function () {
    return response()->json([
        'error' => 'route not found'
    ], 404);
});