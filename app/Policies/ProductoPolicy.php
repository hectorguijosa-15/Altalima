<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Producto;

class ProductoPolicy
{
    // Ver todos los productos
    public function viewAny(User $user): bool
    {
        return $user->can('Ver productos');
    }

    // Ver un producto
    public function view(User $user, Producto $producto): bool
    {
        return $user->can('Ver productos');
    }

    // Crear productos
    public function create(User $user): bool
    {
        return $user->can('Crear productos');
    }

    // Actualizar productos
    public function update(User $user, Producto $producto): bool
    {
        return $user->can('Actualizar productos');
    }

    // Eliminar productos
    public function delete(User $user, Producto $producto): bool
    {
        return $user->can('Eliminar productos');
    }
}
