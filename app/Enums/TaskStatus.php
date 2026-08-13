<?php

namespace App\Enums;

use App\Support\StatusColor;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum TaskStatus: string implements HasColor, HasLabel
{
    case TODO = 'TODO';
    case IN_PROGRESS = 'IN_PROGRESS';
    case COMPLETED = 'COMPLETED';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::TODO => 'Belum',
            self::IN_PROGRESS => 'Proses',
            self::COMPLETED => 'Selesai',
        };
    }

    public function getColor(): string|array|null
    {
        return StatusColor::for($this);
    }
}
