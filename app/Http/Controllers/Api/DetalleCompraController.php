<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DetalleCompra;
use App\Http\Resources\DetalleCompraCollection;
use App\Http\Resources\DetalleCompraResource;
use App\Http\Requests\StoreDetalleCompraRequest;
use App\Http\Requests\UpdateDetalleCompraRequest;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Symfony\Component\HttpFoundation\Response;

class DetalleCompraController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $this->authorize('Ver compras', DetalleCompra::class);
        return new DetalleCompraCollection(DetalleCompra::all());
    }

    public function show(DetalleCompra $detalleCompra)
    {
        $this->authorize('Ver compras', $detalleCompra);
        $detalleCompra = $detalleCompra->load('compra', 'material');
        return new DetalleCompraResource($detalleCompra);
    }

    public function store(StoreDetalleCompraRequest $request)
    {
        $this->authorize('Crear compras', DetalleCompra::class);
        $detalleCompra = DetalleCompra::create($request->validated());
        return response()->json(new DetalleCompraResource($detalleCompra), Response::HTTP_CREATED); // 201
    }

    public function update(UpdateDetalleCompraRequest $request, DetalleCompra $detalleCompra)
    {
        $this->authorize('Actualizar compras', $detalleCompra);
        $detalleCompra->update($request->validated());
        return response()->json(new DetalleCompraResource($detalleCompra), Response::HTTP_OK); // 200
    }

    public function destroy(DetalleCompra $detalleCompra)
    {
        $this->authorize('Eliminar compras', $detalleCompra);
        $detalleCompra->delete();
        return response()->json(null, Response::HTTP_NO_CONTENT); // 204
    }
}