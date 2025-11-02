<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AvailableCarsController;
use App\Http\Controllers\Api\ComfortCategoryController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Защищённые маршруты
Route::middleware('auth:api')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
});


Route::middleware('auth:api')->get('/cars/available', AvailableCarsController::class);

