<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\VehicleRegistrationController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Di sini tempat daftar semua route API kamu.
| Route di file ini otomatis diberi prefix "/api"
|
*/

// Vehicles API
Route::get('/vehicles', [VehicleRegistrationController::class, 'index']);     // List semua data
Route::post('/vehicles', [VehicleRegistrationController::class, 'store']);    // Tambah data baru
Route::get('/vehicles/{id}', [VehicleRegistrationController::class, 'show']); // Detail data
Route::put('/vehicles/{id}', [VehicleRegistrationController::class, 'update']); // Update data
Route::delete('/vehicles/{id}', [VehicleRegistrationController::class, 'destroy']); // Hapus data
