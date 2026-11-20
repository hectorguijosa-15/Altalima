<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Http\Resources\MaterialCollection;
use App\Http\Resources\MaterialResource;
use App\Http\Requests\StoreMaterialRequest;
use App\Http\Requests\UpdateMaterialRequest;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Symfony\Component\HttpFoundation\Response;

class MaterialController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $this->authorize('Ver materiales', Material::class);
        return new MaterialCollection(Material::all());
    }

    public function show(Material $material)
    {
        $this->authorize('Ver materiales', $material);
        $material = $material->load('detallesCompra', 'movimientos');
        return new MaterialResource($material);
    }

    public function store(StoreMaterialRequest $request)
    {
        $this->authorize('Crear materiales', Material::class);
        $material = Material::create($request->validated());
        return response()->json(new MaterialResource($material), Response::HTTP_CREATED); // 201
    }

    public function update(UpdateMaterialRequest $request, Material $material)
    {
        $this->authorize('Actualizar materiales', $material);
        $material->update($request->validated());
        return response()->json(new MaterialResource($material), Response::HTTP_OK); // 200
    }

    public function destroy(Material $material)
    {
        $this->authorize('Eliminar materiales', $material);
        $material->delete();
        return response()->json(null, Response::HTTP_NO_CONTENT); // 204
    }
}