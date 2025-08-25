<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\VehicleRegistrationController;

Route::get('/vehicles', [VehicleRegistrationController::class, 'index']);