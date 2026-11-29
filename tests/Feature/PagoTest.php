<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

use App\Models\Pago;
use App\Models\Pedido;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);
uses(WithFaker::class);


// Prueba para consultar todos los pagos y validar la estructura JSON
test('index', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Administrador'));

    Pago::factory(3)->create();

    $response = $this->getJson('/api/pagos');

    $response->assertStatus(Response::HTTP_OK)
        ->assertJsonCount(3, 'data')
        ->assertJsonStructure([
            'data' => [
                [
                    'id',
                    'tipo',
                    'atributos' => [
                        'id_pedido',
                        'fecha_pago',
                        'monto',
                        'metodo_pago',
                        'estado',
                    ]
                ]
            ]
        ]);
});


// Prueba para consultar un pago especifico y validar sus datos y relaciones
test('show', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Administrador'));

    $pago = Pago::factory()->create();

    $response = $this->getJson("/api/pagos/{$pago->id_pago}");

    $response->assertStatus(Response::HTTP_OK)
        ->assertJsonStructure([
            'data' => [
                'id',
                'tipo',
                'atributos' => [
                    'id_pedido',
                    'fecha_pago',
                    'monto',
                    'metodo_pago',
                    'estado',
                ],
                'relaciones' => [
                    'pedido',
                ]
            ]
        ]);
});


// Prueba para registrar un pago y comprobar que existe en la base de datos
test('store', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Administrador'));

    $pedido = Pedido::factory()->create();

    $data = [
        'id_pedido' => $pedido->id_pedido,
        'fecha_pago' => $this->faker->date(),
        'monto' => 1500,
        'metodo_pago' => 'efectivo',
        'estado' => 'pagado',
    ];

    $response = $this->postJson('/api/pagos', $data);

    $response->assertStatus(Response::HTTP_CREATED)
        ->assertJsonStructure([
            'id',
            'tipo',
            'atributos' => [
                'id_pedido',
                'fecha_pago',
                'monto',
                'metodo_pago',
                'estado',
            ],
            'relaciones' => [
                'pedido',
            ]
        ]);

    $this->assertDatabaseHas('pagos', [
        'id_pedido' => $data['id_pedido'],
        'fecha_pago' => $data['fecha_pago'],
        'monto' => $data['monto'],
        'metodo_pago' => $data['metodo_pago'],
        'estado' => $data['estado'],
    ]);
});


// Prueba para actualizar un pago y verificar los cambios en la base de datos
test('update', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Administrador'));

    $pago = Pago::factory()->create();

    $data = [
        'id_pedido' => $pago->id_pedido,
        'fecha_pago' => $this->faker->date(),
        'monto' => 2500,
        'metodo_pago' => 'transferencia',
        'estado' => 'pagado',
    ];

    $response = $this->putJson("/api/pagos/{$pago->id_pago}", $data);

    $response->assertStatus(Response::HTTP_OK)
        ->assertJsonStructure([
            'id',
            'tipo',
            'atributos' => [
                'id_pedido',
                'fecha_pago',
                'monto',
                'metodo_pago',
                'estado',
            ],
            'relaciones' => [
                'pedido',
            ]
        ]);

    $this->assertDatabaseHas('pagos', [
        'id_pago' => $pago->id_pago,
        'id_pedido' => $data['id_pedido'],
        'fecha_pago' => $data['fecha_pago'],
        'monto' => $data['monto'],
        'metodo_pago' => $data['metodo_pago'],
        'estado' => $data['estado'],
    ]);
});


// Prueba para eliminar un pago y comprobar que ya no existe en la base de datos
test('destroy', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Administrador'));

    $pago = Pago::factory()->create();

    $response = $this->deleteJson("/api/pagos/{$pago->id_pago}");

    $response->assertStatus(Response::HTTP_NO_CONTENT);

    $this->assertDatabaseMissing('pagos', [
        'id_pago' => $pago->id_pago,
    ]);
});


// Prueba para comprobar que un trabajador no pueda eliminar pagos
test('destroy_trabajador', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Trabajador'));

    $pago = Pago::factory()->create();

    $response = $this->deleteJson("/api/pagos/{$pago->id_pago}");

    $response->assertStatus(Response::HTTP_FORBIDDEN);

    $this->assertDatabaseHas('pagos', [
        'id_pago' => $pago->id_pago,
    ]);
});


// Prueba para comprobar que un cliente no pueda consultar los pagos
test('index_cliente', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Cliente'));

    Pago::factory(3)->create();

    $response = $this->getJson('/api/pagos');

    $response->assertStatus(Response::HTTP_FORBIDDEN);
});