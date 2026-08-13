<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum PaymentScheme: string implements HasLabel
{
    case SINGLE_PAYMENT = 'SINGLE_PAYMENT';
    case INSTALLMENT = 'INSTALLMENT';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::SINGLE_PAYMENT => 'Sekali Bayar',
            self::INSTALLMENT => 'Termin',
        };
    }
}
