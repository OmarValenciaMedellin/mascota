<?php

namespace App\Policies;

use App\Models\User;
use App\Models\EntregaData;

class EntregaDataPolicy
{
    public function update(User $user, EntregaData $entrega): bool
    {
        return $user->is_admin || $user->id === $entrega->user_id;
    }

    public function delete(User $user, EntregaData $entrega): bool
    {
        return $user->is_admin || $user->id === $entrega->user_id;
    }
}
