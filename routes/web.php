<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\ServiceTypeController;
use App\Http\Controllers\ServiceRecordController;

Route::get('/', function () {
    return redirect()->route('vehicles.index');
});

Route::resource('vehicles', VehicleController::class);

Route::resource('service-types', ServiceTypeController::class);

Route::resource('service-records', ServiceRecordController::class)
    ->only(['index', 'create', 'store', 'edit', 'update']);