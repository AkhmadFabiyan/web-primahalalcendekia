<?php

namespace App\Filament\Resources\Invoices\Schemas;

use App\Enums\InvoiceAudience;
use App\Enums\InvoiceStatus;
use App\Enums\InvoiceType;
use App\Filament\Forms\Components\RupiahInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class InvoiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('project_id')
                    ->relationship('project', 'id')
                    ->required(),
                TextInput::make('invoice_number')
                    ->required(),
                Select::make('invoice_type')
                    ->options(InvoiceType::class)
                    ->required(),
                TextInput::make('billing_group_id')
                    ->required(),
                Select::make('audience')
                    ->options(InvoiceAudience::class)
                    ->required(),
                Select::make('partner_id')
                    ->relationship('partner', 'name'),
                Textarea::make('billing_snapshot')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('sequence')
                    ->required()
                    ->numeric(),
                RupiahInput::make('subtotal')
                    ->required()
                    ->minValue(0),
                RupiahInput::make('discount_total')
                    ->required()
                    ->minValue(0),
                RupiahInput::make('total')
                    ->minValue(0)
                    ->default(null),
                Select::make('status')
                    ->options(InvoiceStatus::class)
                    ->required(),
                DateTimePicker::make('issued_at')
                    ->required(),
                DatePicker::make('due_date')
                    ->required(),
                Textarea::make('notes')
                    ->default(null)
                    ->columnSpanFull(),
                DateTimePicker::make('published_at'),
                DateTimePicker::make('cancelled_at'),
            ]);
    }
}
