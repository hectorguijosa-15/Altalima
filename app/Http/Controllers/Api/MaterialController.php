<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Http\Resources\MaterialCollection;
use App\Http\Resources\MaterialResource;
use App\Http\Requests\StoreMaterialRequest;
use App\Http\Requests\UpdateMaterialRequest;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Symfony\Component\HttpFoundation\Response;
use OpenApi\Attributes as OA;

class MaterialController extends Controller
{
    use AuthorizesRequests;

    #[OA\Get(
        path: "/api/materiales",
        summary: "Obtener todos los materiales",
        tags: ["Materiales"],
        security: [["sanctum" => []]],
        responses: [
            new OA\Response(response: 200, description: "Consulta exitosa"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Acceso denegado")
        ]
    )]
    #[OA\Get(
        path: "/api/materiales/{material}",
        summary: "Consultar un registro - Materiales",
        tags: ["Materiales"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "material",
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
        path: "/api/materiales",
        summary: "Registrar un nuevo registro - Materiales",
        tags: ["Materiales"],
        security: [["sanctum" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                required: ["nombre", "unidad_medida", "stock_actual", "stock_minimo", "costo_unitario"],
                properties: [
                    new OA\Property(property: "nombre", type: "string", maxLength: 255),
                    new OA\Property(property: "unidad_medida", type: "string", maxLength: 255),
                    new OA\Property(property: "stock_actual", type: "number", minimum: 0),
                    new OA\Property(property: "stock_minimo", type: "number", minimum: 0),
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
        path: "/api/materiales/{material}",
        summary: "Actualizar un registro - Materiales",
        tags: ["Materiales"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "material",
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
                required: ["nombre", "unidad_medida", "stock_actual", "stock_minimo", "costo_unitario"],
                properties: [
                    new OA\Property(property: "nombre", type: "string", maxLength: 255),
                    new OA\Property(property: "unidad_medida", type: "string", maxLength: 255),
                    new OA\Property(property: "stock_actual", type: "number", minimum: 0),
                    new OA\Property(property: "stock_minimo", type: "number", minimum: 0),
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
        path: "/api/materiales/{material}",
        summary: "Eliminar un registro - Materiales",
        tags: ["Materiales"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "material",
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
        $this->authorize('Ver materiales', Material::class);
        return new MaterialCollection(Material::all());
    }

    public function show(Material $material)
    {
        $this->authorize('Ver materiales', $material);
        $material = $material->load('detallesCompra', 'movimientos');
        return new MaterialResource($material);
    }

    public function store(StoreMaterialRequest $request)
    {
        $this->authorize('Crear materiales', Material::class);
        $material = Material::create($request->validated());
        return response()->json(new MaterialResource($material), Response::HTTP_CREATED); // 201
    }

    public function update(UpdateMaterialRequest $request, Material $material)
    {
        $this->authorize('Actualizar materiales', $material);
        $material->update($request->validated());
        return response()->json(new MaterialResource($material), Response::HTTP_OK); // 200
    }

    public function destroy(Material $material)
    {
        $this->authorize('Eliminar materiales', $material);
        $material->delete();
        return response()->json(null, Response::HTTP_NO_CONTENT); // 204
    }
}