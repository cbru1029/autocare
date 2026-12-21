<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\ServiceTypeController;
use App\Http\Controllers\ServiceRecordController;
use App\Http\Controllers\DashboardController;

Route::get('/', [DashboardController::class, 'index'])
    ->name('dashboard');

Route::resource('vehicles', VehicleController::class);

Route::resource('service-types', ServiceTypeController::class);

Route::resource('service-records', ServiceRecordController::class);