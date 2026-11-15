<?php

namespace App\Policies;

use App\Models\Asset;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class AssetPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->role === \App\Enums\UserRole::Admin || $user->role === \App\Enums\UserRole::ItStaff;
    }

    public function view(User $user, Asset $asset): bool
    {
        return $user->role === \App\Enums\UserRole::Admin || $user->role === \App\Enums\UserRole::ItStaff;
    }

    public function create(User $user): bool
    {
        return $user->role === \App\Enums\UserRole::Admin || $user->role === \App\Enums\UserRole::ItStaff;
    }

    public function update(User $user, Asset $asset): bool
    {
        return $user->role === \App\Enums\UserRole::Admin || $user->role === \App\Enums\UserRole::ItStaff;
    }

    public function delete(User $user, Asset $asset): bool
    {
        return $user->role === \App\Enums\UserRole::Admin;
    }

    public function restore(User $user, Asset $asset): bool
    {
        return $user->role === \App\Enums\UserRole::Admin;
    }

    public function forceDelete(User $user, Asset $asset): bool
    {
        return $user->role === \App\Enums\UserRole::Admin;
    }
}
