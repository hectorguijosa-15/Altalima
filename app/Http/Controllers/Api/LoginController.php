<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Response;

class LoginController extends Controller
{
    /**
     * Inicia sesión y devuelve un token de Sanctum.
     * POST /api/login  { "correo": "...", "contraseña": "..." }
     */
    public function store(Request $request)
    {
        $request->validate([
            'correo' => 'required|email',
            'contraseña' => 'required',
        ]);

        $user = User::where('email', $request->correo)->first();

        if (! $user || ! Hash::check($request->contraseña, $user->password)) {
            return response()->json(['message' => 'Credenciales inválidas'], Response::HTTP_UNAUTHORIZED);
        }

        return response()->json([
            'data' => [
                'atributos' => [
                    'id' => $user->id,
                    'nombre' => $user->name,
                    'correo' => $user->email,
                    'roles' => $user->getRoleNames(),
                ],
                'token' => $user->createToken('altalima-api')->plainTextToken,
            ],
        ], Response::HTTP_OK);
    }

    /**
     * Cierra sesión: revoca el token con el que se hizo la petición.
     * POST /api/logout  (requiere Bearer token)
     */
    public function destroy(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Sesión cerrada'], Response::HTTP_OK);
    }
}
