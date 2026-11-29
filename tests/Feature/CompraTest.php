<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

use App\Models\Compra;
use App\Models\Proovedor;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);
uses(WithFaker::class);


// Prueba para consultar todas las compras y validar la estructura JSON
test('index', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Administrador'));

    Compra::factory(3)->create();

    $response = $this->getJson('/api/compras');

    $response->assertStatus(Response::HTTP_OK)
        ->assertJsonCount(3, 'data')
        ->assertJsonStructure([
            'data' => [
                [
                    'id',
                    'tipo',
                    'atributos' => [
                        'id_proovedor',
                        'fecha_compra',
                        'total_compra',
                        'estado_pago',
                    ]
                ]
            ]
        ]);
});


// Prueba para consultar una compra especifica y validar sus relaciones
test('show', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Administrador'));

    $compra = Compra::factory()->create();

    $response = $this->getJson("/api/compras/{$compra->id_compra}");

    $response->assertStatus(Response::HTTP_OK)
        ->assertJsonStructure([
            'data' => [
                'id',
                'tipo',
                'atributos' => [
                    'id_proovedor',
                    'fecha_compra',
                    'total_compra',
                    'estado_pago',
                ],
                'relaciones' => [
                    'proovedor',
                    'detalles',
                ]
            ]
        ]);
});


// Prueba para registrar una compra y comprobar que existe en la base de datos
test('store', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Administrador'));

    $proovedor = Proovedor::factory()->create();

    $data = [
        'id_proovedor' => $proovedor->id_proovedor,
        'fecha_compra' => $this->faker->date(),
        'total_compra' => 1500,
        'estado_pago' => 'pendiente',
    ];

    $response = $this->postJson('/api/compras', $data);

    $response->assertStatus(Response::HTTP_CREATED)
        ->assertJsonStructure([
            'id',
            'tipo',
            'atributos' => [
                'id_proovedor',
                'fecha_compra',
                'total_compra',
                'estado_pago',
            ],
            'relaciones' => [
                'proovedor',
                'detalles',
            ]
        ]);

    $this->assertDatabaseHas('compras', [
        'id_proovedor' => $data['id_proovedor'],
        'fecha_compra' => $data['fecha_compra'],
        'total_compra' => $data['total_compra'],
        'estado_pago' => $data['estado_pago'],
    ]);
});


// Prueba para actualizar una compra y verificar los cambios en la base de datos
test('update', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Administrador'));

    $compra = Compra::factory()->create();

    $data = [
        'id_proovedor' => $compra->id_proovedor,
        'fecha_compra' => $this->faker->date(),
        'total_compra' => 2500,
        'estado_pago' => 'pagado',
    ];

    $response = $this->putJson("/api/compras/{$compra->id_compra}", $data);

    $response->assertStatus(Response::HTTP_OK)
        ->assertJsonStructure([
            'id',
            'tipo',
            'atributos' => [
                'id_proovedor',
                'fecha_compra',
                'total_compra',
                'estado_pago',
            ],
            'relaciones' => [
                'proovedor',
                'detalles',
            ]
        ]);

    $this->assertDatabaseHas('compras', [
        'id_compra' => $compra->id_compra,
        'id_proovedor' => $data['id_proovedor'],
        'fecha_compra' => $data['fecha_compra'],
        'total_compra' => 2500,
        'estado_pago' => 'pagado',
    ]);
});


// Prueba para eliminar una compra y comprobar que ya no existe en la base de datos
test('destroy', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Administrador'));

    $compra = Compra::factory()->create();

    $response = $this->deleteJson("/api/compras/{$compra->id_compra}");

    $response->assertStatus(Response::HTTP_NO_CONTENT);

    $this->assertDatabaseMissing('compras', [
        'id_compra' => $compra->id_compra,
    ]);
});


// Prueba para comprobar que un trabajador no pueda eliminar compras
test('destroy_trabajador', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Trabajador'));

    $compra = Compra::factory()->create();

    $response = $this->deleteJson("/api/compras/{$compra->id_compra}");

    $response->assertStatus(Response::HTTP_FORBIDDEN);

    $this->assertDatabaseHas('compras', [
        'id_compra' => $compra->id_compra,
    ]);
});


// Prueba para comprobar que un cliente no pueda consultar las compras
test('index_cliente', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Cliente'));

    Compra::factory(3)->create();

    $response = $this->getJson('/api/compras');

    $response->assertStatus(Response::HTTP_FORBIDDEN);
});