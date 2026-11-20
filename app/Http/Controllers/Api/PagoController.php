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

class PagoController extends Controller
{
    use AuthorizesRequests;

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