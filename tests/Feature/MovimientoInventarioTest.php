<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

use App\Models\MovimientoInventario;
use App\Models\Producto;
use App\Models\Material;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);
uses(WithFaker::class);


// Prueba para consultar todos los movimientos y validar la estructura JSON
test('index', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Trabajador'));

    MovimientoInventario::factory(3)->create();

    $response = $this->getJson('/api/movimientos');

    $response->assertStatus(Response::HTTP_OK)
        ->assertJsonCount(3, 'data')
        ->assertJsonStructure([
            'data' => [
                [
                    'id',
                    'tipo',
                    'atributos' => [
                        'id_producto',
                        'id_material',
                        'tipo_movimiento',
                        'cantidad',
                        'fecha_movimiento',
                        'motivo',
                    ]
                ]
            ]
        ]);
});


// Prueba para consultar un movimiento especifico y validar sus relaciones
test('show', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Trabajador'));

    $movimiento = MovimientoInventario::factory()->create();

    $response = $this->getJson("/api/movimientos/{$movimiento->id_movimiento}");

    $response->assertStatus(Response::HTTP_OK)
        ->assertJsonStructure([
            'data' => [
                'id',
                'tipo',
                'atributos' => [
                    'id_producto',
                    'id_material',
                    'tipo_movimiento',
                    'cantidad',
                    'fecha_movimiento',
                    'motivo',
                ],
                'relaciones' => [
                    'producto',
                    'material',
                ]
            ]
        ]);
});


// Prueba para registrar un movimiento de un producto y comprobar que existe en la base de datos
test('store', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Trabajador'));

    $producto = Producto::factory()->create();

    $data = [
        'id_producto' => $producto->id_producto,
        'id_material' => null,
        'tipo_movimiento' => 'entrada',
        'cantidad' => 20,
        'fecha_movimiento' => $this->faker->date(),
        'motivo' => 'Entrada de productos terminados',
    ];

    $response = $this->postJson('/api/movimientos', $data);

    $response->assertStatus(Response::HTTP_CREATED)
        ->assertJsonStructure([
            'id',
            'tipo',
            'atributos' => [
                'id_producto',
                'id_material',
                'tipo_movimiento',
                'cantidad',
                'fecha_movimiento',
                'motivo',
            ],
            'relaciones' => [
                'producto',
                'material',
            ]
        ]);

    $this->assertDatabaseHas('movimiento_inventarios', [
        'id_producto' => $data['id_producto'],
        'id_material' => $data['id_material'],
        'tipo_movimiento' => $data['tipo_movimiento'],
        'cantidad' => $data['cantidad'],
        'fecha_movimiento' => $data['fecha_movimiento'],
        'motivo' => $data['motivo'],
    ]);
});


// Prueba para registrar un movimiento de un material y comprobar que existe en la base de datos
test('store_material', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Trabajador'));

    $material = Material::factory()->create();

    $data = [
        'id_producto' => null,
        'id_material' => $material->id_material,
        'tipo_movimiento' => 'entrada',
        'cantidad' => 50,
        'fecha_movimiento' => $this->faker->date(),
        'motivo' => 'Entrada de materia prima',
    ];

    $response = $this->postJson('/api/movimientos', $data);

    $response->assertStatus(Response::HTTP_CREATED);

    $this->assertDatabaseHas('movimiento_inventarios', [
        'id_producto' => $data['id_producto'],
        'id_material' => $data['id_material'],
        'tipo_movimiento' => $data['tipo_movimiento'],
        'cantidad' => $data['cantidad'],
        'fecha_movimiento' => $data['fecha_movimiento'],
        'motivo' => $data['motivo'],
    ]);
});


// Prueba para actualizar un movimiento y verificar los cambios en la base de datos
test('update', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Trabajador'));

    $movimiento = MovimientoInventario::factory()->create();

    $data = [
        'id_producto' => $movimiento->id_producto,
        'id_material' => $movimiento->id_material,
        'tipo_movimiento' => 'salida',
        'cantidad' => 10,
        'fecha_movimiento' => $this->faker->date(),
        'motivo' => 'Movimiento actualizado',
    ];

    $response = $this->putJson("/api/movimientos/{$movimiento->id_movimiento}", $data);

    $response->assertStatus(Response::HTTP_OK)
        ->assertJsonStructure([
            'id',
            'tipo',
            'atributos' => [
                'id_producto',
                'id_material',
                'tipo_movimiento',
                'cantidad',
                'fecha_movimiento',
                'motivo',
            ],
            'relaciones' => [
                'producto',
                'material',
            ]
        ]);

    $this->assertDatabaseHas('movimiento_inventarios', [
        'id_movimiento' => $movimiento->id_movimiento,
        'id_producto' => $data['id_producto'],
        'id_material' => $data['id_material'],
        'tipo_movimiento' => $data['tipo_movimiento'],
        'cantidad' => $data['cantidad'],
        'fecha_movimiento' => $data['fecha_movimiento'],
        'motivo' => $data['motivo'],
    ]);
});


// Prueba para eliminar un movimiento y comprobar que ya no existe en la base de datos
test('destroy', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Trabajador'));

    $movimiento = MovimientoInventario::factory()->create();

    $response = $this->deleteJson("/api/movimientos/{$movimiento->id_movimiento}");

    $response->assertStatus(Response::HTTP_NO_CONTENT);

    $this->assertDatabaseMissing('movimiento_inventarios', [
        'id_movimiento' => $movimiento->id_movimiento,
    ]);
});


// Prueba para comprobar que un cliente no pueda eliminar movimientos
test('destroy_cliente', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Cliente'));

    $movimiento = MovimientoInventario::factory()->create();

    $response = $this->deleteJson("/api/movimientos/{$movimiento->id_movimiento}");

    $response->assertStatus(Response::HTTP_FORBIDDEN);

    $this->assertDatabaseHas('movimiento_inventarios', [
        'id_movimiento' => $movimiento->id_movimiento,
    ]);
});


// Prueba para comprobar que un cliente no pueda consultar los movimientos
test('index_cliente', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Cliente'));

    MovimientoInventario::factory(3)->create();

    $response = $this->getJson('/api/movimientos');

    $response->assertStatus(Response::HTTP_FORBIDDEN);
});