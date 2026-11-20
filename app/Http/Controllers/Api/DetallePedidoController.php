<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DetallePedido;
use App\Http\Resources\DetallePedidoCollection;
use App\Http\Resources\DetallePedidoResource;
use App\Http\Requests\StoreDetallePedidoRequest;
use App\Http\Requests\UpdateDetallePedidoRequest;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Symfony\Component\HttpFoundation\Response;

class DetallePedidoController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $this->authorize('Ver pedidos', DetallePedido::class);
        return new DetallePedidoCollection(DetallePedido::all());
    }

    public function show(DetallePedido $detallePedido)
    {
        $this->authorize('Ver pedidos', $detallePedido);
        $detallePedido = $detallePedido->load('pedido', 'producto');
        return new DetallePedidoResource($detallePedido);
    }

    public function store(StoreDetallePedidoRequest $request)
    {
        $this->authorize('Crear pedidos', DetallePedido::class);
        $detallePedido = DetallePedido::create($request->validated());
        return response()->json(new DetallePedidoResource($detallePedido), Response::HTTP_CREATED); // 201
    }

    public function update(UpdateDetallePedidoRequest $request, DetallePedido $detallePedido)
    {
        $this->authorize('Actualizar pedidos', $detallePedido);
        $detallePedido->update($request->validated());
        return response()->json(new DetallePedidoResource($detallePedido), Response::HTTP_OK); // 200
    }

    public function destroy(DetallePedido $detallePedido)
    {
        $this->authorize('Eliminar pedidos', $detallePedido);
        $detallePedido->delete();
        return response()->json(null, Response::HTTP_NO_CONTENT); // 204
    }
}