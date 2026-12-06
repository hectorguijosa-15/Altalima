<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use App\Http\Resources\PedidoCollection;
use App\Http\Requests\StorePedidoRequest;
use App\Http\Requests\UpdatePedidoRequest;
use App\Http\Resources\PedidoResource;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use OpenApi\Attributes as OA;

class PedidoController extends Controller
{
    use AuthorizesRequests;

    #[OA\Get(
        path: "/api/pedidos",
        summary: "Obtener todos los pedidos",
        tags: ["Pedidos"],
        security: [["sanctum" => []]],
        responses: [
            new OA\Response(response: 200, description: "Consulta exitosa"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Acceso denegado")
        ]
    )]
    #[OA\Get(
        path: "/api/pedidos/{pedido}",
        summary: "Consultar un registro - Pedidos",
        tags: ["Pedidos"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "pedido",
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
        path: "/api/pedidos",
        summary: "Registrar un nuevo registro - Pedidos",
        tags: ["Pedidos"],
        security: [["sanctum" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                required: ["id_cliente", "fecha_pedido", "fecha_entrega", "estado", "total_pedido"],
                properties: [
                    new OA\Property(property: "id_cliente", type: "integer", description: "Debe existir en clientes."),
                    new OA\Property(property: "fecha_pedido", type: "string", format: "date", example: "2026-12-03"),
                    new OA\Property(property: "fecha_entrega", type: "string", format: "date", example: "2026-12-03", description: "Debe ser igual o posterior a fecha_pedido."),
                    new OA\Property(property: "estado", type: "string", enum: ["pendiente", "en_proceso", "completado"]),
                    new OA\Property(property: "total_pedido", type: "number", minimum: 0)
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
        path: "/api/pedidos/{pedido}",
        summary: "Actualizar un registro - Pedidos",
        tags: ["Pedidos"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "pedido",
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
                required: ["id_cliente", "fecha_pedido", "fecha_entrega", "estado", "total_pedido"],
                properties: [
                    new OA\Property(property: "id_cliente", type: "integer", description: "Debe existir en clientes."),
                    new OA\Property(property: "fecha_pedido", type: "string", format: "date", example: "2026-12-03"),
                    new OA\Property(property: "fecha_entrega", type: "string", format: "date", example: "2026-12-03", description: "Debe ser igual o posterior a fecha_pedido."),
                    new OA\Property(property: "estado", type: "string", enum: ["pendiente", "en_proceso", "completado"]),
                    new OA\Property(property: "total_pedido", type: "number", minimum: 0)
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
        path: "/api/pedidos/{pedido}",
        summary: "Eliminar un registro - Pedidos",
        tags: ["Pedidos"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "pedido",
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
    public function index(Request $request)
    {
        // Admin y Trabajador: todos los pedidos (permiso "Ver pedidos")
        if ($request->user()->can('Ver pedidos')) {
            return new PedidoCollection(Pedido::all());
        }

        // Cliente: la política exige "Ver mis pedidos" y solo ve los suyos
        $this->authorize('viewAny', Pedido::class);

        $pedidos = Pedido::whereHas('cliente', function ($q) use ($request) {
            $q->where('user_id', $request->user()->id);
        })->get();

        return new PedidoCollection($pedidos);
    }

    public function show(Request $request, Pedido $pedido)
    {
        // Admin y Trabajador: cualquier pedido; Cliente: solo si es suyo (PedidoPolicy::view)
        if (! $request->user()->can('Ver pedidos')) {
            $this->authorize('view', $pedido);
        }

        $pedido = $pedido->load('cliente', 'detalles', 'pagos');
        return new PedidoResource($pedido);
    }

    public function store(StorePedidoRequest $request)
    {
        $this->authorize('Crear pedidos', Pedido::class);
        $pedido = Pedido::create($request->validated());
        return response()->json(new PedidoResource($pedido), Response::HTTP_CREATED); // 201
    }

    public function update(UpdatePedidoRequest $request, Pedido $pedido)
    {
        $this->authorize('Actualizar pedidos', $pedido);
        $pedido->update($request->validated());
        return response()->json(new PedidoResource($pedido), Response::HTTP_OK); // 200
    }

    public function destroy(Pedido $pedido)
    {
        $this->authorize('Eliminar pedidos', $pedido);
        $pedido->delete();
        return response()->json(null, Response::HTTP_NO_CONTENT); // 204
    }
}