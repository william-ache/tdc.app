<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Http\Resources\PackageResource;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::with(['client', 'affiliate'])->paginate(10);
        return PackageResource::collection($packages);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tracking_number' => 'required|string|unique:packages',
            'description' => 'nullable|string',
            'weight' => 'nullable|numeric',
            'dimensions' => 'nullable|string',
            'status' => 'required|in:recibido,en tránsito,entregado',
            'client_id' => 'required|exists:clients,id',
            'affiliate_id' => 'nullable|exists:affiliates,id',
        ]);

        $package = Package::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Paquete creado correctamente',
            'data' => new PackageResource($package->load(['client', 'affiliate']))
        ], 201);
    }

    public function show(Package $package)
    {
        return new PackageResource($package->load(['client', 'affiliate']));
    }

    public function update(Request $request, Package $package)
    {
        $validated = $request->validate([
            'tracking_number' => 'sometimes|required|string|unique:packages,tracking_number,' . $package->id,
            'description' => 'nullable|string',
            'weight' => 'nullable|numeric',
            'dimensions' => 'nullable|string',
            'status' => 'sometimes|required|in:recibido,en tránsito,entregado',
            'client_id' => 'sometimes|required|exists:clients,id',
            'affiliate_id' => 'nullable|exists:affiliates,id',
        ]);

        $package->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Paquete actualizado correctamente',
            'data' => new PackageResource($package->load(['client', 'affiliate']))
        ]);
    }

    public function destroy(Package $package)
    {
        $package->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Paquete eliminado correctamente'
        ]);
    }
}
