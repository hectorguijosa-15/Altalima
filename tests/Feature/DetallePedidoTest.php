<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

use App\Models\DetallePedido;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);
uses(WithFaker::class);


// Prueba para consultar todos los detalles de pedidos y validar la estructura JSON
test('index', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Trabajador'));

    DetallePedido::factory(3)->create();

    $response = $this->getJson('/api/detalle-pedidos');

    $response->assertStatus(Response::HTTP_OK)
        ->assertJsonCount(3, 'data')
        ->assertJsonStructure([
            'data' => [
                [
                    'id',
                    'tipo',
                    'atributos' => [
                        'id_pedido',
                        'id_producto',
                        'cantidad',
                        'precio_unitario',
                        'especificaciones',
                    ]
                ]
            ]
        ]);
});


// Prueba para consultar un detalle de pedido especifico y validar sus relaciones
test('show', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Trabajador'));

    $detallePedido = DetallePedido::factory()->create();

    $response = $this->getJson("/api/detalle-pedidos/{$detallePedido->id_detalle_pedido}");

    $response->assertStatus(Response::HTTP_OK)
        ->assertJsonStructure([
            'data' => [
                'id',
                'tipo',
                'atributos' => [
                    'id_pedido',
                    'id_producto',
                    'cantidad',
                    'precio_unitario',
                    'especificaciones',
                ],
                'relaciones' => [
                    'pedido',
                    'producto',
                ]
            ]
        ]);
});


// Prueba para registrar un detalle de pedido y comprobar que existe en la base de datos
test('store', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Administrador'));

    $pedido = Pedido::factory()->create();
    $producto = Producto::factory()->create();

    $data = [
        'id_pedido' => $pedido->id_pedido,
        'id_producto' => $producto->id_producto,
        'cantidad' => 10,
        'precio_unitario' => 150,
        'especificaciones' => 'Producto de madera de pino',
    ];

    $response = $this->postJson('/api/detalle-pedidos', $data);

    $response->assertStatus(Response::HTTP_CREATED)
        ->assertJsonStructure([
            'id',
            'tipo',
            'atributos' => [
                'id_pedido',
                'id_producto',
                'cantidad',
                'precio_unitario',
                'especificaciones',
            ],
            'relaciones' => [
                'pedido',
                'producto',
            ]
        ]);

    $this->assertDatabaseHas('detalle_pedidos', [
        'id_pedido' => $data['id_pedido'],
        'id_producto' => $data['id_producto'],
        'cantidad' => $data['cantidad'],
        'precio_unitario' => $data['precio_unitario'],
        'especificaciones' => $data['especificaciones'],
    ]);
});


// Prueba para actualizar un detalle de pedido y verificar los cambios en la base de datos
test('update', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Trabajador'));

    $detallePedido = DetallePedido::factory()->create();

    $data = [
        'id_pedido' => $detallePedido->id_pedido,
        'id_producto' => $detallePedido->id_producto,
        'cantidad' => 20,
        'precio_unitario' => 200,
        'especificaciones' => 'Especificaciones actualizadas',
    ];

    $response = $this->putJson("/api/detalle-pedidos/{$detallePedido->id_detalle_pedido}", $data);

    $response->assertStatus(Response::HTTP_OK)
        ->assertJsonStructure([
            'id',
            'tipo',
            'atributos' => [
                'id_pedido',
                'id_producto',
                'cantidad',
                'precio_unitario',
                'especificaciones',
            ],
            'relaciones' => [
                'pedido',
                'producto',
            ]
        ]);

    $this->assertDatabaseHas('detalle_pedidos', [
        'id_detalle_pedido' => $detallePedido->id_detalle_pedido,
        'id_pedido' => $data['id_pedido'],
        'id_producto' => $data['id_producto'],
        'cantidad' => 20,
        'precio_unitario' => 200,
        'especificaciones' => 'Especificaciones actualizadas',
    ]);
});


// Prueba para eliminar un detalle de pedido y comprobar que ya no existe en la base de datos
test('destroy', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Administrador'));

    $detallePedido = DetallePedido::factory()->create();

    $response = $this->deleteJson("/api/detalle-pedidos/{$detallePedido->id_detalle_pedido}");

    $response->assertStatus(Response::HTTP_NO_CONTENT);

    $this->assertDatabaseMissing('detalle_pedidos', [
        'id_detalle_pedido' => $detallePedido->id_detalle_pedido,
    ]);
});


// Prueba para comprobar que un trabajador no pueda eliminar detalles de pedidos
test('destroy_trabajador', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Trabajador'));

    $detallePedido = DetallePedido::factory()->create();

    $response = $this->deleteJson("/api/detalle-pedidos/{$detallePedido->id_detalle_pedido}");

    $response->assertStatus(Response::HTTP_FORBIDDEN);

    $this->assertDatabaseHas('detalle_pedidos', [
        'id_detalle_pedido' => $detallePedido->id_detalle_pedido,
    ]);
});


// Prueba para comprobar que un cliente no pueda consultar el listado de detalles de pedidos
test('index_cliente', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Cliente'));

    DetallePedido::factory(3)->create();

    $response = $this->getJson('/api/detalle-pedidos');

    $response->assertStatus(Response::HTTP_FORBIDDEN);
});


// Prueba para comprobar que un cliente pueda registrar un detalle de pedido
test('store_cliente', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Cliente'));

    $pedido = Pedido::factory()->create();
    $producto = Producto::factory()->create();

    $data = [
        'id_pedido' => $pedido->id_pedido,
        'id_producto' => $producto->id_producto,
        'cantidad' => 5,
        'precio_unitario' => 100,
        'especificaciones' => 'Producto solicitado por el cliente',
    ];

    $response = $this->postJson('/api/detalle-pedidos', $data);

    $response->assertStatus(Response::HTTP_CREATED);

    $this->assertDatabaseHas('detalle_pedidos', [
        'id_pedido' => $data['id_pedido'],
        'id_producto' => $data['id_producto'],
        'cantidad' => $data['cantidad'],
        'precio_unitario' => $data['precio_unitario'],
        'especificaciones' => $data['especificaciones'],
    ]);
});