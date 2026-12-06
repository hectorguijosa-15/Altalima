<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Compra;

use App\Http\Resources\CompraCollection;
use App\Http\Resources\CompraResource;
use App\Http\Requests\StoreCompraRequest;
use App\Http\Requests\UpdateCompraRequest;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Symfony\Component\HttpFoundation\Response;
use OpenApi\Attributes as OA;

class CompraController extends Controller
{
    use AuthorizesRequests;

    #[OA\Get(
        path: "/api/compras",
        summary: "Obtener todas las compras",
        tags: ["Compras"],
        security: [["sanctum" => []]],
        responses: [
            new OA\Response(response: 200, description: "Consulta exitosa"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Acceso denegado")
        ]
    )]
    #[OA\Get(
        path: "/api/compras/{compra}",
        summary: "Consultar un registro - Compras",
        tags: ["Compras"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "compra",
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
        path: "/api/compras",
        summary: "Registrar un nuevo registro - Compras",
        tags: ["Compras"],
        security: [["sanctum" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                required: ["id_proovedor", "fecha_compra", "total_compra", "estado_pago"],
                properties: [
                    new OA\Property(property: "id_proovedor", type: "integer", description: "Debe existir en proovedors."),
                    new OA\Property(property: "fecha_compra", type: "string", format: "date", example: "2026-12-03"),
                    new OA\Property(property: "total_compra", type: "number", minimum: 0),
                    new OA\Property(property: "estado_pago", type: "string", enum: ["pendiente", "pagado"])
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
        path: "/api/compras/{compra}",
        summary: "Actualizar un registro - Compras",
        tags: ["Compras"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "compra",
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
                required: ["id_proovedor", "fecha_compra", "total_compra", "estado_pago"],
                properties: [
                    new OA\Property(property: "id_proovedor", type: "integer", description: "Debe existir en proovedors."),
                    new OA\Property(property: "fecha_compra", type: "string", format: "date", example: "2026-12-03"),
                    new OA\Property(property: "total_compra", type: "number", minimum: 0),
                    new OA\Property(property: "estado_pago", type: "string", enum: ["pendiente", "pagado"])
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
        path: "/api/compras/{compra}",
        summary: "Eliminar un registro - Compras",
        tags: ["Compras"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "compra",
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
        $this->authorize('Ver compras', Compra::class);
        return new CompraCollection(Compra::all());
    }

    public function show(Compra $compra)
    {
        $this->authorize('Ver compras', $compra);
        $compra = $compra->load('proovedor', 'detalles');
        return new CompraResource($compra);
    }

    public function store(StoreCompraRequest $request)
    {
        $this->authorize('Crear compras', Compra::class);
        $compra = Compra::create($request->validated());
        return response()->json(new CompraResource($compra), Response::HTTP_CREATED); // 201
    }

    public function update(UpdateCompraRequest $request, Compra $compra)
    {
        $this->authorize('Actualizar compras', $compra);
        $compra->update($request->validated());
        return response()->json(new CompraResource($compra), Response::HTTP_OK); // 200
    }

    public function destroy(Compra $compra)
    {
        $this->authorize('Eliminar compras', $compra);
        $compra->delete();
        return response()->json(null, Response::HTTP_NO_CONTENT); // 204
    }
}