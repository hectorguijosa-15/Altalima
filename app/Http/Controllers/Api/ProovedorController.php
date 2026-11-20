<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Proovedor;

use App\Http\Resources\ProovedorCollection;
use App\Http\Resources\ProovedorResource;
use App\Http\Requests\StoreProovedorRequest;
use App\Http\Requests\UpdateProovedorRequest;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Symfony\Component\HttpFoundation\Response;

class ProovedorController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $this->authorize('Ver proveedores', Proovedor::class);
        return new ProovedorCollection(Proovedor::all());
    }

    public function show(Proovedor $proovedor)
    {
        $this->authorize('Ver proveedores', $proovedor);
        $proovedor = $proovedor->load('compras');
        return new ProovedorResource($proovedor);
    }

    public function store(StoreProovedorRequest $request)
    {
        $this->authorize('Crear proveedores', Proovedor::class);
        $proovedor = Proovedor::create($request->validated());
        return response()->json(new ProovedorResource($proovedor), Response::HTTP_CREATED); // 201
    }

    public function update(UpdateProovedorRequest $request, Proovedor $proovedor)
    {
        $this->authorize('Actualizar proveedores', $proovedor);
        $proovedor->update($request->validated());
        return response()->json(new ProovedorResource($proovedor), Response::HTTP_OK); // 200
    }

    public function destroy(Proovedor $proovedor)
    {
        $this->authorize('Eliminar proveedores', $proovedor);
        $proovedor->delete();
        return response()->json(null, Response::HTTP_NO_CONTENT); // 204
    }
}