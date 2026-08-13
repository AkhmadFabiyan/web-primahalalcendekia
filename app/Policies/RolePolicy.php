<?php

namespace App\Policies;

use App\Models\Role;
use App\Models\User;

class RolePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('Override:Workflow');
    }

    public function view(User $user, Role $role): bool
    {
        return $user->can('Override:Workflow');
    }

    public function create(User $user): bool
    {
        return $user->can('Override:Workflow');
    }

    public function update(User $user, Role $role): bool
    {
        return $user->can('Override:Workflow');
    }

    public function delete(User $user, Role $role): bool
    {
        return $user->can('Override:Workflow');
    }

    public function deleteAny(User $user): bool
    {
        return $user->can('Override:Workflow');
    }
}
