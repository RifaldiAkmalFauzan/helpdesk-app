<?php

namespace App\Policies;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class TicketPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Ticket $ticket): bool
    {
        if ($user->role === \App\Enums\UserRole::Admin || $user->role === \App\Enums\UserRole::ItStaff || $user->role === \App\Enums\UserRole::GaStaff) {
            return true;
        }

        return $user->id === $ticket->user_id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Ticket $ticket): bool
    {
        if ($user->role === \App\Enums\UserRole::Admin || $user->role === \App\Enums\UserRole::ItStaff || $user->role === \App\Enums\UserRole::GaStaff) {
            return true;
        }

        return $user->id === $ticket->user_id && $ticket->status === 'Open';
    }

    public function delete(User $user, Ticket $ticket): bool
    {
        return $user->role === \App\Enums\UserRole::Admin;
    }

    public function restore(User $user, Ticket $ticket): bool
    {
        return $user->role === \App\Enums\UserRole::Admin;
    }

    public function forceDelete(User $user, Ticket $ticket): bool
    {
        return $user->role === \App\Enums\UserRole::Admin;
    }
}
