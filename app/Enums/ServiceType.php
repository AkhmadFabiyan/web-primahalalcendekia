<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum ServiceType: string implements HasLabel
{
    case HALAL = 'HALAL';
    case HACCP = 'HACCP';
    case ISO_22000 = 'ISO_22000';
    case ISO_45001 = 'ISO_45001';

    public function getLabel(): string
    {
        return match ($this) {
            self::HALAL => 'Halal',
            self::HACCP => 'HACCP',
            self::ISO_22000 => 'ISO 22000',
            self::ISO_45001 => 'ISO 45001',
        };
    }
}
