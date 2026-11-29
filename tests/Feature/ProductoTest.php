<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

use App\Models\Producto;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);
uses(WithFaker::class);


// Prueba para consultar todos los productos y validar la estructura JSON
test('index', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Trabajador'));

    Producto::factory(3)->create();

    $response = $this->getJson('/api/productos');

    $response->assertStatus(Response::HTTP_OK)
        ->assertJsonCount(3, 'data')
        ->assertJsonStructure([
            'data' => [
                [
                    'id',
                    'tipo',
                    'atributos' => [
                        'nombre',
                        'modelo',
                        'medidas',
                        'descripcion',
                        'precio_venta',
                        'stock_actual',
                        'stock_minimo',
                    ]
                ]
            ]
        ]);
});


// Prueba para consultar un producto especifico y validar sus relaciones
test('show', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Trabajador'));

    $producto = Producto::factory()->create();

    $response = $this->getJson("/api/productos/{$producto->id_producto}");

    $response->assertStatus(Response::HTTP_OK)
        ->assertJsonStructure([
            'data' => [
                'id',
                'tipo',
                'atributos' => [
                    'nombre',
                    'modelo',
                    'medidas',
                    'descripcion',
                    'precio_venta',
                    'stock_actual',
                    'stock_minimo',
                ],
                'relaciones' => [
                    'detalles_pedido',
                    'movimientos',
                ]
            ]
        ]);
});


// Prueba para registrar un producto y comprobar que existe en la base de datos
test('store', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Administrador'));

    $data = [
        'nombre' => 'Balaustra de madera',
        'modelo' => 'Torneado',
        'medidas' => '90 x 5 cm',
        'descripcion' => 'Balaustra fabricada con madera de pino',
        'precio_venta' => 150,
        'stock_actual' => 100,
        'stock_minimo' => 20,
    ];

    $response = $this->postJson('/api/productos', $data);

    $response->assertStatus(Response::HTTP_CREATED)
        ->assertJsonStructure([
            'id',
            'tipo',
            'atributos' => [
                'nombre',
                'modelo',
                'medidas',
                'descripcion',
                'precio_venta',
                'stock_actual',
                'stock_minimo',
            ],
            'relaciones' => [
                'detalles_pedido',
                'movimientos',
            ]
        ]);

    $this->assertDatabaseHas('productos', [
        'nombre' => $data['nombre'],
        'modelo' => $data['modelo'],
        'medidas' => $data['medidas'],
        'descripcion' => $data['descripcion'],
        'precio_venta' => $data['precio_venta'],
        'stock_actual' => $data['stock_actual'],
        'stock_minimo' => $data['stock_minimo'],
    ]);
});


// Prueba para actualizar un producto y verificar los cambios en la base de datos
test('update', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Administrador'));

    $producto = Producto::factory()->create();

    $data = [
        'nombre' => 'Balaustra actualizada',
        'modelo' => 'Provenzal',
        'medidas' => '100 x 6 cm',
        'descripcion' => 'Descripcion actualizada del producto',
        'precio_venta' => 200,
        'stock_actual' => 150,
        'stock_minimo' => 30,
    ];

    $response = $this->putJson("/api/productos/{$producto->id_producto}", $data);

    $response->assertStatus(Response::HTTP_OK)
        ->assertJsonStructure([
            'id',
            'tipo',
            'atributos' => [
                'nombre',
                'modelo',
                'medidas',
                'descripcion',
                'precio_venta',
                'stock_actual',
                'stock_minimo',
            ],
            'relaciones' => [
                'detalles_pedido',
                'movimientos',
            ]
        ]);

    $this->assertDatabaseHas('productos', [
        'id_producto' => $producto->id_producto,
        'nombre' => $data['nombre'],
        'modelo' => $data['modelo'],
        'medidas' => $data['medidas'],
        'descripcion' => $data['descripcion'],
        'precio_venta' => $data['precio_venta'],
        'stock_actual' => $data['stock_actual'],
        'stock_minimo' => $data['stock_minimo'],
    ]);
});


// Prueba para eliminar un producto y comprobar que ya no existe en la base de datos
test('destroy', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Administrador'));

    $producto = Producto::factory()->create();

    $response = $this->deleteJson("/api/productos/{$producto->id_producto}");

    $response->assertStatus(Response::HTTP_NO_CONTENT);

    $this->assertDatabaseMissing('productos', [
        'id_producto' => $producto->id_producto,
    ]);
});


// Prueba para comprobar que un trabajador no pueda eliminar productos
test('destroy_trabajador', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Trabajador'));

    $producto = Producto::factory()->create();

    $response = $this->deleteJson("/api/productos/{$producto->id_producto}");

    $response->assertStatus(Response::HTTP_FORBIDDEN);

    $this->assertDatabaseHas('productos', [
        'id_producto' => $producto->id_producto,
    ]);
});


// Prueba para comprobar que un cliente pueda consultar los productos
test('index_cliente', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Cliente'));

    Producto::factory(3)->create();

    $response = $this->getJson('/api/productos');

    $response->assertStatus(Response::HTTP_OK)
        ->assertJsonCount(3, 'data');
});


// Prueba para comprobar que un cliente pueda consultar un producto especifico
test('show_cliente', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Cliente'));

    $producto = Producto::factory()->create();

    $response = $this->getJson("/api/productos/{$producto->id_producto}");

    $response->assertStatus(Response::HTTP_OK)
        ->assertJsonPath('data.id', $producto->id_producto);
});


// Prueba para comprobar que un cliente no pueda registrar productos
test('store_cliente', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Cliente'));

    $data = [
        'nombre' => 'Producto no autorizado',
        'modelo' => 'Torneado',
        'medidas' => '90 x 5 cm',
        'descripcion' => 'Producto de prueba',
        'precio_venta' => 150,
        'stock_actual' => 100,
        'stock_minimo' => 20,
    ];

    $response = $this->postJson('/api/productos', $data);

    $response->assertStatus(Response::HTTP_FORBIDDEN);

    $this->assertDatabaseMissing('productos', [
        'nombre' => $data['nombre'],
    ]);
});


// Prueba para comprobar que un cliente no pueda actualizar productos
test('update_cliente', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Cliente'));

    $producto = Producto::factory()->create();

    $data = [
        'nombre' => 'Producto modificado',
        'modelo' => 'Provenzal',
        'medidas' => '100 x 6 cm',
        'descripcion' => 'Descripcion modificada',
        'precio_venta' => 200,
        'stock_actual' => 150,
        'stock_minimo' => 30,
    ];

    $response = $this->putJson("/api/productos/{$producto->id_producto}", $data);

    $response->assertStatus(Response::HTTP_FORBIDDEN);

    $this->assertDatabaseHas('productos', [
        'id_producto' => $producto->id_producto,
        'nombre' => $producto->nombre,
    ]);
});


// Prueba para comprobar que un cliente no pueda eliminar productos
test('destroy_cliente', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Cliente'));

    $producto = Producto::factory()->create();

    $response = $this->deleteJson("/api/productos/{$producto->id_producto}");

    $response->assertStatus(Response::HTTP_FORBIDDEN);

    $this->assertDatabaseHas('productos', [
        'id_producto' => $producto->id_producto,
    ]);
});
