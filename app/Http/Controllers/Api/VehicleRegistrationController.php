<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\VehicleRegistration;
use Illuminate\Http\Request;

class VehicleRegistrationController extends Controller
{
    // GET /api/vehicles → ambil semua data
    public function index()
    {
        $vehicles = VehicleRegistration::all();
        return view('vehicles.index', compact('vehicles'));
    }

    // POST /api/vehicles → simpan data baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'ticket_number'     => 'required|string|max:50|unique:vehicle_registrations',
            'service_name'      => 'required|string|max:100',
            'price'             => 'required|numeric',
            'registration_date' => 'required|date',
        ]);

        $vehicle = VehicleRegistration::create($data);

        return response()->json($vehicle, 201);
    }

    // GET /api/vehicles/{id} → ambil detail satu data
    public function show(VehicleRegistration $vehicleRegistration)
    {
        return $vehicleRegistration;
    }

    // PUT /api/vehicles/{id} → update data
    public function update(Request $request, VehicleRegistration $vehicleRegistration)
    {
        $data = $request->validate([
            'ticket_number'     => 'sometimes|string|max:50|unique:vehicle_registrations,ticket_number,' . $vehicleRegistration->id,
            'service_name'      => 'sometimes|string|max:100',
            'price'             => 'sometimes|numeric',
            'registration_date' => 'sometimes|date',
        ]);

        $vehicleRegistration->update($data);

        return response()->json($vehicleRegistration, 200);
    }

    // DELETE /api/vehicles/{id} → hapus data
public function destroy($id)
{
    $vehicleRegistration = \App\Models\VehicleRegistration::findOrFail($id);
    $vehicleRegistration->delete();

    return response()->json(['message' => "Data dengan ID {$id} berhasil dihapus"], 200);
}

}
