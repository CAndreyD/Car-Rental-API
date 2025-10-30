<?php

use App\Http\Controllers\Api\AvailableCarsController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:api')->get('/cars/available', AvailableCarsController::class);
