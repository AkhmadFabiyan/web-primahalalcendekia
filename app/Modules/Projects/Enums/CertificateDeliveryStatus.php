<?php

namespace App\Modules\Projects\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum CertificateDeliveryStatus: string implements HasLabel, HasColor
{
    case NOT_PROCESSED = 'NOT_PROCESSED';
    case PRINTED = 'PRINTED';
    case FRAMED = 'FRAMED';
    case PACKED = 'PACKED';
    case SHIPPING = 'SHIPPING';
    case DELIVERED = 'DELIVERED';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::NOT_PROCESSED => 'Belum Diproses',
            self::PRINTED => 'Sudah Dicetak',
            self::FRAMED => 'Sudah Dipigura',
            self::PACKED => 'Sudah Dipacking',
            self::SHIPPING => 'Sedang Dikirim',
            self::DELIVERED => 'Diterima',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::NOT_PROCESSED => 'gray',
            self::PRINTED, self::FRAMED, self::PACKED => 'warning',
            self::SHIPPING => 'info',
            self::DELIVERED => 'success',
        };
    }

    /** Urutan tahap; status hanya boleh maju. */
    public function order(): int
    {
        return array_search($this, self::cases(), true);
    }
}
