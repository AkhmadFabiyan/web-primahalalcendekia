<?php

namespace App\Domain\Invoices\Services;

use App\Domain\Invoices\Support\FinanceAuthorization;
use App\Enums\InvoiceStatus;
use App\Models\Invoice;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class UpdateDraftBillingGroupService
{
    public function execute(Invoice $clientInvoice, User $actor, string $dueDate, ?string $notes = null): void
    {
        DB::transaction(function () use ($clientInvoice, $actor, $dueDate, $notes): void {
            $lockedInvoice = Invoice::query()->lockForUpdate()->findOrFail($clientInvoice->id);
            FinanceAuthorization::ensureProjectOwnership($lockedInvoice->project, $actor, 'Manage:Invoices');

            if ($lockedInvoice->status !== InvoiceStatus::DRAFT) {
                throw ValidationException::withMessages([
                    'invoice' => 'Hanya Invoice berstatus Draf yang dapat diubah.',
                ]);
            }

            Invoice::query()
                ->where('billing_group_id', $lockedInvoice->billing_group_id)
                ->where('sequence', $lockedInvoice->sequence)
                ->where('status', InvoiceStatus::DRAFT->value)
                ->lockForUpdate()
                ->update([
                    'due_date' => Carbon::parse($dueDate)->toDateString(),
                    'notes' => filled($notes) ? trim($notes) : null,
                ]);
        });
    }
}
