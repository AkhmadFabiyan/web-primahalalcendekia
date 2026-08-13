<?php

namespace App\Enums;

enum LphInstitute: string
{
    case BRAWIJAYA = 'Brawijaya';
    case HIDAYATULLAH = 'Hidayatullah';
    case MUJAHIDIN = 'Mujahidin';
    case ESQ = 'ESQ';
    case BASLAN = 'Baslan';
    case WALISONGO = 'Walisongo';
    case JANEETA = 'Janeeta';
    case ALMAHYRA = 'Almahyra';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
