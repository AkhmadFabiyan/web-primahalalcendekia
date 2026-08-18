<?php

namespace App\Filament\Resources\Clients\Schemas;

use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Get;
use Filament\Schemas\Schema;

class ClientForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Perusahaan')
                    ->schema([
                        TextInput::make('business_id')
                            ->label('ID Klien')
                            ->disabled()
                            ->dehydrated(false)
                            ->maxLength(255),
                        TextInput::make('company_name')
                            ->label('Nama Perusahaan')
                            ->required()
                            ->maxLength(255),
                        Select::make('client_type')
                            ->label('Tipe Klien')
                            ->options([
                                'DIRECT' => 'Langsung',
                                'PARTNER' => 'Mitra',
                            ])
                            ->required(),
                        Select::make('partner_id')
                            ->label('Mitra')
                            ->relationship('partner', 'name')
                            ->visible(fn (Get $get) => $get('client_type') === 'PARTNER'),
                        TextInput::make('company_type')
                            ->label('Bentuk Usaha')
                            ->maxLength(255),
                        TextInput::make('business_sector')
                            ->label('Bidang Usaha')
                            ->maxLength(255),
                        Textarea::make('address')
                            ->label('Alamat')
                            ->columnSpanFull(),
                        TextInput::make('city')
                            ->label('Kota')
                            ->maxLength(255),
                        TextInput::make('province')
                            ->label('Provinsi')
                            ->maxLength(255),
                        TextInput::make('postal_code')
                            ->label('Kode Pos')
                            ->maxLength(255),
                    ])
                    ->columns(2),

                Section::make('Informasi Penanggung Jawab & Penyelia')
                    ->schema([
                        TextInput::make('pic_name')
                            ->label('Nama Penanggung Jawab')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('pic_phone')
                            ->label('Nomor HP Penanggung Jawab')
                            ->tel()
                            ->maxLength(255),
                        TextInput::make('pic_email')
                            ->label('Email Penanggung Jawab')
                            ->email()
                            ->maxLength(255),
                        TextInput::make('penyelia_name')
                            ->label('Nama Penyelia')
                            ->maxLength(255),
                        TextInput::make('penyelia_phone')
                            ->label('Nomor HP Penyelia')
                            ->tel()
                            ->maxLength(255),
                        TextInput::make('penyelia_email')
                            ->label('Email Penyelia')
                            ->email()
                            ->maxLength(255),
                    ])
                    ->columns(2),
            ]);
    }
}
