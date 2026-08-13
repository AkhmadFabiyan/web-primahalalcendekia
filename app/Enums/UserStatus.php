<?php

namespace App\Enums;

use App\Support\StatusColor;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum UserStatus: string implements HasColor, HasLabel
{
    case ACTIVE = 'ACTIVE';
    case INACTIVE = 'INACTIVE';

    public function getLabel(): string
    {
        return $this === self::ACTIVE ? 'Aktif' : 'Nonaktif';
    }

    public function getColor(): string|array|null
    {
        return StatusColor::for($this);
    }
}
