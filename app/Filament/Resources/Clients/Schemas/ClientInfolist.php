<?php

namespace App\Filament\Resources\Clients\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ClientInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Klien')
                    ->description('Profil utama perusahaan. Seluruh pekerjaan operasional berada pada daftar Project di bawahnya.')
                    ->schema([
                        TextEntry::make('business_id')->label('ID Klien')->weight('bold'),
                        TextEntry::make('company_name')->label('Nama Perusahaan'),
                        TextEntry::make('client_type')->label('Tipe Klien')->badge(),
                        TextEntry::make('partner.name')->label('Mitra')->placeholder('Klien langsung'),
                        TextEntry::make('company_type')->label('Bentuk Usaha')->placeholder('—'),
                        TextEntry::make('business_sector')->label('Bidang Usaha')->placeholder('—'),
                        TextEntry::make('pic_name')->label('Penanggung Jawab'),
                        TextEntry::make('pic_phone')->label('Nomor HP Penanggung Jawab')->placeholder('—'),
                        TextEntry::make('pic_email')->label('Email Penanggung Jawab')->placeholder('—'),
                        TextEntry::make('address')->label('Alamat')->columnSpanFull()->placeholder('—'),
                        TextEntry::make('city')->label('Kota')->placeholder('—'),
                        TextEntry::make('province')->label('Provinsi')->placeholder('—'),
                        TextEntry::make('postal_code')->label('Kode Pos')->placeholder('—'),
                    ])
                    ->columns(3),
            ]);
    }
}
