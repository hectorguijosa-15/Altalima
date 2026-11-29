<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

use App\Models\Proovedor;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);
uses(WithFaker::class);


// Prueba para consultar todos los proveedores y validar la estructura JSON
test('index', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Trabajador'));

    Proovedor::factory(3)->create();

    $response = $this->getJson('/api/proovedores');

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


// Prueba para consultar un proveedor especifico y validar sus relaciones
test('show', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Trabajador'));

    $proovedor = Proovedor::factory()->create();

    $response = $this->getJson("/api/proovedores/{$proovedor->id_proovedor}");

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
                    'compras',
                ]
            ]
        ]);
});


// Prueba para registrar un proveedor y comprobar que existe en la base de datos
test('store', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Administrador'));

    $data = [
        'nombre' => $this->faker->company(),
        'telefono' => $this->faker->phoneNumber(),
        'direccion' => $this->faker->address(),
    ];

    $response = $this->postJson('/api/proovedores', $data);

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
                'compras',
            ]
        ]);

    $this->assertDatabaseHas('proovedors', [
        'nombre' => $data['nombre'],
        'telefono' => $data['telefono'],
        'direccion' => $data['direccion'],
    ]);
});


// Prueba para actualizar un proveedor y verificar los cambios en la base de datos
test('update', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Administrador'));

    $proovedor = Proovedor::factory()->create();

    $data = [
        'nombre' => 'Proveedor actualizado',
        'telefono' => '7861234567',
        'direccion' => 'Direccion actualizada',
    ];

    $response = $this->putJson("/api/proovedores/{$proovedor->id_proovedor}", $data);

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
                'compras',
            ]
        ]);

    $this->assertDatabaseHas('proovedors', [
        'id_proovedor' => $proovedor->id_proovedor,
        'nombre' => $data['nombre'],
        'telefono' => $data['telefono'],
        'direccion' => $data['direccion'],
    ]);
});


// Prueba para eliminar un proveedor y comprobar que ya no existe en la base de datos
test('destroy', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Administrador'));

    $proovedor = Proovedor::factory()->create();

    $response = $this->deleteJson("/api/proovedores/{$proovedor->id_proovedor}");

    $response->assertStatus(Response::HTTP_NO_CONTENT);

    $this->assertDatabaseMissing('proovedors', [
        'id_proovedor' => $proovedor->id_proovedor,
    ]);
});


// Prueba para comprobar que un trabajador no pueda eliminar proveedores
test('destroy_trabajador', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Trabajador'));

    $proovedor = Proovedor::factory()->create();

    $response = $this->deleteJson("/api/proovedores/{$proovedor->id_proovedor}");

    $response->assertStatus(Response::HTTP_FORBIDDEN);

    $this->assertDatabaseHas('proovedors', [
        'id_proovedor' => $proovedor->id_proovedor,
    ]);
});


// Prueba para comprobar que un cliente no pueda consultar los proveedores
test('index_cliente', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Cliente'));

    Proovedor::factory(3)->create();

    $response = $this->getJson('/api/proovedores');

    $response->assertStatus(Response::HTTP_FORBIDDEN);
});