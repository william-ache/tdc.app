<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\Client;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::with('client')->latest()->get();
        $clients = Client::all();
        return view('packages.index', compact('packages', 'clients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tracking_number' => 'required|string|unique:packages,tracking_number',
            'description' => 'nullable|string',
            'weight' => 'nullable|numeric',
            'dimensions' => 'nullable|string',
            'status' => 'required|in:recibido,en tránsito,entregado',
            'client_id' => 'required|exists:clients,id',
        ]);

        Package::create($request->all());

        return redirect()->route('packages.index')->with('success', 'Paquete registrado exitosamente.');
    }

    public function update(Request $request, Package $package)
    {
        $request->validate([
            'tracking_number' => 'required|string|unique:packages,tracking_number,' . $package->id,
            'description' => 'nullable|string',
            'weight' => 'nullable|numeric',
            'dimensions' => 'nullable|string',
            'status' => 'required|in:recibido,en tránsito,entregado',
            'client_id' => 'required|exists:clients,id',
        ]);

        $package->update($request->all());

        return redirect()->route('packages.index')->with('success', 'Paquete actualizado exitosamente.');
    }

    public function destroy(Package $package)
    {
        $package->delete();
        return redirect()->route('packages.index')->with('success', 'Paquete eliminado exitosamente.');
    }
}
