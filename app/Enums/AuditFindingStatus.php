<?php

namespace App\Enums;

use App\Support\StatusColor;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum AuditFindingStatus: string implements HasColor, HasLabel
{
    case OPEN = 'OPEN';
    case IN_PROGRESS = 'IN_PROGRESS';
    case RESOLVED = 'RESOLVED';
    case ACCEPTED = 'ACCEPTED';

    public function label(): string
    {
        return match ($this) {
            self::OPEN => 'Terbuka',
            self::IN_PROGRESS => 'Sedang Diperbaiki',
            self::RESOLVED => 'Selesai Diperbaiki',
            self::ACCEPTED => 'Diterima Auditor',
        };
    }

    public function getLabel(): string
    {
        return $this->label();
    }

    public function getColor(): string|array|null
    {
        return StatusColor::for($this);
    }
}
