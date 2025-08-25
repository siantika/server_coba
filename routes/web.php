<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\VehicleRegistrationController;

Route::get('/', [VehicleRegistrationController::class, 'index']);