<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use App\Models\User;

use App\Http\Resources\ClienteCollection;
use App\Http\Resources\ClienteResource;
use App\Http\Requests\StoreClienteRequest;
use App\Http\Requests\UpdateClienteRequest;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;
use OpenApi\Attributes as OA;

class ClienteController extends Controller
{
    use AuthorizesRequests;

    #[OA\Get(
        path: "/api/clientes",
        summary: "Obtener todos los clientes",
        tags: ["Clientes"],
        security: [["sanctum" => []]],
        responses: [
            new OA\Response(response: 200, description: "Consulta exitosa"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Acceso denegado")
        ]
    )]
    #[OA\Get(
        path: "/api/clientes/{cliente}",
        summary: "Consultar un registro - Clientes",
        tags: ["Clientes"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "cliente",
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
        path: "/api/clientes",
        summary: "Registrar un nuevo registro - Clientes",
        tags: ["Clientes"],
        security: [["sanctum" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                required: ["nombre", "telefono", "direccion", "correo"],
                properties: [
                    new OA\Property(property: "nombre", type: "string", maxLength: 255),
                    new OA\Property(property: "telefono", type: "string", maxLength: 255),
                    new OA\Property(property: "direccion", type: "string"),
                    new OA\Property(property: "correo", type: "string", format: "email", maxLength: 255)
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
        path: "/api/clientes/{cliente}",
        summary: "Actualizar un registro - Clientes",
        tags: ["Clientes"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "cliente",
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
                required: ["nombre", "telefono", "direccion", "correo"],
                properties: [
                    new OA\Property(property: "nombre", type: "string", maxLength: 255),
                    new OA\Property(property: "telefono", type: "string", maxLength: 255),
                    new OA\Property(property: "direccion", type: "string"),
                    new OA\Property(property: "correo", type: "string", format: "email", maxLength: 255)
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
        path: "/api/clientes/{cliente}",
        summary: "Eliminar un registro - Clientes",
        tags: ["Clientes"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "cliente",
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
        $this->authorize('Ver clientes', Cliente::class);
        return new ClienteCollection(Cliente::all());
    }

    public function show(Cliente $cliente)
    {
        $this->authorize('Ver clientes', $cliente);
        $cliente = $cliente->load('pedidos');
        return new ClienteResource($cliente);
    }

    public function store(StoreClienteRequest $request)
    {
        $this->authorize('Crear clientes', Cliente::class);

        $data = $request->validated();

        $cliente = DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['nombre'],
                'email' => $data['correo'],
                'password' => Hash::make(
                    app()->environment('local', 'testing')
                        ? 'password'
                        : \Illuminate\Support\Str::random(32)
                ),
            ]);

            $user->assignRole('Cliente');

            $data['user_id'] = $user->id;

            return Cliente::create($data);
        });

        return response()->json(new ClienteResource($cliente), Response::HTTP_CREATED); // 201
    }

    public function update(UpdateClienteRequest $request, Cliente $cliente)
    {
        $this->authorize('Actualizar clientes', $cliente);

        $data = $request->validated();

        DB::transaction(function () use ($cliente, $data) {
            $cliente->update($data);

            if ($cliente->user) {
                $cliente->user->update([
                    'name' => $data['nombre'],
                    'email' => $data['correo'],
                ]);
            }
        });

        return response()->json(new ClienteResource($cliente), Response::HTTP_OK); // 200
    }

    public function destroy(Cliente $cliente)
    {
        $this->authorize('Eliminar clientes', $cliente);
        $cliente->delete();
        return response()->json(null, Response::HTTP_NO_CONTENT); // 204
    }
}