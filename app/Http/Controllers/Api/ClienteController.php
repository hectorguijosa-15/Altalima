<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cliente;

use App\Http\Resources\ClienteCollection;
use App\Http\Resources\ClienteResource;
use App\Http\Requests\StoreClienteRequest;
use App\Http\Requests\UpdateClienteRequest;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Symfony\Component\HttpFoundation\Response;

class ClienteController extends Controller
{
    use AuthorizesRequests;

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
        $cliente = Cliente::create($request->validated());
        return response()->json(new ClienteResource($cliente), Response::HTTP_CREATED); // 201
    }

    public function update(UpdateClienteRequest $request, Cliente $cliente)
    {
        $this->authorize('Actualizar clientes', $cliente);
        $cliente->update($request->validated());
        return response()->json(new ClienteResource($cliente), Response::HTTP_OK); // 200
    }

    public function destroy(Cliente $cliente)
    {
        $this->authorize('Eliminar clientes', $cliente);
        $cliente->delete();
        return response()->json(null, Response::HTTP_NO_CONTENT); // 204
    }
}