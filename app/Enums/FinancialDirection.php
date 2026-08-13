<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum FinancialDirection: string implements HasLabel
{
    case RECEIVABLE = 'RECEIVABLE';
    case PAYABLE = 'PAYABLE';

    public function getLabel(): string
    {
        return match ($this) {
            self::RECEIVABLE => 'Piutang',
            self::PAYABLE => 'Kewajiban',
        };
    }
}
