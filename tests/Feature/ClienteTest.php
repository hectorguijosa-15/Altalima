<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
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
                ],
                'relaciones' => [
                    'pedidos',
                ]
            ]
        ]);
});


// Prueba para registrar un cliente y comprobar que existe en la base de datos
test('store', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Administrador'));

    $data = [
        'nombre' => $this->faker->name(),
        'telefono' => $this->faker->phoneNumber(),
        'direccion' => $this->faker->address(),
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
            ],
            'relaciones' => [
                'pedidos',
            ]
        ]);

    $this->assertDatabaseHas('clientes', [
        'nombre' => $data['nombre'],
        'telefono' => $data['telefono'],
        'direccion' => $data['direccion'],
    ]);
});


// Prueba para actualizar un cliente y verificar los cambios en la base de datos
test('update', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Trabajador'));

    $cliente = Cliente::factory()->create();

    $data = [
        'nombre' => 'Cliente actualizado',
        'telefono' => '7861234567',
        'direccion' => 'Direccion actualizada',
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