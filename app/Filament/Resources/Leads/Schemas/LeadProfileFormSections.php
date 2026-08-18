<?php

namespace App\Filament\Resources\Leads\Schemas;

use App\Services\WilayahService;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;

class LeadProfileFormSections
{
    public static function make(): array
    {
        return [
            Section::make('Informasi Perusahaan')->schema([
                Placeholder::make('jenis_pengajuan')->label('Jenis Pengajuan dari Formulir Pendaftaran')
                    ->content(fn ($record) => ($record === null || $record->form_status !== 'SUBMITTED') ? 'Belum Diisi Klien' : ($record->foundation_name ? 'SPPG/Dapur MBG' : 'Reguler')),
                TextInput::make('company_name')->label('Nama Perusahaan / Usaha')->placeholder('Contoh: PT Prima Halal Cendekia')->required(),
                TextInput::make('company_type')->label('Tipe Perusahaan')->placeholder('Contoh: PT, CV, UD, Perorangan'),
                TextInput::make('business_sector')->label('Bidang Usaha')->placeholder('Contoh: Makanan & Minuman'),
                TextInput::make('owner_name')->label('Nama Pelaku Usaha')->placeholder('Nama Pemilik/Pelaku Usaha')
                    ->visible(fn ($record) => $record !== null && $record->form_status === 'SUBMITTED' && ! $record->foundation_name),
                TextInput::make('owner_phone')->label('No HP Pelaku Usaha')->tel()
                    ->visible(fn ($record) => $record !== null && $record->form_status === 'SUBMITTED' && ! $record->foundation_name),
                TextInput::make('foundation_name')->label('Nama Yayasan (Dapur MBG)')
                    ->visible(fn ($record) => $record !== null && $record->form_status === 'SUBMITTED' && (bool) $record->foundation_name),
                Select::make('slhs_status')->label('Sertifikat Laik Higienis Sanitasi')
                    ->options(['SUDAH_ADA' => 'Sudah Ada', 'BELUM_ADA' => 'Belum Ada'])
                    ->visible(fn ($record) => $record !== null && $record->form_status === 'SUBMITTED' && (bool) $record->foundation_name),
            ])->columns(1),
            Section::make('Alamat')->schema([
                TextInput::make('province')->label('Provinsi')->placeholder('Contoh: Jawa Timur')
                    ->datalist(WilayahService::getProvinces())->live(onBlur: true),
                TextInput::make('city')->label('Kota / Kabupaten')->placeholder('Contoh: Surabaya')
                    ->datalist(fn ($get) => WilayahService::getCities($get('province'))),
                TextInput::make('address')->label('Alamat Lengkap')->placeholder('Jl. Contoh No. 1'),
                TextInput::make('postal_code')->label('Kode Pos')->placeholder('Contoh: 60111'),
            ])->columns(2),
            Section::make('Kontak Penanggung Jawab')->schema([
                TextInput::make('pic_name')->label('Nama Penanggung Jawab')->placeholder('Contoh: Budi Santoso')->required(),
                TextInput::make('pic_phone')->label('Nomor HP Penanggung Jawab')->placeholder('Contoh: 081234567890')->tel(),
            ])->columns(1),
            Section::make('Informasi Penyelia Halal')->schema([
                TextInput::make('penyelia_name')->label('Nama Penyelia'),
                TextInput::make('penyelia_phone')->label('Nomor WhatsApp Penyelia')->tel(),
                TextInput::make('penyelia_email')->label('Email Penyelia')->email(),
                TextInput::make('penyelia_education')->label('Pendidikan Terakhir'),
            ])->columns(2)->hiddenOn('create')->visible(fn ($record) => $record !== null && $record->form_status === 'SUBMITTED'),
            Section::make('Dokumen Klien')->schema([
                self::upload('nib', 'NIB', ['application/pdf', 'image/*']),
                self::upload('owner_ktp', 'KTP Mitra / Pelaku Usaha', ['application/pdf', 'image/*']),
                self::upload('penyelia_ktp', 'Foto KTP Penyelia', ['application/pdf', 'image/*']),
                self::upload('slhs', 'SLHS', ['application/pdf', 'image/*']),
                self::upload('penyelia_photo', 'Pas Foto Penyelia', ['image/*'], false)->image(),
            ])->columns(1)->hiddenOn('create')->visible(fn ($record) => $record !== null && $record->form_status === 'SUBMITTED'),
        ];
    }

    private static function upload(string $name, string $label, array $acceptedTypes, bool $multiple = true): SpatieMediaLibraryFileUpload
    {
        $upload = SpatieMediaLibraryFileUpload::make($name)
            ->label($label)
            ->collection($name)
            ->acceptedFileTypes($acceptedTypes)
            ->maxSize(5120);

        return $multiple ? $upload->multiple() : $upload;
    }
}
