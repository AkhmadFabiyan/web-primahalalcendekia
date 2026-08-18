<?php

namespace App\Enums;

enum AuditMethod: string
{
    case ONLINE = 'ONLINE';
    case OFFLINE = 'OFFLINE';

    public function label(): string
    {
        return match ($this) {
            self::ONLINE => 'Daring',
            self::OFFLINE => 'Tatap Muka',
        };
    }
}
