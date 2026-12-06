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
use OpenApi\Attributes as OA;

class DetalleCompraController extends Controller
{
    use AuthorizesRequests;

    #[OA\Get(
        path: "/api/detalle-compras",
        summary: "Consultar todos los registros - Detalles de compra",
        tags: ["Detalles de compra"],
        security: [["sanctum" => []]],
        responses: [
            new OA\Response(response: 200, description: "Operación exitosa"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Acceso denegado")
        ]
    )]
    #[OA\Get(
        path: "/api/detalle-compras/{detalleCompra}",
        summary: "Consultar un registro - Detalles de compra",
        tags: ["Detalles de compra"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "detalleCompra",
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
        path: "/api/detalle-compras",
        summary: "Registrar un nuevo registro - Detalles de compra",
        tags: ["Detalles de compra"],
        security: [["sanctum" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                required: ["id_compra", "id_material", "cantidad", "costo_unitario"],
                properties: [
                    new OA\Property(property: "id_compra", type: "integer", description: "Debe existir en compras."),
                    new OA\Property(property: "id_material", type: "integer", description: "Debe existir en materials."),
                    new OA\Property(property: "cantidad", type: "number", minimum: 0.01),
                    new OA\Property(property: "costo_unitario", type: "number", minimum: 0)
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
        path: "/api/detalle-compras/{detalleCompra}",
        summary: "Actualizar un registro - Detalles de compra",
        tags: ["Detalles de compra"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "detalleCompra",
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
                required: ["id_compra", "id_material", "cantidad", "costo_unitario"],
                properties: [
                    new OA\Property(property: "id_compra", type: "integer", description: "Debe existir en compras."),
                    new OA\Property(property: "id_material", type: "integer", description: "Debe existir en materials."),
                    new OA\Property(property: "cantidad", type: "number", minimum: 0.01),
                    new OA\Property(property: "costo_unitario", type: "number", minimum: 0)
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
        path: "/api/detalle-compras/{detalleCompra}",
        summary: "Eliminar un registro - Detalles de compra",
        tags: ["Detalles de compra"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "detalleCompra",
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