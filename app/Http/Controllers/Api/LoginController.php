<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Response;
use OpenApi\Attributes as OA;

class LoginController extends Controller
{
    #[OA\Post(
        path: "/api/login",
        summary: "Iniciar sesión",
        tags: ["Autenticación"],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: "application/json",
                schema: new OA\Schema(ref: "#/components/schemas/User")
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Inicio de sesión exitoso"),
            new OA\Response(response: 401, description: "Credenciales inválidas")
        ]
)]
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
    #[OA\Post(
        path: "/api/logout",
        summary: "Cerrar sesión",
        tags: ["Autenticación"],
        security: [["sanctum" => []]],
        responses: [
            new OA\Response(response: 200, description: "Sesión cerrada"),
            new OA\Response(response: 401, description: "Usuario no autenticado")
        ]
    )]
    public function destroy(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Sesión cerrada'
        ], Response::HTTP_OK);
    }
}
