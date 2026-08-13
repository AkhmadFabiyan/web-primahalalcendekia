<?php

namespace App\Enums;

use App\Support\StatusColor;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum EntryStatus: string implements HasColor, HasLabel
{
    case ENTRY_NOT_STARTED = 'ENTRY_NOT_STARTED';
    case WAITING_CLIENT_DOCUMENTS = 'WAITING_CLIENT_DOCUMENTS';
    case DOCUMENTS_INCOMPLETE = 'DOCUMENTS_INCOMPLETE';
    case CREATING_SIHALAL_ACCOUNT = 'CREATING_SIHALAL_ACCOUNT';
    case PREPARING_SJPH_MANUAL = 'PREPARING_SJPH_MANUAL';
    case INPUTTING_MATERIALS_PRODUCTS = 'INPUTTING_MATERIALS_PRODUCTS';
    case SUBMITTED_TO_LPH = 'SUBMITTED_TO_LPH';
    case DOCUMENT_REVISION = 'DOCUMENT_REVISION';
    case ENTRY_COMPLETED = 'ENTRY_COMPLETED';

    public function getLabel(): string
    {
        return match ($this) {
            self::ENTRY_NOT_STARTED => 'Belum Dikerjakan',
            self::WAITING_CLIENT_DOCUMENTS => 'Menunggu Dokumen Klien',
            self::DOCUMENTS_INCOMPLETE => 'Dokumen Belum Lengkap',
            self::CREATING_SIHALAL_ACCOUNT => 'Pembuatan Akun SiHalal',
            self::PREPARING_SJPH_MANUAL => 'Penyusunan Manual SJPH',
            self::INPUTTING_MATERIALS_PRODUCTS => 'Input Bahan dan Produk',
            self::SUBMITTED_TO_LPH => 'Pengajuan ke LPH',
            self::DOCUMENT_REVISION => 'Revisi Dokumen',
            self::ENTRY_COMPLETED => 'Entry Selesai',
        };
    }

    public function getProgress(): int
    {
        return match ($this) {
            self::ENTRY_NOT_STARTED => 0,
            self::WAITING_CLIENT_DOCUMENTS => 10,
            self::DOCUMENTS_INCOMPLETE => 20,
            self::CREATING_SIHALAL_ACCOUNT => 35,
            self::PREPARING_SJPH_MANUAL => 50,
            self::INPUTTING_MATERIALS_PRODUCTS => 65,
            self::SUBMITTED_TO_LPH => 80,
            self::DOCUMENT_REVISION => 90,
            self::ENTRY_COMPLETED => 100,
        };
    }

    public function getColor(): string|array|null
    {
        return StatusColor::for($this);
    }
}
