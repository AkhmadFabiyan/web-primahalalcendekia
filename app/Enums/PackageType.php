<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum PackageType: string implements HasLabel
{
    case REGULAR = 'REGULAR';
    case EXPRESS = 'EXPRESS';

    public function getLabel(): string
    {
        return match ($this) {
            self::REGULAR => 'Reguler',
            self::EXPRESS => 'Kilat',
        };
    }
}
