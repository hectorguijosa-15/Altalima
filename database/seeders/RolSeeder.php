<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Spatie\Permission\Models\Role;
Use Spatie\Permission\Models\Permission;

class RolSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         
        // Crear roles
        $admin = Role::create(['name' => 'Administrador']);
        $trabajador = Role::create(['name' => 'Trabajador']);
        $cliente = Role::create(['name' => 'Cliente']);

        // Permisos de productos
        Permission::create(['name' => 'Crear productos'])->syncRoles([$admin]);
        Permission::create(['name' => 'Actualizar productos'])->syncRoles([$admin]);
        Permission::create(['name' => 'Eliminar productos'])->syncRoles([$admin]);
        Permission::create(['name' => 'Ver productos'])->syncRoles([$admin, $trabajador, $cliente]);

        // Permisos de pedidos
        Permission::create(['name' => 'Crear pedidos'])->syncRoles([$admin, $trabajador, $cliente]);
        Permission::create(['name' => 'Actualizar pedidos'])->syncRoles([$admin, $trabajador]);
        Permission::create(['name' => 'Eliminar pedidos'])->syncRoles([$admin]);
        Permission::create(['name' => 'Ver pedidos'])->syncRoles([$admin, $trabajador]);
        Permission::create(['name' => 'Ver mis pedidos'])->syncRoles([$cliente]);

        // Permisos de clientes
        Permission::create(['name' => 'Crear clientes'])->syncRoles([$admin, $trabajador]);
        Permission::create(['name' => 'Actualizar clientes'])->syncRoles([$admin, $trabajador]);
        Permission::create(['name' => 'Eliminar clientes'])->syncRoles([$admin]);
        Permission::create(['name' => 'Ver clientes'])->syncRoles([$admin, $trabajador]);

        // Permisos de materiales
        Permission::create(['name' => 'Crear materiales'])->syncRoles([$admin, $trabajador]);
        Permission::create(['name' => 'Actualizar materiales'])->syncRoles([$admin, $trabajador]);
        Permission::create(['name' => 'Eliminar materiales'])->syncRoles([$admin]);
        Permission::create(['name' => 'Ver materiales'])->syncRoles([$admin, $trabajador]);

        // Permisos de inventario
        Permission::create(['name' => 'Ver inventario'])->syncRoles([$admin, $trabajador]);
        Permission::create(['name' => 'Actualizar inventario'])->syncRoles([$admin, $trabajador]);

        // Permisos de compras
        Permission::create(['name' => 'Crear compras'])->syncRoles([$admin]);
        Permission::create(['name' => 'Actualizar compras'])->syncRoles([$admin]);
        Permission::create(['name' => 'Eliminar compras'])->syncRoles([$admin]);
        Permission::create(['name' => 'Ver compras'])->syncRoles([$admin]);

        // Permisos de pagos
        Permission::create(['name' => 'Crear pagos'])->syncRoles([$admin]);
        Permission::create(['name' => 'Actualizar pagos'])->syncRoles([$admin]);
        Permission::create(['name' => 'Eliminar pagos'])->syncRoles([$admin]);
        Permission::create(['name' => 'Ver pagos'])->syncRoles([$admin]);

        // Permisos de proveedores
        Permission::create(['name' => 'Crear proveedores'])->syncRoles([$admin]);
        Permission::create(['name' => 'Actualizar proveedores'])->syncRoles([$admin]);
        Permission::create(['name' => 'Eliminar proveedores'])->syncRoles([$admin]);
        Permission::create(['name' => 'Ver proveedores'])->syncRoles([$admin, $trabajador]);

        // Administración de usuarios
        Permission::create(['name' => 'Administrar usuarios'])->syncRoles([$admin]);
    }
}
