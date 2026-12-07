<?php

namespace Database\Seeders;

use App\Models\Cliente;
use App\Models\Proovedor;
use App\Models\Producto;
use App\Models\Material;
use App\Models\Pedido;
use App\Models\Compra;
use App\Models\DetallePedido;
use App\Models\DetalleCompra;
use App\Models\Pago;
use App\Models\MovimientoInventario;
use App\Models\User;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([RolSeeder::class]);

        User::factory()->create([
            'name' => 'Fernando Marin Perez',
            'email' => 'marf9406@gmail.com',
        ])->assignRole('Administrador');

        User::factory()->create([
            'name' => 'Hector Guijosa',
            'email' => 'h406@gmail.com',
        ])->assignRole('Trabajador');

        $usuariosCliente = User::factory(30)->create()->each(function ($user) {
            $user->assignRole('Cliente');
        });

        // Cada cliente queda ligado a un usuario con rol Cliente
        $clientes = Cliente::factory(10)->create()->each(function ($cliente, $i) use ($usuariosCliente) {
            $cliente->update([
                'user_id' => $usuariosCliente[$i]->id,
                'nombre' => $usuariosCliente[$i]->name,
                'correo' => $usuariosCliente[$i]->email,
            ]);
        });

        Proovedor::factory(10)->create();
        Producto::factory(10)->create();
        Material::factory(10)->create();

        // Los pedidos se reparten entre esos clientes (que sí tienen usuario)
        Pedido::factory(10)->state(fn () => [
            'id_cliente' => $clientes->random()->id_cliente,
        ])->create();

        Compra::factory(10)->create();
        DetallePedido::factory(20)->create();
        DetalleCompra::factory(20)->create();
        Pago::factory(15)->create();
        MovimientoInventario::factory(20)->create();
    }
}