<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pago;
use App\Http\Requests\StorePagoRequest;
use App\Http\Requests\UpdatePagoRequest;
use App\Http\Resources\PagoCollection;
use App\Http\Resources\PagoResource;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Symfony\Component\HttpFoundation\Response;
use OpenApi\Attributes as OA;

class PagoController extends Controller
{
    use AuthorizesRequests;

    #[OA\Get(
        path: "/api/pagos",
        summary: "Obtener todos los pagos",
        tags: ["Pagos"],
        security: [["sanctum" => []]],
        responses: [
            new OA\Response(response: 200, description: "Consulta exitosa"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Acceso denegado")
        ]
    )]
    #[OA\Get(
        path: "/api/pagos/{pago}",
        summary: "Consultar un registro - Pagos",
        tags: ["Pagos"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "pago",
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
        path: "/api/pagos",
        summary: "Registrar un nuevo registro - Pagos",
        tags: ["Pagos"],
        security: [["sanctum" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                required: ["id_pedido", "fecha_pago", "monto", "metodo_pago", "estado"],
                properties: [
                    new OA\Property(property: "id_pedido", type: "integer", description: "Debe existir en pedidos."),
                    new OA\Property(property: "fecha_pago", type: "string", format: "date", example: "2026-12-03"),
                    new OA\Property(property: "monto", type: "number", minimum: 0),
                    new OA\Property(property: "metodo_pago", type: "string", enum: ["efectivo", "tarjeta", "transferencia"]),
                    new OA\Property(property: "estado", type: "string", enum: ["pendiente", "pagado"])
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
        path: "/api/pagos/{pago}",
        summary: "Actualizar un registro - Pagos",
        tags: ["Pagos"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "pago",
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
                required: ["id_pedido", "fecha_pago", "monto", "metodo_pago", "estado"],
                properties: [
                    new OA\Property(property: "id_pedido", type: "integer", description: "Debe existir en pedidos."),
                    new OA\Property(property: "fecha_pago", type: "string", format: "date", example: "2026-12-03"),
                    new OA\Property(property: "monto", type: "number", minimum: 0),
                    new OA\Property(property: "metodo_pago", type: "string", enum: ["efectivo", "tarjeta", "transferencia"]),
                    new OA\Property(property: "estado", type: "string", enum: ["pendiente", "pagado"])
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
        path: "/api/pagos/{pago}",
        summary: "Eliminar un registro - Pagos",
        tags: ["Pagos"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "pago",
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
        $this->authorize('Ver pagos', Pago::class);
        return new PagoCollection(Pago::all());
    }

    public function show(Pago $pago)
    {
        $this->authorize('Ver pagos', $pago);
        $pago = $pago->load('pedido');
        return new PagoResource($pago);
    }

    public function store(StorePagoRequest $request)
    {
        $this->authorize('Crear pagos', Pago::class);
        $pago = Pago::create($request->validated());
        return response()->json(new PagoResource($pago), Response::HTTP_CREATED); // 201
    }

    public function update(UpdatePagoRequest $request, Pago $pago)
    {
        $this->authorize('Actualizar pagos', $pago);
        $pago->update($request->validated());
        return response()->json(new PagoResource($pago), Response::HTTP_OK); // 200
    }

    public function destroy(Pago $pago)
    {
        $this->authorize('Eliminar pagos', $pago);
        $pago->delete();
        return response()->json(null, Response::HTTP_NO_CONTENT); // 204
    }
}