<?php

namespace App\Policies;

use App\Models\Invoice;
use App\Models\User;

class InvoicePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('Manage:Invoices')
            || $user->can('Verify:Payments')
            || $user->can('View:FinancialData');
    }

    public function view(User $user, Invoice $invoice): bool
    {
        if ($user->can('Manage:Invoices') || $user->can('Verify:Payments') || $user->can('View:FinancialData')) {
            return true;
        }

        if ($user->can('Manage:Leads') && $invoice->lead?->marketing_id === $user->id) {
            return true;
        }

        return $user->can('Access:ClientPortal') && $user->client_id && $invoice->project?->client_id === $user->client_id;
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, Invoice $invoice): bool
    {
        return $user->can('Manage:Invoices');
    }

    public function delete(User $user, Invoice $invoice): bool
    {
        return false;
    }

    public function deleteAny(User $user): bool
    {
        return false;
    }

    public function restore(User $user, Invoice $invoice): bool
    {
        return false;
    }

    public function forceDelete(User $user, Invoice $invoice): bool
    {
        return false;
    }
}
