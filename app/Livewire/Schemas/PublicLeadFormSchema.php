<?php

namespace App\Livewire\Schemas;

use App\Services\WilayahService;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Wizard;
use Illuminate\Support\HtmlString;

class PublicLeadFormSchema
{
    public static function components(): array
    {
        return [
            Wizard::make([
                Wizard\Step::make('Jenis Pengajuan')->schema([
                    Radio::make('pengajuan')
                        ->label('Jenis Pengajuan')
                        ->options(['SPPG/Dapur MBG' => 'SPPG/Dapur MBG', 'Reguler' => 'Reguler'])
                        ->required()
                        ->reactive(),
                ]),
                Wizard\Step::make('Data Usaha')->schema(fn (callable $get): array => $get('pengajuan') === 'SPPG/Dapur MBG'
                    ? [self::sppgSection()]
                    : [self::regularSection()]),
                Wizard\Step::make('Data Penyelia Halal Internal')
                    ->description('Setiap dapur wajib memiliki minimal satu orang Penyelia Halal yang terlatih untuk menjamin konsistensi proses produksi halal setiap hari di lokasi dapur.')
                    ->schema(self::supervisorFields()),
            ])->submitAction(new HtmlString('<button type="submit" class="fi-btn fi-btn-size-md fi-btn-color-primary">Kirim Form</button>')),
        ];
    }

    private static function sppgSection(): Section
    {
        return Section::make('Pendaftaran Sertifikasi Halal SPPG/Dapur MBG')
            ->description('Deskripsi (opsional)')
            ->schema([
                TextInput::make('company_name')->label('Nama Dapur MBG/SPPG (Sesuai Nama yang terdata di Pusat BGN)')->required(),
                TextInput::make('foundation_name')->label('Nama Yayasan')->required(),
                ...self::locationFields('Alamat Dapur'),
                ...self::documentContactFields(),
                TextInput::make('owner_name')->label('Nama Mitra/PenanggungJawab Dapur')->required(),
                TextInput::make('owner_phone')->label('Nomor WA Mitra/PenanggungJawab Dapur')->required(),
                self::ownerKtpUpload(),
                Radio::make('slhs_status')
                    ->label('Sertifikat Laik Higienis Sanitasi')
                    ->options(['SUDAH_ADA' => 'Sudah Ada', 'BELUM_ADA' => 'Belum Ada'])
                    ->live()
                    ->required(),
                self::slhsUpload(),
                self::nibUpload(),
            ]);
    }

    private static function regularSection(): Section
    {
        return Section::make('Pendaftaran Sertifikasi Halal Reguler')
            ->description('Deskripsi (opsional)')
            ->schema([
                TextInput::make('company_name')->label('Nama Usaha')->required(),
                ...self::documentContactFields(),
                TextInput::make('owner_name')->label('Nama Pelaku Usaha')->required(),
                TextInput::make('owner_phone')->label('No HP Pelaku Usaha')->required(),
                self::ownerKtpUpload(),
                ...self::locationFields('Alamat Usaha'),
                self::nibUpload(),
            ]);
    }

    private static function locationFields(string $addressLabel): array
    {
        return [
            TextInput::make('province')
                ->label('Provinsi')
                ->datalist(WilayahService::getProvinces())
                ->live(onBlur: true)
                ->required(),
            TextInput::make('city')
                ->label('Kota / Kabupaten')
                ->datalist(fn ($get) => WilayahService::getCities($get('province')))
                ->required(),
            TextInput::make('address')->label($addressLabel)->required(),
            TextInput::make('postal_code')->label('Kode Pos')->required(),
        ];
    }

    private static function documentContactFields(): array
    {
        return [
            TextInput::make('pic_name')
                ->label('Narahubung untuk Kebutuhan Dokumen - Sertakan Nomor WA nya (Bisa Ahli Gizi/Akuntan/Admin)')
                ->required(),
            TextInput::make('pic_phone')
                ->label('Nomor HP PIC')
                ->placeholder('Contoh: 081234567890')
                ->tel()
                ->required(),
        ];
    }

    private static function nibUpload(): SpatieMediaLibraryFileUpload
    {
        return SpatieMediaLibraryFileUpload::make('nib')
            ->label('NIB')
            ->collection('nib')
            ->multiple()
            ->required()
            ->acceptedFileTypes(['application/pdf', 'image/*'])
            ->maxSize(5120);
    }

    private static function ownerKtpUpload(): SpatieMediaLibraryFileUpload
    {
        return SpatieMediaLibraryFileUpload::make('owner_ktp')
            ->label('KTP Mitra / Pelaku Usaha')
            ->collection('owner_ktp')
            ->multiple()
            ->required()
            ->acceptedFileTypes(['application/pdf', 'image/*'])
            ->maxSize(5120);
    }

    private static function slhsUpload(): SpatieMediaLibraryFileUpload
    {
        return SpatieMediaLibraryFileUpload::make('slhs')
            ->label('File SLHS')
            ->collection('slhs')
            ->multiple()
            ->visible(fn (callable $get): bool => $get('slhs_status') === 'SUDAH_ADA')
            ->required(fn (callable $get): bool => $get('slhs_status') === 'SUDAH_ADA')
            ->acceptedFileTypes(['application/pdf', 'image/*'])
            ->maxSize(5120);
    }

    private static function supervisorFields(): array
    {
        return [
            TextInput::make('penyelia_email')->label('Email Aktif')->email()->required(),
            TextInput::make('penyelia_name')->label('Nama Lengkap')->required(),
            TextInput::make('penyelia_phone')->label('Nomor WhatsApp')->required(),
            Select::make('penyelia_education')
                ->label('Pendidikan Terakhir')
                ->options(['SMA' => 'SMA', 'D3' => 'D3', 'D4' => 'D4', 'S1' => 'S1', 'S2' => 'S2'])
                ->required(),
            SpatieMediaLibraryFileUpload::make('penyelia_ktp')
                ->label('Foto KTP (lampirkan)')
                ->collection('penyelia_ktp')
                ->multiple()
                ->required()
                ->acceptedFileTypes(['image/*', 'application/pdf'])
                ->maxSize(5120),
            SpatieMediaLibraryFileUpload::make('penyelia_photo')
                ->label('Foto 3x4 Berlatar Merah (lampirkan)')
                ->collection('penyelia_photo')
                ->required()
                ->image()
                ->maxSize(5120),
        ];
    }
}
