<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

use App\Models\Cliente;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);
uses(WithFaker::class);


// Prueba para consultar todos los clientes y validar la estructura JSON
test('index', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Trabajador'));

    Cliente::factory(3)->create();

    $response = $this->getJson('/api/clientes');

    $response->assertStatus(Response::HTTP_OK)
        ->assertJsonCount(3, 'data')
        ->assertJsonStructure([
            'data' => [
                [
                    'id',
                    'tipo',
                    'atributos' => [
                        'nombre',
                        'telefono',
                        'direccion',
                        'correo',
                    ]
                ]
            ]
        ]);
});


// Prueba para consultar un cliente especifico y validar sus relaciones
test('show', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Trabajador'));

    $cliente = Cliente::factory()->create();

    $response = $this->getJson("/api/clientes/{$cliente->id_cliente}");

    $response->assertStatus(Response::HTTP_OK)
        ->assertJsonStructure([
            'data' => [
                'id',
                'tipo',
                'atributos' => [
                    'nombre',
                    'telefono',
                    'direccion',
                    'correo',
                ],
                'relaciones' => [
                    'pedidos',
                ]
            ]
        ]);
});


// Prueba para registrar un cliente y comprobar su cuenta de usuario
test('store', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Administrador'));

    $data = [
        'nombre' => $this->faker->name(),
        'telefono' => $this->faker->phoneNumber(),
        'direccion' => $this->faker->address(),
        'correo' => $this->faker->safeEmail(),
    ];

    $response = $this->postJson('/api/clientes', $data);

    $response->assertStatus(Response::HTTP_CREATED)
        ->assertJsonStructure([
            'id',
            'tipo',
            'atributos' => [
                'nombre',
                'telefono',
                'direccion',
                'correo',
            ],
            'relaciones' => [
                'pedidos',
            ]
        ]);

    $this->assertDatabaseHas('users', [
        'name' => $data['nombre'],
        'email' => $data['correo'],
    ]);

    $user = User::where('email', $data['correo'])->first();

    $this->assertNotNull($user);
    $this->assertTrue($user->hasRole('Cliente'));
    $this->assertTrue(Hash::check('password', $user->password));

    $this->assertDatabaseHas('clientes', [
        'user_id' => $user->id,
        'nombre' => $data['nombre'],
        'telefono' => $data['telefono'],
        'direccion' => $data['direccion'],
        'correo' => $data['correo'],
    ]);
});


// Prueba para actualizar un cliente y su cuenta de usuario
test('update', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Trabajador'));

    $user = User::factory()->create()->assignRole('Cliente');

    $cliente = Cliente::factory()->create([
        'user_id' => $user->id,
        'nombre' => $user->name,
        'correo' => $user->email,
    ]);

    $data = [
        'nombre' => 'Cliente actualizado',
        'telefono' => '7861234567',
        'direccion' => 'Direccion actualizada',
        'correo' => 'clienteactualizado@example.com',
    ];

    $response = $this->putJson("/api/clientes/{$cliente->id_cliente}", $data);

    $response->assertStatus(Response::HTTP_OK)
        ->assertJsonStructure([
            'id',
            'tipo',
            'atributos' => [
                'nombre',
                'telefono',
                'direccion',
                'correo',
            ],
            'relaciones' => [
                'pedidos',
            ]
        ]);

    $this->assertDatabaseHas('clientes', [
        'id_cliente' => $cliente->id_cliente,
        'nombre' => 'Cliente actualizado',
        'telefono' => '7861234567',
        'direccion' => 'Direccion actualizada',
        'correo' => 'clienteactualizado@example.com',
    ]);

    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'name' => 'Cliente actualizado',
        'email' => 'clienteactualizado@example.com',
    ]);
});


// Prueba para eliminar un cliente y comprobar que ya no existe en la base de datos
test('destroy', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Administrador'));

    $cliente = Cliente::factory()->create();

    $response = $this->deleteJson("/api/clientes/{$cliente->id_cliente}");

    $response->assertStatus(Response::HTTP_NO_CONTENT);

    $this->assertDatabaseMissing('clientes', [
        'id_cliente' => $cliente->id_cliente,
    ]);
});


// Prueba para comprobar que un trabajador no pueda eliminar clientes
test('destroy_trabajador', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Trabajador'));

    $cliente = Cliente::factory()->create();

    $response = $this->deleteJson("/api/clientes/{$cliente->id_cliente}");

    $response->assertStatus(Response::HTTP_FORBIDDEN);

    $this->assertDatabaseHas('clientes', [
        'id_cliente' => $cliente->id_cliente,
    ]);
});


// Prueba para comprobar que un usuario con el rol Cliente no pueda consultar el listado de clientes
test('index_cliente', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Cliente'));

    Cliente::factory(3)->create();

    $response = $this->getJson('/api/clientes');

    $response->assertStatus(Response::HTTP_FORBIDDEN);
});