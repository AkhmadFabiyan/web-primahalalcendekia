<?php

namespace App\Domain\Payments\Services;

use App\Domain\Invoices\Support\FinanceAuthorization;
use App\Enums\PaymentStatus;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RejectPaymentService
{
    public function execute(Payment $payment, string $userId, ?string $notes = null): void
    {
        $actor = User::findOrFail($userId);
        $projectId = $payment->invoice?->project_id;
        FinanceAuthorization::ensureProjectOwnership($payment->invoice?->project, $actor, 'Verify:Payments');

        if (blank($notes)) {
            throw ValidationException::withMessages([
                'verification_notes' => 'Alasan penolakan wajib diisi.',
            ]);
        }

        DB::transaction(function () use ($payment, $userId, $notes) {
            $lockedPayment = Payment::query()->lockForUpdate()->findOrFail($payment->id);

            if ($lockedPayment->status !== PaymentStatus::PENDING) {
                throw new \Exception('Payment is already '.$lockedPayment->status->value.' and cannot be rejected.');
            }

            $lockedPayment->update([
                'status' => PaymentStatus::REJECTED,
                'verified_by' => $userId,
                'verified_at' => now(),
                'verification_notes' => trim($notes),
            ]);
        });
    }
}
