<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use App\Http\Resources\PedidoCollection;
use App\Http\Requests\StorePedidoRequest;
use App\Http\Requests\UpdatePedidoRequest;
use App\Http\Resources\PedidoResource;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Symfony\Component\HttpFoundation\Response;

class PedidoController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $this->authorize('Ver pedidos', Pedido::class);
        return new PedidoCollection(Pedido::all());
    }

    public function show(Pedido $pedido)
    {
        $this->authorize('Ver pedidos', $pedido);
        $pedido = $pedido->load('cliente', 'detalles', 'pagos');
        return new PedidoResource($pedido);
    }

    public function store(StorePedidoRequest $request)
    {
        $this->authorize('Crear pedidos', Pedido::class);
        $pedido = Pedido::create($request->validated());
        return response()->json(new PedidoResource($pedido), Response::HTTP_CREATED); // 201
    }

    public function update(UpdatePedidoRequest $request, Pedido $pedido)
    {
        $this->authorize('Actualizar pedidos', $pedido);
        $pedido->update($request->validated());
        return response()->json(new PedidoResource($pedido), Response::HTTP_OK); // 200
    }

    public function destroy(Pedido $pedido)
    {
        $this->authorize('Eliminar pedidos', $pedido);
        $pedido->delete();
        return response()->json(null, Response::HTTP_NO_CONTENT); // 204
    }
}