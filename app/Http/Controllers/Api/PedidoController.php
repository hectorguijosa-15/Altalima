<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use App\Http\Resources\PedidoCollection;
use App\Http\Requests\StorePedidoRequest;
use App\Http\Requests\UpdatePedidoRequest;
use App\Http\Resources\PedidoResource;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PedidoController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        // Admin y Trabajador: todos los pedidos (permiso "Ver pedidos")
        if ($request->user()->can('Ver pedidos')) {
            return new PedidoCollection(Pedido::all());
        }

        // Cliente: la política exige "Ver mis pedidos" y solo ve los suyos
        $this->authorize('viewAny', Pedido::class);

        $pedidos = Pedido::whereHas('cliente', function ($q) use ($request) {
            $q->where('user_id', $request->user()->id);
        })->get();

        return new PedidoCollection($pedidos);
    }

    public function show(Request $request, Pedido $pedido)
    {
        // Admin y Trabajador: cualquier pedido; Cliente: solo si es suyo (PedidoPolicy::view)
        if (! $request->user()->can('Ver pedidos')) {
            $this->authorize('view', $pedido);
        }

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
