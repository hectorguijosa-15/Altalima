<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

use App\Models\User;

uses(RefreshDatabase::class);
uses(WithFaker::class);


// Prueba para iniciar sesion con credenciales correctas y verificar la creacion del token
test('login', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    $user = User::factory()->create()->assignRole('Administrador');

    $data = [
        'correo' => $user->email,
        'contraseña' => 'password',
    ];

    $response = $this->postJson('/api/login', $data);

    $response->assertStatus(Response::HTTP_OK)
        ->assertJsonStructure([
            'data' => [
                'atributos' => [
                    'id',
                    'nombre',
                    'correo',
                    'roles',
                ],
                'token',
            ]
        ]);

    $this->assertDatabaseHas('personal_access_tokens', [
        'tokenable_id' => $user->id,
        'name' => 'altalima-api',
    ]);
});


// Prueba para comprobar que no se pueda iniciar sesion con credenciales incorrectas
test('login_incorrecto', function () {
    $user = User::factory()->create();

    $data = [
        'correo' => $user->email,
        'contraseña' => 'incorrecta',
    ];

    $response = $this->postJson('/api/login', $data);

    $response->assertStatus(Response::HTTP_UNAUTHORIZED);

    $this->assertDatabaseMissing('personal_access_tokens', [
        'tokenable_id' => $user->id,
    ]);
});


// Prueba para verificar la validacion de los campos obligatorios al iniciar sesion
test('login_sin_datos', function () {
    $response = $this->postJson('/api/login', []);

    $response->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
        ->assertJsonValidationErrors([
            'correo',
            'contraseña',
        ]);
});


// Prueba para cerrar sesion y comprobar que el token sea eliminado de la base de datos
test('logout', function () {
    $user = User::factory()->create();

    $token = $user->createToken('altalima-api');

    $response = $this->withToken($token->plainTextToken)
        ->postJson('/api/logout');

    $response->assertStatus(Response::HTTP_OK)
        ->assertJson([
            'message' => 'Sesión cerrada',
        ]);

    $this->assertDatabaseMissing('personal_access_tokens', [
        'id' => $token->accessToken->id,
    ]);
});


// Prueba para comprobar que no se pueda cerrar sesion sin estar autenticado
test('logout_sin_token', function () {
    $response = $this->postJson('/api/logout');

    $response->assertStatus(Response::HTTP_UNAUTHORIZED);
});