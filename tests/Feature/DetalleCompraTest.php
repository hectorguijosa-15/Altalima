<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

use App\Models\DetalleCompra;
use App\Models\Compra;
use App\Models\Material;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);
uses(WithFaker::class);


// Prueba para consultar todos los detalles de compras y validar la estructura JSON
test('index', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Administrador'));

    DetalleCompra::factory(3)->create();

    $response = $this->getJson('/api/detalle-compras');

    $response->assertStatus(Response::HTTP_OK)
        ->assertJsonCount(3, 'data')
        ->assertJsonStructure([
            'data' => [
                [
                    'id',
                    'tipo',
                    'atributos' => [
                        'id_compra',
                        'id_material',
                        'cantidad',
                        'costo_unitario',
                    ]
                ]
            ]
        ]);
});


// Prueba para consultar un detalle de compra especifico y validar sus relaciones
test('show', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Administrador'));

    $detalleCompra = DetalleCompra::factory()->create();

    $response = $this->getJson("/api/detalle-compras/{$detalleCompra->id_detalle_compra}");

    $response->assertStatus(Response::HTTP_OK)
        ->assertJsonStructure([
            'data' => [
                'id',
                'tipo',
                'atributos' => [
                    'id_compra',
                    'id_material',
                    'cantidad',
                    'costo_unitario',
                ],
                'relaciones' => [
                    'compra',
                    'material',
                ]
            ]
        ]);
});


// Prueba para registrar un detalle de compra y comprobar que existe en la base de datos
test('store', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Administrador'));

    $compra = Compra::factory()->create();
    $material = Material::factory()->create();

    $data = [
        'id_compra' => $compra->id_compra,
        'id_material' => $material->id_material,
        'cantidad' => 10,
        'costo_unitario' => 150,
    ];

    $response = $this->postJson('/api/detalle-compras', $data);

    $response->assertStatus(Response::HTTP_CREATED)
        ->assertJsonStructure([
            'id',
            'tipo',
            'atributos' => [
                'id_compra',
                'id_material',
                'cantidad',
                'costo_unitario',
            ],
            'relaciones' => [
                'compra',
                'material',
            ]
        ]);

    $this->assertDatabaseHas('detalle_compras', [
        'id_compra' => $data['id_compra'],
        'id_material' => $data['id_material'],
        'cantidad' => $data['cantidad'],
        'costo_unitario' => $data['costo_unitario'],
    ]);
});


// Prueba para actualizar un detalle de compra y verificar los cambios en la base de datos
test('update', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Administrador'));

    $detalleCompra = DetalleCompra::factory()->create();

    $data = [
        'id_compra' => $detalleCompra->id_compra,
        'id_material' => $detalleCompra->id_material,
        'cantidad' => 20,
        'costo_unitario' => 200,
    ];

    $response = $this->putJson("/api/detalle-compras/{$detalleCompra->id_detalle_compra}", $data);

    $response->assertStatus(Response::HTTP_OK)
        ->assertJsonStructure([
            'id',
            'tipo',
            'atributos' => [
                'id_compra',
                'id_material',
                'cantidad',
                'costo_unitario',
            ],
            'relaciones' => [
                'compra',
                'material',
            ]
        ]);

    $this->assertDatabaseHas('detalle_compras', [
        'id_detalle_compra' => $detalleCompra->id_detalle_compra,
        'id_compra' => $data['id_compra'],
        'id_material' => $data['id_material'],
        'cantidad' => 20,
        'costo_unitario' => 200,
    ]);
});


// Prueba para eliminar un detalle de compra y comprobar que ya no existe en la base de datos
test('destroy', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Administrador'));

    $detalleCompra = DetalleCompra::factory()->create();

    $response = $this->deleteJson("/api/detalle-compras/{$detalleCompra->id_detalle_compra}");

    $response->assertStatus(Response::HTTP_NO_CONTENT);

    $this->assertDatabaseMissing('detalle_compras', [
        'id_detalle_compra' => $detalleCompra->id_detalle_compra,
    ]);
});


// Prueba para comprobar que un trabajador no pueda eliminar detalles de compras
test('destroy_trabajador', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Trabajador'));

    $detalleCompra = DetalleCompra::factory()->create();

    $response = $this->deleteJson("/api/detalle-compras/{$detalleCompra->id_detalle_compra}");

    $response->assertStatus(Response::HTTP_FORBIDDEN);

    $this->assertDatabaseHas('detalle_compras', [
        'id_detalle_compra' => $detalleCompra->id_detalle_compra,
    ]);
});


// Prueba para comprobar que un cliente no pueda consultar los detalles de compras
test('index_cliente', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Cliente'));

    DetalleCompra::factory(3)->create();

    $response = $this->getJson('/api/detalle-compras');

    $response->assertStatus(Response::HTTP_FORBIDDEN);
});