<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MovimientoInventario;
use App\Http\Resources\MovimientoInventarioCollection;
use App\Http\Resources\MovimientoInventarioResource;
use App\Http\Requests\StoreMovimientoInventarioRequest;
use App\Http\Requests\UpdateMovimientoInventarioRequest;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Symfony\Component\HttpFoundation\Response;

class MovimientoInventarioController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $this->authorize('Ver inventario', MovimientoInventario::class);
        return new MovimientoInventarioCollection(MovimientoInventario::all());
    }

    public function show(MovimientoInventario $movimiento)
    {
        $this->authorize('Ver inventario', $movimiento);
        $movimiento = $movimiento->load('producto', 'material');
        return new MovimientoInventarioResource($movimiento);
    }

    public function store(StoreMovimientoInventarioRequest $request)
    {
        $this->authorize('Actualizar inventario', MovimientoInventario::class);
        $movimiento = MovimientoInventario::create($request->validated());
        return response()->json(new MovimientoInventarioResource($movimiento), Response::HTTP_CREATED); // 201
    }

    public function update(UpdateMovimientoInventarioRequest $request, MovimientoInventario $movimiento)
    {
        $this->authorize('Actualizar inventario', $movimiento);
        $movimiento->update($request->validated());
        return response()->json(new MovimientoInventarioResource($movimiento), Response::HTTP_OK); // 200
    }

    public function destroy(MovimientoInventario $movimiento)
    {
        $this->authorize('Actualizar inventario', $movimiento);
        $movimiento->delete();
        return response()->json(null, Response::HTTP_NO_CONTENT); // 204
    }
}