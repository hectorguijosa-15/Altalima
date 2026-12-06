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
use OpenApi\Attributes as OA;

class DetallePedidoController extends Controller
{
    use AuthorizesRequests;

    #[OA\Get(
        path: "/api/detalle-pedidos",
        summary: "Consultar todos los registros - Detalles de pedido",
        tags: ["Detalles de pedido"],
        security: [["sanctum" => []]],
        responses: [
            new OA\Response(response: 200, description: "Operación exitosa"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Acceso denegado")
        ]
    )]
    #[OA\Get(
        path: "/api/detalle-pedidos/{detallePedido}",
        summary: "Consultar un registro - Detalles de pedido",
        tags: ["Detalles de pedido"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "detallePedido",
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
        path: "/api/detalle-pedidos",
        summary: "Registrar un nuevo registro - Detalles de pedido",
        tags: ["Detalles de pedido"],
        security: [["sanctum" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                required: ["id_pedido", "id_producto", "cantidad", "precio_unitario", "especificaciones"],
                properties: [
                    new OA\Property(property: "id_pedido", type: "integer", description: "Debe existir en pedidos."),
                    new OA\Property(property: "id_producto", type: "integer", description: "Debe existir en productos."),
                    new OA\Property(property: "cantidad", type: "number", minimum: 0.01),
                    new OA\Property(property: "precio_unitario", type: "number", minimum: 0),
                    new OA\Property(property: "especificaciones", type: "string", description: "Especificaciones del detalle del pedido.")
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
        path: "/api/detalle-pedidos/{detallePedido}",
        summary: "Actualizar un registro - Detalles de pedido",
        tags: ["Detalles de pedido"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "detallePedido",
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
                required: ["id_pedido", "id_producto", "cantidad", "precio_unitario", "especificaciones"],
                properties: [
                    new OA\Property(property: "id_pedido", type: "integer", description: "Debe existir en pedidos."),
                    new OA\Property(property: "id_producto", type: "integer", description: "Debe existir en productos."),
                    new OA\Property(property: "cantidad", type: "number", minimum: 0.01),
                    new OA\Property(property: "precio_unitario", type: "number", minimum: 0),
                    new OA\Property(property: "especificaciones", type: "string", description: "Especificaciones del detalle del pedido.")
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
        path: "/api/detalle-pedidos/{detallePedido}",
        summary: "Eliminar un registro - Detalles de pedido",
        tags: ["Detalles de pedido"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "detallePedido",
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