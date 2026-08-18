<?php

namespace App\Domain\Leads\Actions;

use App\Enums\InvoiceStatus;
use App\Enums\LeadStatus;
use App\Enums\PaymentStatus;
use App\Models\Invoice;
use App\Models\Lead;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class CancelLeadAction
{
    public function execute(Lead $lead, User $actor, string $reason): Lead
    {
        $reason = trim($reason);

        if ($reason === '') {
            throw ValidationException::withMessages([
                'reason' => 'Alasan pembatalan wajib diisi.',
            ]);
        }

        return DB::transaction(function () use ($lead, $actor, $reason): Lead {
            $lockedLead = Lead::query()->lockForUpdate()->findOrFail($lead->id);

            if (Gate::forUser($actor)->denies('update', $lockedLead)) {
                throw new AuthorizationException('Anda tidak memiliki akses untuk membatalkan calon klien ini.');
            }

            if ($lockedLead->status !== LeadStatus::DRAFT) {
                throw ValidationException::withMessages([
                    'status' => 'Hanya calon klien berstatus Draf yang dapat dibatalkan.',
                ]);
            }

            $invoices = Invoice::query()
                ->where('lead_id', $lockedLead->id)
                ->lockForUpdate()
                ->get();

            if ($invoices->contains(fn (Invoice $invoice): bool => filled($invoice->project_id))) {
                throw ValidationException::withMessages([
                    'status' => 'Calon klien ini sudah terhubung ke Project. Lanjutkan pembatalan melalui alur kerja Project.',
                ]);
            }

            if ($invoices->contains(fn (Invoice $invoice): bool => $invoice->status === InvoiceStatus::PAID)) {
                throw ValidationException::withMessages([
                    'status' => 'Lead tidak dapat dibatalkan karena terdapat invoice yang sudah lunas.',
                ]);
            }

            $invoiceIds = $invoices->pluck('id');
            $pendingPayments = Payment::query()
                ->whereIn('invoice_id', $invoiceIds)
                ->where('status', PaymentStatus::PENDING)
                ->lockForUpdate()
                ->get();

            foreach ($pendingPayments as $payment) {
                $payment->update([
                    'status' => PaymentStatus::REJECTED,
                    'verified_by' => $actor->id,
                    'verified_at' => now(),
                    'verification_notes' => "Lead dibatalkan: {$reason}",
                ]);
            }

            foreach ($invoices as $invoice) {
                if ($invoice->status !== InvoiceStatus::CANCELLED) {
                    $invoice->update([
                        'status' => InvoiceStatus::CANCELLED,
                        'cancelled_at' => now(),
                    ]);
                }
            }

            $lockedLead->update(['status' => LeadStatus::CANCELLED]);

            activity('lead')
                ->performedOn($lockedLead)
                ->causedBy($actor)
                ->event('cancelled')
                ->withProperties([
                    'reason' => $reason,
                    'cancelled_invoice_ids' => $invoiceIds->values()->all(),
                    'rejected_pending_payment_ids' => $pendingPayments->pluck('id')->values()->all(),
                ])
                ->log('Lead dan seluruh proses penagihan dibatalkan.');

            return $lockedLead->fresh();
        });
    }
}
