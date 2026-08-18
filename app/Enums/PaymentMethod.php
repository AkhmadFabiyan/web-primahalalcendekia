<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum PaymentMethod: string implements HasLabel
{
    case BANK_TRANSFER = 'BANK_TRANSFER';
    case VIRTUAL_ACCOUNT = 'VIRTUAL_ACCOUNT';
    case QRIS = 'QRIS';
    case CASH = 'CASH';
    case PAYMENT_GATEWAY = 'PAYMENT_GATEWAY';

    public function getLabel(): string
    {
        return match ($this) {
            self::BANK_TRANSFER => 'Transfer Bank',
            self::VIRTUAL_ACCOUNT => 'Rekening Virtual',
            self::QRIS => 'QRIS',
            self::CASH => 'Tunai',
            self::PAYMENT_GATEWAY => 'Gerbang Pembayaran',
        };
    }
}
