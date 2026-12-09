<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FeederController;

Route::get('/dashboard', [DashboardController::class, 'index']);

Route::get('/temperature', [DashboardController::class, 'temperature']);
Route::get('/ph', [DashboardController::class, 'ph']);
Route::get('/turbidity', [DashboardController::class, 'turbidity']);
Route::get('/feed', [FeederController::class, 'feed']);
