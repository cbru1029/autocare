<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\ServiceTypeController;

Route::get('/', function () {
    return redirect()->route('vehicles.index');
});

Route::resource('vehicles', VehicleController::class);

Route::resource('service-types', ServiceTypeController::class)
    ->only(['index', 'create', 'store', 'edit', 'update']);