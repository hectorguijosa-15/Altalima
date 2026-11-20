<?php

namespace App\Policies;

use App\Models\Pedido;
use App\Models\User;

class PedidoPolicy
{
    /**
     * Listar pedidos: solo quien tiene el permiso "Ver mis pedidos" (rol Cliente).
     * Admin y Trabajador pasan antes por el permiso "Ver pedidos".
     */
    public function viewAny(User $user): bool
    {
        return $user->can('Ver mis pedidos');
    }

    /**
     * Ver un pedido: el Cliente solo puede ver los que son suyos.
     */
    public function view(User $user, Pedido $pedido): bool
    {
        return $user->can('Ver mis pedidos')
            && $pedido->cliente !== null
            && (int) $pedido->cliente->user_id === (int) $user->id;
    }
}
