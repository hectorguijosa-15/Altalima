<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

use App\Models\Material;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);
uses(WithFaker::class);


// Prueba para consultar todos los materiales y validar la estructura JSON
test('index', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Trabajador'));

    Material::factory(3)->create();

    $response = $this->getJson('/api/materiales');

    $response->assertStatus(Response::HTTP_OK)
        ->assertJsonCount(3, 'data')
        ->assertJsonStructure([
            'data' => [
                [
                    'id',
                    'tipo',
                    'atributos' => [
                        'nombre',
                        'unidad_medida',
                        'stock_actual',
                        'stock_minimo',
                        'costo_unitario',
                    ]
                ]
            ]
        ]);
});


// Prueba para consultar un material especifico y validar sus relaciones
test('show', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Trabajador'));

    $material = Material::factory()->create();

    $response = $this->getJson("/api/materiales/{$material->id_material}");

    $response->assertStatus(Response::HTTP_OK)
        ->assertJsonStructure([
            'data' => [
                'id',
                'tipo',
                'atributos' => [
                    'nombre',
                    'unidad_medida',
                    'stock_actual',
                    'stock_minimo',
                    'costo_unitario',
                ],
                'relaciones' => [
                    'detalles_compra',
                    'movimientos',
                ]
            ]
        ]);
});


// Prueba para registrar un material y comprobar que existe en la base de datos
test('store', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Trabajador'));

    $data = [
        'nombre' => 'Madera de pino',
        'unidad_medida' => 'Metros',
        'stock_actual' => 100,
        'stock_minimo' => 20,
        'costo_unitario' => 150,
    ];

    $response = $this->postJson('/api/materiales', $data);

    $response->assertStatus(Response::HTTP_CREATED)
        ->assertJsonStructure([
            'id',
            'tipo',
            'atributos' => [
                'nombre',
                'unidad_medida',
                'stock_actual',
                'stock_minimo',
                'costo_unitario',
            ],
            'relaciones' => [
                'detalles_compra',
                'movimientos',
            ]
        ]);

    $this->assertDatabaseHas('materials', [
        'nombre' => $data['nombre'],
        'unidad_medida' => $data['unidad_medida'],
        'stock_actual' => $data['stock_actual'],
        'stock_minimo' => $data['stock_minimo'],
        'costo_unitario' => $data['costo_unitario'],
    ]);
});


// Prueba para actualizar un material y verificar los cambios en la base de datos
test('update', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Trabajador'));

    $material = Material::factory()->create();

    $data = [
        'nombre' => 'Madera actualizada',
        'unidad_medida' => 'Metros',
        'stock_actual' => 200,
        'stock_minimo' => 30,
        'costo_unitario' => 180,
    ];

    $response = $this->putJson("/api/materiales/{$material->id_material}", $data);

    $response->assertStatus(Response::HTTP_OK)
        ->assertJsonStructure([
            'id',
            'tipo',
            'atributos' => [
                'nombre',
                'unidad_medida',
                'stock_actual',
                'stock_minimo',
                'costo_unitario',
            ],
            'relaciones' => [
                'detalles_compra',
                'movimientos',
            ]
        ]);

    $this->assertDatabaseHas('materials', [
        'id_material' => $material->id_material,
        'nombre' => $data['nombre'],
        'unidad_medida' => $data['unidad_medida'],
        'stock_actual' => $data['stock_actual'],
        'stock_minimo' => $data['stock_minimo'],
        'costo_unitario' => $data['costo_unitario'],
    ]);
});


// Prueba para eliminar un material y comprobar que ya no existe en la base de datos
test('destroy', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Administrador'));

    $material = Material::factory()->create();

    $response = $this->deleteJson("/api/materiales/{$material->id_material}");

    $response->assertStatus(Response::HTTP_NO_CONTENT);

    $this->assertDatabaseMissing('materials', [
        'id_material' => $material->id_material,
    ]);
});


// Prueba para comprobar que un trabajador no pueda eliminar materiales
test('destroy_trabajador', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Trabajador'));

    $material = Material::factory()->create();

    $response = $this->deleteJson("/api/materiales/{$material->id_material}");

    $response->assertStatus(Response::HTTP_FORBIDDEN);

    $this->assertDatabaseHas('materials', [
        'id_material' => $material->id_material,
    ]);
});


// Prueba para comprobar que un cliente no pueda consultar los materiales
test('index_cliente', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(User::factory()->create()->assignRole('Cliente'));

    Material::factory(3)->create();

    $response = $this->getJson('/api/materiales');

    $response->assertStatus(Response::HTTP_FORBIDDEN);
});