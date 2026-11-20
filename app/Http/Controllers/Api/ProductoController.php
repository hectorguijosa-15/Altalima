<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Producto;

use App\Http\Resources\ProductoCollection;
use App\Http\Resources\ProductoResource;
use App\Http\Requests\StoreProductoRequest;
use App\Http\Requests\UpdateProductoRequest;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Symfony\Component\HttpFoundation\Response;

class ProductoController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $this->authorize('Ver productos', Producto::class);
        return new ProductoCollection(Producto::all());
    }

    public function show(Producto $producto)
    {
        $this->authorize('Ver productos', $producto);
        $producto = $producto->load('detallesPedido', 'movimientos');
        return new ProductoResource($producto);
    }

    public function store(StoreProductoRequest $request)
    {
        $this->authorize('Crear productos', Producto::class);
        $producto = Producto::create($request->validated());
        return response()->json(new ProductoResource($producto), Response::HTTP_CREATED); // 201
    }

    public function update(UpdateProductoRequest $request, Producto $producto)
    {
        $this->authorize('Actualizar productos', $producto);
        $producto->update($request->validated());
        return response()->json(new ProductoResource($producto), Response::HTTP_OK); // 200
    }

    public function destroy(Producto $producto)
    {
        $this->authorize('Eliminar productos', $producto);
        $producto->delete();
        return response()->json(null, Response::HTTP_NO_CONTENT); // 204
    }
}