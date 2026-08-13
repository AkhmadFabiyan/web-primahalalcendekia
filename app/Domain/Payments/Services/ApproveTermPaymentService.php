<?php

namespace App\Domain\Payments\Services;

use App\Domain\Invoices\Services\CreateNextTermInvoiceService;
use App\Domain\Invoices\Support\FinanceAuthorization;
use App\Domain\Payments\Events\TermPaymentApproved;
use App\Domain\Projects\Actions\EvaluateProjectCompletionAction;
use App\Domain\Projects\Events\ProjectActivated;
use App\Enums\InvoiceAudience;
use App\Enums\InvoiceStatus;
use App\Enums\PaymentStatus;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ApproveTermPaymentService
{
    public function __construct(
        private readonly EvaluateProjectCompletionAction $evaluateProjectCompletion,
        private readonly ActivateLeadFromPaymentService $activateLeadFromPayment,
    ) {}

    public function execute(Payment $payment, User $actor, ?string $verificationNotes = null): Payment
    {
        FinanceAuthorization::ensureProjectOwnership($payment->invoice?->project, $actor, 'Verify:Payments');

        return DB::transaction(function () use ($payment, $actor, $verificationNotes) {
            $lockedPayment = Payment::query()->lockForUpdate()->findOrFail($payment->id);

            if ($lockedPayment->status !== PaymentStatus::PENDING) {
                throw ValidationException::withMessages([
                    'payment' => 'Hanya pembayaran dengan status PENDING yang dapat disetujui.',
                ]);
            }

            // Lock Invoice
            $invoice = Invoice::query()->lockForUpdate()->findOrFail($lockedPayment->invoice_id);
            $partnerInvoice = null;

            if ($invoice->audience === InvoiceAudience::CLIENT) {
                $partnerInvoice = Invoice::query()
                    ->where('billing_group_id', $invoice->billing_group_id)
                    ->where('sequence', $invoice->sequence)
                    ->where('audience', InvoiceAudience::PARTNER->value)
                    ->lockForUpdate()
                    ->first();

                if ($partnerInvoice?->status === InvoiceStatus::CANCELLED) {
                    throw ValidationException::withMessages([
                        'invoice' => 'Pasangan Invoice Cashback Mitra sudah dibatalkan.',
                    ]);
                }
            }

            FinanceAuthorization::ensureProjectOwnership($invoice->project, $actor, 'Verify:Payments');

            if (in_array($invoice->status, [InvoiceStatus::DRAFT, InvoiceStatus::CANCELLED], true)) {
                throw ValidationException::withMessages([
                    'invoice' => 'Invoice dalam status DRAFT atau CANCELLED tidak dapat menerima pembayaran.',
                ]);
            }

            if (! $lockedPayment->hasMedia('payment-proofs')) {
                throw ValidationException::withMessages([
                    'payment' => 'Bukti pembayaran wajib diunggah sebelum dapat disetujui.',
                ]);
            }

            // Mark as verified
            $lockedPayment->update([
                'status' => PaymentStatus::VERIFIED,
                'verified_by' => $actor->id,
                'verified_at' => now(),
                'verification_notes' => $verificationNotes,
            ]);

            // Recalculate invoice total
            $verifiedTotal = (float) $invoice->payments()->where('status', PaymentStatus::VERIFIED)->sum('amount');

            if (round($verifiedTotal, 2) > round((float) $invoice->total, 2)) {
                // If somehow this payment pushes it over the edge, we reject or just allow it?
                // Typically overpayment is handled via wallet or rejected, but here we just throw exception to prevent it
                throw ValidationException::withMessages([
                    'payment' => 'Nominal pembayaran melebihi sisa tagihan.',
                ]);
            }

            if (round($verifiedTotal, 2) >= round((float) $invoice->total, 2)) {
                $invoice->update([
                    'status' => InvoiceStatus::PAID,
                    'paid_at' => clone $lockedPayment->payment_date,
                ]);
            } else {
                $invoice->update(['status' => InvoiceStatus::PARTIAL]);
            }

            [$lead, $project] = $this->activateLeadFromPayment->execute($invoice, $partnerInvoice, $actor);

            if ($invoice->status === InvoiceStatus::PAID) {
                app(CreateNextTermInvoiceService::class)->execute($invoice->fresh());
                if ($project) {
                    $this->evaluateProjectCompletion->execute($project);
                }
            }

            DB::afterCommit(function () use ($lockedPayment, $invoice, $lead, $project) {
                if ($lead && $project) {
                    event(new ProjectActivated($project));
                }
                event(new TermPaymentApproved($lockedPayment, $invoice, $lead, $project));
            });

            return $lockedPayment;
        });
    }
}
