<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Collection;
use App\Http\Resources\CollectionResource;
use Illuminate\Http\Request;

class CollectionController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:package,money',
            'package_id' => 'required_if:type,package|exists:packages,id',
            'amount' => 'required_if:type,money|numeric',
            'notes' => 'nullable|string',
        ]);

        // La promotora es el usuario autenticado
        $validated['promotora_id'] = $request->user()->id;

        $collection = Collection::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Gestión de carga registrada correctamente',
            'data' => new CollectionResource($collection->load(['promotora', 'package']))
        ], 201);
    }
}
