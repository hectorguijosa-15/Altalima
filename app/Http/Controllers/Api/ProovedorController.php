<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Proovedor;

use App\Http\Resources\ProovedorCollection;
use App\Http\Resources\ProovedorResource;
use App\Http\Requests\StoreProovedorRequest;
use App\Http\Requests\UpdateProovedorRequest;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Symfony\Component\HttpFoundation\Response;
use OpenApi\Attributes as OA;

class ProovedorController extends Controller
{
    use AuthorizesRequests;

    #[OA\Get(
        path: "/api/proovedores",
        summary: "Obtener todos los proveedores",
        tags: ["Proveedores"],
        security: [["sanctum" => []]],
        responses: [
            new OA\Response(response: 200, description: "Consulta exitosa"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Acceso denegado")
        ]
    )]
    #[OA\Get(
        path: "/api/proovedores/{proovedor}",
        summary: "Consultar un registro - Proveedores",
        tags: ["Proveedores"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "proovedor",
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
        path: "/api/proovedores",
        summary: "Registrar un nuevo registro - Proveedores",
        tags: ["Proveedores"],
        security: [["sanctum" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                required: ["nombre", "telefono", "direccion"],
                properties: [
                    new OA\Property(property: "nombre", type: "string", maxLength: 255),
                    new OA\Property(property: "telefono", type: "string", maxLength: 255),
                    new OA\Property(property: "direccion", type: "string")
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
        path: "/api/proovedores/{proovedor}",
        summary: "Actualizar un registro - Proveedores",
        tags: ["Proveedores"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "proovedor",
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
                required: ["nombre", "telefono", "direccion"],
                properties: [
                    new OA\Property(property: "nombre", type: "string", maxLength: 255),
                    new OA\Property(property: "telefono", type: "string", maxLength: 255),
                    new OA\Property(property: "direccion", type: "string")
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
        path: "/api/proovedores/{proovedor}",
        summary: "Eliminar un registro - Proveedores",
        tags: ["Proveedores"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "proovedor",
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
        $this->authorize('Ver proveedores', Proovedor::class);
        return new ProovedorCollection(Proovedor::all());
    }

    public function show(Proovedor $proovedor)
    {
        $this->authorize('Ver proveedores', $proovedor);
        $proovedor = $proovedor->load('compras');
        return new ProovedorResource($proovedor);
    }

    public function store(StoreProovedorRequest $request)
    {
        $this->authorize('Crear proveedores', Proovedor::class);
        $proovedor = Proovedor::create($request->validated());
        return response()->json(new ProovedorResource($proovedor), Response::HTTP_CREATED); // 201
    }

    public function update(UpdateProovedorRequest $request, Proovedor $proovedor)
    {
        $this->authorize('Actualizar proveedores', $proovedor);
        $proovedor->update($request->validated());
        return response()->json(new ProovedorResource($proovedor), Response::HTTP_OK); // 200
    }

    public function destroy(Proovedor $proovedor)
    {
        $this->authorize('Eliminar proveedores', $proovedor);
        $proovedor->delete();
        return response()->json(null, Response::HTTP_NO_CONTENT); // 204
    }
}