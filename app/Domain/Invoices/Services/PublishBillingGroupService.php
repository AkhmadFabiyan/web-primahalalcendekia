<?php

namespace App\Domain\Invoices\Services;

use App\Domain\Invoices\Support\FinanceAuthorization;
use App\Enums\InvoiceStatus;
use App\Models\Invoice;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class PublishBillingGroupService
{
    public function execute(
        Invoice $clientInvoice,
        User $actor,
        string|\DateTimeInterface|null $dueDate = null,
        ?string $notes = null,
    ): void {
        DB::transaction(function () use ($clientInvoice, $actor, $dueDate, $notes): void {
            $lockedInvoice = Invoice::query()->lockForUpdate()->findOrFail($clientInvoice->id);

            FinanceAuthorization::ensureProjectOwnership($lockedInvoice->project, $actor, 'Manage:Invoices');

            if ($lockedInvoice->status !== InvoiceStatus::DRAFT) {
                throw new InvalidArgumentException('Hanya kelompok Invoice berstatus Draf yang dapat diterbitkan.');
            }

            Invoice::query()
                ->where('billing_group_id', $lockedInvoice->billing_group_id)
                ->where('sequence', $lockedInvoice->sequence)
                ->where('status', InvoiceStatus::DRAFT->value)
                ->lockForUpdate()
                ->update([
                    'status' => InvoiceStatus::PUBLISHED->value,
                    'due_date' => $dueDate ? Carbon::parse($dueDate)->toDateString() : $lockedInvoice->due_date,
                    'notes' => $notes === null
                        ? $lockedInvoice->notes
                        : (filled($notes) ? trim($notes) : null),
                    'published_at' => now(),
                ]);
        });
    }
}
