<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Sugerencia;

class SugerenciaPolicy
{
    public function update(User $user, Sugerencia $sugerencia): bool
    {
        return $user->is_admin || $user->id === $sugerencia->user_id;
    }

    public function delete(User $user, Sugerencia $sugerencia): bool
    {
        return $user->is_admin || $user->id === $sugerencia->user_id;
    }
}
