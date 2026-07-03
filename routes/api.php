<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmpController;
use App\Http\Controllers\ProdController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\API\AuthController;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::post('/signup',[AuthController::class, 'signup']);
Route::post('/login',[AuthController::class, 'login']);

// Route::middleware('auth:sanctum')->post('/order',[OrderController::class,'addOrder']);
// Route::middleware('auth:sanctum')->get('/orders', [OrderController::class, 'displayOrder']);

Route::middleware('auth:sanctum')->group(function() {
    Route::get('/user', function (Request $req) {
        return $req->user();
    });
    Route::post('/order',[OrderController::class,'addOrder']);
    Route::get('/orders',[OrderController::class,'displayOrder']);
});
