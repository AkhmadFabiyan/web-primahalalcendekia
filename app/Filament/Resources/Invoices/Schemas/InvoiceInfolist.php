<?php

namespace App\Filament\Resources\Invoices\Schemas;

use App\Models\Invoice;
use App\Support\StatusColor;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class InvoiceInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('id')
                    ->label('ID'),
                TextEntry::make('project.id')
                    ->label('Project'),
                TextEntry::make('invoice_number'),
                TextEntry::make('invoice_type')
                    ->badge(),
                TextEntry::make('billing_group_id'),
                TextEntry::make('audience')
                    ->badge(),
                TextEntry::make('partner.name')
                    ->label('Partner')
                    ->placeholder('-'),
                TextEntry::make('billing_snapshot')
                    ->columnSpanFull(),
                TextEntry::make('sequence')
                    ->numeric(),
                TextEntry::make('subtotal')
                    ->numeric(),
                TextEntry::make('discount_total')
                    ->numeric(),
                TextEntry::make('total')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('status')
                    ->badge()
                    ->color(fn ($state): string => StatusColor::for($state)),
                TextEntry::make('issued_at')
                    ->dateTime(),
                TextEntry::make('due_date')
                    ->date(),
                TextEntry::make('notes')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('published_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('cancelled_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('paid_at')
                    ->label('Tanggal Terbayar')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('deleted_at')
                    ->dateTime()
                    ->visible(fn (Invoice $record): bool => $record->trashed()),
            ]);
    }
}
