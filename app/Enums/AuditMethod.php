<?php

namespace App\Enums;

enum AuditMethod: string
{
    case ONLINE = 'ONLINE';
    case OFFLINE = 'OFFLINE';

    public function label(): string
    {
        return match ($this) {
            self::ONLINE => 'Daring (Online)',
            self::OFFLINE => 'Tatap Muka (Offline)',
        };
    }
}
