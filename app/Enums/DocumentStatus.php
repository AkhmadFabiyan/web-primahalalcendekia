<?php

namespace App\Enums;

use App\Support\StatusColor;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum DocumentStatus: string implements HasColor, HasLabel
{
    case UPLOADED = 'UPLOADED';
    case REPLACED = 'REPLACED';
    case ARCHIVED = 'ARCHIVED';

    public function getLabel(): string
    {
        return match ($this) {
            self::UPLOADED => 'Diunggah',
            self::REPLACED => 'Diganti',
            self::ARCHIVED => 'Diarsipkan',
        };
    }

    public function getColor(): string|array|null
    {
        return StatusColor::for($this);
    }
}
