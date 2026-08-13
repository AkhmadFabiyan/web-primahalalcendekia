<?php

namespace App\Filament\Resources\Invoices\Tables;

use Filament\Actions\ActionGroup;
use Filament\Tables\Enums\RecordActionsPosition;
use Filament\Tables\Table;

class InvoicesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns(InvoiceTableColumns::make())
            ->recordActions([
                ActionGroup::make(InvoiceTableActions::make())
                    ->tooltip('Aksi Penagihan'),
            ], RecordActionsPosition::AfterColumns)
            ->bulkActions([])
            ->striped();
    }
}
