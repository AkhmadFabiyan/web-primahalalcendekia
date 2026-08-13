<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum InvoiceAudience: string implements HasLabel
{
    case CLIENT = 'CLIENT';
    case PARTNER = 'PARTNER';
    case GOVERNMENT = 'GOVERNMENT';
    case LPH = 'LPH';

    public function getLabel(): string
    {
        return match ($this) {
            self::CLIENT => 'Klien',
            self::PARTNER => 'Mitra',
            self::GOVERNMENT => 'Pemerintah',
            self::LPH => 'LPH',
        };
    }
}
