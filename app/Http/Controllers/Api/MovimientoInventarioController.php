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
use OpenApi\Attributes as OA;

class MovimientoInventarioController extends Controller
{
    use AuthorizesRequests;

    #[OA\Get(
        path: "/api/movimientos",
        summary: "Obtener todos los movimientos de inventario",
        tags: ["Movimientos de Inventario"],
        security: [["sanctum" => []]],
        responses: [
            new OA\Response(response: 200, description: "Consulta exitosa"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Acceso denegado")
        ]
    )]
    #[OA\Get(
        path: "/api/movimientos/{movimiento}",
        summary: "Consultar un registro - Movimientos de Inventario",
        tags: ["Movimientos de Inventario"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "movimiento",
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
        path: "/api/movimientos",
        summary: "Registrar un nuevo registro - Movimientos de Inventario",
        tags: ["Movimientos de Inventario"],
        security: [["sanctum" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            description: "Debe proporcionar un producto o un material existente (al menos uno no nulo).",
            content: new OA\JsonContent(
                type: "object",
                required: ["tipo_movimiento", "cantidad", "fecha_movimiento", "motivo"],
                properties: [
                    new OA\Property(property: "id_producto", type: "integer", nullable: true, description: "Debe existir en productos."),
                    new OA\Property(property: "id_material", type: "integer", nullable: true, description: "Debe existir en materials."),
                    new OA\Property(property: "tipo_movimiento", type: "string", enum: ["entrada", "salida"]),
                    new OA\Property(property: "cantidad", type: "number", minimum: 0.01),
                    new OA\Property(property: "fecha_movimiento", type: "string", format: "date", example: "2026-12-03"),
                    new OA\Property(property: "motivo", type: "string")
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
        path: "/api/movimientos/{movimiento}",
        summary: "Actualizar un registro - Movimientos de Inventario",
        tags: ["Movimientos de Inventario"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "movimiento",
                in: "path",
                required: true,
                description: "Identificador del registro",
                schema: new OA\Schema(type: "integer", example: 1)
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            description: "Debe proporcionar un producto o un material existente (al menos uno no nulo).",
            content: new OA\JsonContent(
                type: "object",
                required: ["tipo_movimiento", "cantidad", "fecha_movimiento", "motivo"],
                properties: [
                    new OA\Property(property: "id_producto", type: "integer", nullable: true, description: "Debe existir en productos."),
                    new OA\Property(property: "id_material", type: "integer", nullable: true, description: "Debe existir en materials."),
                    new OA\Property(property: "tipo_movimiento", type: "string", enum: ["entrada", "salida"]),
                    new OA\Property(property: "cantidad", type: "number", minimum: 0.01),
                    new OA\Property(property: "fecha_movimiento", type: "string", format: "date", example: "2026-12-03"),
                    new OA\Property(property: "motivo", type: "string")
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
        path: "/api/movimientos/{movimiento}",
        summary: "Eliminar un registro - Movimientos de Inventario",
        tags: ["Movimientos de Inventario"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "movimiento",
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