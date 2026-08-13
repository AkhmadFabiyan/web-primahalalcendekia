<?php

namespace App\Policies;

use App\Models\Client;
use App\Models\User;

class ClientPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('ViewAny:Client');
    }

    public function view(User $user, Client $client): bool
    {
        return $user->can('View:Client');
    }

    public function create(User $user): bool
    {
        return $user->can('Create:Client');
    }

    public function update(User $user, Client $client): bool
    {
        return $user->can('Update:Client');
    }

    public function delete(User $user, Client $client): bool
    {
        return false;
    }

    public function deleteAny(User $user): bool
    {
        return false;
    }

    public function restore(User $user, Client $client): bool
    {
        return false;
    }

    public function forceDelete(User $user, Client $client): bool
    {
        return false;
    }
}
