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
use OpenApi\Attributes as OA;

class ProductoController extends Controller
{
    use AuthorizesRequests;

    #[OA\Get(
        path: "/api/productos",
        summary: "Obtener todos los productos",
        tags: ["Productos"],
        security: [["sanctum" => []]],
        responses: [
            new OA\Response(response: 200, description: "Consulta exitosa"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Acceso denegado")
        ]
    )]
    #[OA\Get(
        path: "/api/productos/{producto}",
        summary: "Consultar un registro - Productos",
        tags: ["Productos"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "producto",
                in: "path",
                required: true,
                description: "Identificador del registro",
                schema: new OA\Schema(type: "integer", example: 1)
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Consulta exitosa"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Acceso denegado"),
            new OA\Response(response: 404, description: "Registro no encontrado")
        ]
    )]
    #[OA\Post(
        path: "/api/productos",
        summary: "Registrar un nuevo registro - Productos",
        tags: ["Productos"],
        security: [["sanctum" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                required: ["nombre", "modelo", "medidas", "descripcion", "precio_venta", "stock_actual", "stock_minimo"],
                properties: [
                    new OA\Property(property: "nombre", type: "string", maxLength: 255),
                    new OA\Property(property: "modelo", type: "string", maxLength: 255),
                    new OA\Property(property: "medidas", type: "string", maxLength: 255),
                    new OA\Property(property: "descripcion", type: "string"),
                    new OA\Property(property: "precio_venta", type: "number", minimum: 0),
                    new OA\Property(property: "stock_actual", type: "number", minimum: 0),
                    new OA\Property(property: "stock_minimo", type: "number", minimum: 0)
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: "Registro creado"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Acceso denegado"),
            new OA\Response(response: 422, description: "Datos inválidos")
        ]
    )]
    #[OA\Put(
        path: "/api/productos/{producto}",
        summary: "Actualizar un registro - Productos",
        tags: ["Productos"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "producto",
                in: "path",
                required: true,
                description: "Identificador del registro",
                schema: new OA\Schema(type: "integer", example: 1)
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                required: ["nombre", "modelo", "medidas", "descripcion", "precio_venta", "stock_actual", "stock_minimo"],
                properties: [
                    new OA\Property(property: "nombre", type: "string", maxLength: 255),
                    new OA\Property(property: "modelo", type: "string", maxLength: 255),
                    new OA\Property(property: "medidas", type: "string", maxLength: 255),
                    new OA\Property(property: "descripcion", type: "string"),
                    new OA\Property(property: "precio_venta", type: "number", minimum: 0),
                    new OA\Property(property: "stock_actual", type: "number", minimum: 0),
                    new OA\Property(property: "stock_minimo", type: "number", minimum: 0)
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Operación exitosa"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Acceso denegado"),
            new OA\Response(response: 404, description: "Registro no encontrado"),
            new OA\Response(response: 422, description: "Datos inválidos")
        ]
    )]
    #[OA\Delete(
        path: "/api/productos/{producto}",
        summary: "Eliminar un registro - Productos",
        tags: ["Productos"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "producto",
                in: "path",
                required: true,
                description: "Identificador del registro",
                schema: new OA\Schema(type: "integer", example: 1)
            )
        ],
        responses: [
            new OA\Response(response: 204, description: "Registro eliminado"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Acceso denegado"),
            new OA\Response(response: 404, description: "Registro no encontrado")
        ]
    )]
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