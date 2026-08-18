<?php

namespace App\Filament\Resources\Leads\Schemas;

use App\Enums\ClientType;
use App\Enums\PackageType;
use App\Enums\PaymentScheme;
use App\Enums\ServiceType;
use App\Filament\Forms\Components\RupiahInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;

class LeadCommercialFormSections
{
    public static function make(): array
    {
        return [self::partner(), self::marketing(), self::commercial()];
    }

    private static function partner(): Section
    {
        return Section::make('Informasi Mitra')->schema([
            Select::make('client_type')->label('Tipe Klien')->options(ClientType::class)->required()->live()
                ->helperText('Langsung: hanya Invoice Klien. Mitra: sistem menyiapkan Invoice Klien dan Invoice Mitra untuk klien yang sama.'),
        ]);
    }

    private static function marketing(): Section
    {
        return Section::make('Informasi Marketing')->schema([
            Select::make('marketing_id')->label('Marketing')
                ->relationship('marketing', 'name', fn ($query) => $query->whereHas('roles', fn ($roleQuery) => $roleQuery->where('name', 'Marketing')))
                ->default(fn () => auth()->user()?->can('Manage:Leads') ? auth()->id() : null)
                ->disabled(fn () => (auth()->user()?->can('Manage:Leads') ?? false)
                    && ! (auth()->user()?->can('Override:Workflow') ?? false))
                ->dehydrated()->required()->searchable()->preload(),
            Select::make('service_type')->label('Jenis Pengurusan')->options(ServiceType::class)->required(),
            Select::make('package_type')->label('Jenis Paket')->options(PackageType::class)->required(),
        ]);
    }

    private static function commercial(): Section
    {
        return Section::make('Komersial')->schema([
            RupiahInput::make('client_nominal')->label('Nominal Klien')->placeholder('Contoh: 15.000.000')
                ->required()->minValue(1),
            RupiahInput::make('partner_nominal')->label('Nominal Mitra')->placeholder('Contoh: 2.000.000')
                ->minValue(1)
                ->lte('client_nominal')
                ->validationMessages([
                    'lte' => 'Nominal Mitra tidak boleh melebihi Nominal Klien.',
                ])
                ->required(fn (Get $get): bool => self::isPartner($get('client_type')))
                ->visible(fn (Get $get): bool => self::isPartner($get('client_type'))),
            Select::make('payment_scheme')->label('Skema Pembayaran')->options(PaymentScheme::class)->required()->live(),
            TextInput::make('installment_count')->label('Jumlah Termin')->placeholder('Contoh: 2')
                ->required(fn (Get $get): bool => self::isInstallment($get('payment_scheme')))
                ->numeric()->default(2)->minValue(2)
                ->maxValue(3)
                ->visible(fn (Get $get): bool => self::isInstallment($get('payment_scheme'))),
        ]);
    }

    private static function isPartner(mixed $clientType): bool
    {
        return $clientType === ClientType::PARTNER
            || $clientType === ClientType::PARTNER->value;
    }

    private static function isInstallment(mixed $paymentScheme): bool
    {
        return $paymentScheme === PaymentScheme::INSTALLMENT
            || $paymentScheme === PaymentScheme::INSTALLMENT->value;
    }
}
