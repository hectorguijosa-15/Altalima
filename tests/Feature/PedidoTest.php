<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

use App\Models\Pedido;
use App\Models\Cliente;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);
uses(WithFaker::class);


// Prueba para consultar todos los pedidos y validar la estructura JSON
test('index', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Trabajador'));

    Pedido::factory(3)->create();

    $response = $this->getJson('/api/pedidos');

    $response->assertStatus(Response::HTTP_OK)
        ->assertJsonCount(3, 'data')
        ->assertJsonStructure([
            'data' => [
                [
                    'id',
                    'tipo',
                    'atributos' => [
                        'id_cliente',
                        'fecha_pedido',
                        'fecha_entrega',
                        'estado',
                        'total_pedido',
                    ]
                ]
            ]
        ]);
});


// Prueba para consultar un pedido especifico y validar sus relaciones
test('show', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Trabajador'));

    $pedido = Pedido::factory()->create();

    $response = $this->getJson("/api/pedidos/{$pedido->id_pedido}");

    $response->assertStatus(Response::HTTP_OK)
        ->assertJsonStructure([
            'data' => [
                'id',
                'tipo',
                'atributos' => [
                    'id_cliente',
                    'fecha_pedido',
                    'fecha_entrega',
                    'estado',
                    'total_pedido',
                ],
                'relaciones' => [
                    'cliente',
                    'detalles',
                    'pagos',
                ]
            ]
        ]);
});


// Prueba para registrar un pedido y comprobar que existe en la base de datos
test('store', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Trabajador'));

    $cliente = Cliente::factory()->create();

    $data = [
        'id_cliente' => $cliente->id_cliente,
        'fecha_pedido' => now()->toDateString(),
        'fecha_entrega' => now()->addDays(5)->toDateString(),
        'estado' => 'pendiente',
        'total_pedido' => 1500,
    ];

    $response = $this->postJson('/api/pedidos', $data);

    $response->assertStatus(Response::HTTP_CREATED)
        ->assertJsonStructure([
            'id',
            'tipo',
            'atributos' => [
                'id_cliente',
                'fecha_pedido',
                'fecha_entrega',
                'estado',
                'total_pedido',
            ],
            'relaciones' => [
                'cliente',
                'detalles',
                'pagos',
            ]
        ]);

    $this->assertDatabaseHas('pedidos', [
        'id_cliente' => $data['id_cliente'],
        'fecha_pedido' => $data['fecha_pedido'],
        'fecha_entrega' => $data['fecha_entrega'],
        'estado' => $data['estado'],
        'total_pedido' => $data['total_pedido'],
    ]);
});


// Prueba para actualizar un pedido y verificar los cambios en la base de datos
test('update', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Trabajador'));

    $pedido = Pedido::factory()->create();

    $data = [
        'id_cliente' => $pedido->id_cliente,
        'fecha_pedido' => now()->toDateString(),
        'fecha_entrega' => now()->addDays(10)->toDateString(),
        'estado' => 'en_proceso',
        'total_pedido' => 2500,
    ];

    $response = $this->putJson("/api/pedidos/{$pedido->id_pedido}", $data);

    $response->assertStatus(Response::HTTP_OK)
        ->assertJsonStructure([
            'id',
            'tipo',
            'atributos' => [
                'id_cliente',
                'fecha_pedido',
                'fecha_entrega',
                'estado',
                'total_pedido',
            ],
            'relaciones' => [
                'cliente',
                'detalles',
                'pagos',
            ]
        ]);

    $this->assertDatabaseHas('pedidos', [
        'id_pedido' => $pedido->id_pedido,
        'id_cliente' => $data['id_cliente'],
        'fecha_pedido' => $data['fecha_pedido'],
        'fecha_entrega' => $data['fecha_entrega'],
        'estado' => $data['estado'],
        'total_pedido' => $data['total_pedido'],
    ]);
});


// Prueba para eliminar un pedido y comprobar que ya no existe en la base de datos
test('destroy', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Administrador'));

    $pedido = Pedido::factory()->create();

    $response = $this->deleteJson("/api/pedidos/{$pedido->id_pedido}");

    $response->assertStatus(Response::HTTP_NO_CONTENT);

    $this->assertDatabaseMissing('pedidos', [
        'id_pedido' => $pedido->id_pedido,
    ]);
});


