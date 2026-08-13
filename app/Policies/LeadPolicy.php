<?php

namespace App\Policies;

use App\Enums\LeadStatus;
use App\Models\Lead;
use App\Models\User;

class LeadPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('ViewAny:Lead') || $user->can('Manage:Leads') || $user->can('Monitor:Operations');
    }

    public function view(User $user, Lead $lead): bool
    {
        return $user->can('Monitor:Operations') || $user->can('Override:Workflow')
            || ($user->can('Manage:Leads') && $lead->marketing_id === $user->id);
    }

    public function create(User $user): bool
    {
        return $user->can('Create:Lead') || $user->can('Manage:Leads');
    }

    public function update(User $user, Lead $lead): bool
    {
        return $lead->status === LeadStatus::DRAFT
            && ($user->can('Override:Workflow') || ($user->can('Manage:Leads') && $lead->marketing_id === $user->id));
    }

    public function delete(User $user, Lead $lead): bool
    {
        return false;
    }

    public function deleteAny(User $user): bool
    {
        return false;
    }

    public function restore(User $user, Lead $lead): bool
    {
        return false;
    }

    public function forceDelete(User $user, Lead $lead): bool
    {
        return false;
    }
}
