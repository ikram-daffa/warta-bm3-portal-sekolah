<?php

namespace App\Policies;

use App\Models\Agenda;
use App\Models\User;

class AgendaPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->canAccessEditorialDesk();
    }

    public function create(User $user): bool
    {
        return $user->canAccessEditorialDesk();
    }

    public function update(User $user, Agenda $agenda): bool
    {
        return $user->isAdmin() || ($user->canAccessEditorialDesk() && $agenda->creator_id === $user->id);
    }

    public function approve(User $user, Agenda $agenda): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Agenda $agenda): bool
    {
        return $user->isAdmin() || ($user->canAccessEditorialDesk() && $agenda->creator_id === $user->id);
    }
}
