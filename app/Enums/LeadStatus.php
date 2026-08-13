<?php

namespace App\Enums;

use App\Support\StatusColor;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum LeadStatus: string implements HasColor, HasLabel
{
    case DRAFT = 'DRAFT';
    case DEAL = 'DEAL';
    case CANCELLED = 'CANCELLED';

    public function getLabel(): string
    {
        return match ($this) {
            self::DRAFT => 'Draft',
            self::DEAL => 'Deal',
            self::CANCELLED => 'Batal',
        };
    }

    public function getColor(): string|array|null
    {
        return StatusColor::for($this);
    }
}
