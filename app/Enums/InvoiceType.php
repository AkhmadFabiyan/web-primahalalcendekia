<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum InvoiceType: string implements HasLabel
{
    case ACTIVATION = 'ACTIVATION';
    case INSTALLMENT = 'INSTALLMENT';
    case GOVERNMENT = 'GOVERNMENT';
    case SETTLEMENT = 'SETTLEMENT';
    case LPH = 'LPH';

    public function getLabel(): string
    {
        return match ($this) {
            self::ACTIVATION => 'Invoice Aktivasi',
            self::INSTALLMENT => 'Invoice Termin',
            self::GOVERNMENT => 'Invoice LPH / Negara',
            self::SETTLEMENT => 'Invoice Pelunasan',
            self::LPH => 'Invoice LPH',
        };
    }
}
