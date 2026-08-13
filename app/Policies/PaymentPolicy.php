<?php

namespace App\Policies;

use App\Models\Payment;
use App\Models\User;

class PaymentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('ViewAny:Payment')
            || $user->can('Verify:Payments')
            || $user->can('View:FinancialData');
    }

    public function view(User $user, Payment $payment): bool
    {
        return $user->can('View:Payment')
            || $user->can('Verify:Payments')
            || $user->can('View:FinancialData');
    }

    public function create(User $user): bool
    {
        return $user->can('Manage:Invoices');
    }

    public function update(User $user, Payment $payment): bool
    {
        return $user->can('Update:Payment') || $user->can('Verify:Payments');
    }

    public function delete(User $user, Payment $payment): bool
    {
        return false;
    }

    public function restore(User $user, Payment $payment): bool
    {
        return false;
    }

    public function forceDelete(User $user, Payment $payment): bool
    {
        return false;
    }
}
