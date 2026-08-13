<?php

namespace App\Domain\Payments\Actions;

use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class GeneratePaymentNumberAction
{
    public function execute(): string
    {
        return DB::transaction(function () {
            $year = date('Y');
            $prefix = "PAY/{$year}/";

            $lastPayment = Payment::where('payment_number', 'like', "{$prefix}%")
                ->lockForUpdate()
                ->orderBy('payment_number', 'desc')
                ->first();

            $sequence = 1;
            if ($lastPayment && $lastPayment->payment_number) {
                $lastSequence = (int) substr($lastPayment->payment_number, -6);
                $sequence = $lastSequence + 1;
            }

            return $prefix.str_pad((string) $sequence, 6, '0', STR_PAD_LEFT);
        });
    }
}