// Prueba para comprobar que un trabajador no pueda eliminar pedidos
test('destroy_trabajador', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Trabajador'));

    $pedido = Pedido::factory()->create();

    $response = $this->deleteJson("/api/pedidos/{$pedido->id_pedido}");

    $response->assertStatus(Response::HTTP_FORBIDDEN);

    $this->assertDatabaseHas('pedidos', [
        'id_pedido' => $pedido->id_pedido,
    ]);
});


// Prueba para comprobar que un cliente pueda consultar solamente sus pedidos
test('index_cliente', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    $user = User::factory()->create()->assignRole('Cliente');

    Sanctum::actingAs($user);

    $cliente = Cliente::factory()->create([
        'user_id' => $user->id,
    ]);

    Pedido::factory(2)->create([
        'id_cliente' => $cliente->id_cliente,
    ]);

    Pedido::factory(3)->create();

    $response = $this->getJson('/api/pedidos');

    $response->assertStatus(Response::HTTP_OK)
        ->assertJsonCount(2, 'data')
        ->assertJsonPath('data.0.atributos.id_cliente', $cliente->id_cliente)
        ->assertJsonPath('data.1.atributos.id_cliente', $cliente->id_cliente);
});


// Prueba para comprobar que un cliente pueda consultar un pedido propio
test('show_cliente', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    $user = User::factory()->create()->assignRole('Cliente');

    Sanctum::actingAs($user);

    $cliente = Cliente::factory()->create([
        'user_id' => $user->id,
    ]);

    $pedido = Pedido::factory()->create([
        'id_cliente' => $cliente->id_cliente,
    ]);

    $response = $this->getJson("/api/pedidos/{$pedido->id_pedido}");

    $response->assertStatus(Response::HTTP_OK)
        ->assertJsonPath('data.id', $pedido->id_pedido);
});


// Prueba para comprobar que un cliente no pueda consultar pedidos ajenos
test('show_otro_cliente', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    $user = User::factory()->create()->assignRole('Cliente');

    Sanctum::actingAs($user);

    $pedido = Pedido::factory()->create();

    $response = $this->getJson("/api/pedidos/{$pedido->id_pedido}");

    $response->assertStatus(Response::HTTP_FORBIDDEN);
});


// Prueba para comprobar que un cliente pueda registrar un pedido
test('store_cliente', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    $user = User::factory()->create()->assignRole('Cliente');

    Sanctum::actingAs($user);

    $cliente = Cliente::factory()->create([
        'user_id' => $user->id,
    ]);

    $data = [
        'id_cliente' => $cliente->id_cliente,
        'fecha_pedido' => now()->toDateString(),
        'fecha_entrega' => now()->addDays(5)->toDateString(),
        'estado' => 'pendiente',
        'total_pedido' => 1000,
    ];

    $response = $this->postJson('/api/pedidos', $data);

    $response->assertStatus(Response::HTTP_CREATED);

    $this->assertDatabaseHas('pedidos', [
        'id_cliente' => $data['id_cliente'],
        'fecha_pedido' => $data['fecha_pedido'],
        'fecha_entrega' => $data['fecha_entrega'],
        'estado' => $data['estado'],
        'total_pedido' => $data['total_pedido'],
    ]);
});


// Prueba para comprobar que un cliente no pueda actualizar sus pedidos
test('update_cliente', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    $user = User::factory()->create()->assignRole('Cliente');

    Sanctum::actingAs($user);

    $cliente = Cliente::factory()->create([
        'user_id' => $user->id,
    ]);

    $pedido = Pedido::factory()->create([
        'id_cliente' => $cliente->id_cliente,
    ]);

    $data = [
        'id_cliente' => $cliente->id_cliente,
        'fecha_pedido' => now()->toDateString(),
        'fecha_entrega' => now()->addDays(5)->toDateString(),
        'estado' => 'completado',
        'total_pedido' => 500,
    ];

    $response = $this->putJson("/api/pedidos/{$pedido->id_pedido}", $data);

    $response->assertStatus(Response::HTTP_FORBIDDEN);
});