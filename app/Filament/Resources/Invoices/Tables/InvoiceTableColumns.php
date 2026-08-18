<?php

namespace App\Filament\Resources\Invoices\Tables;

use App\Models\Lead;
use App\Support\StatusColor;
use Filament\Tables\Columns\TextColumn;

class InvoiceTableColumns
{
    public static function make(): array
    {
        return [
            TextColumn::make('row_number')->label('No')->rowIndex(),
            TextColumn::make('id_klien')->label('ID Klien')
                ->getStateUsing(fn (Lead $record): ?string => $record->display_client_id)
                ->placeholder('Belum menjadi Klien'),
            TextColumn::make('project_number')->label('Project')
                ->getStateUsing(fn (Lead $record) => $record->project?->project_number ?? 'Belum Terbentuk'),
            TextColumn::make('company_name')->label('Nama')->searchable(),
            TextColumn::make('client_type')->label('Jenis Klien')->badge(),
            TextColumn::make('finance_pic')->label('Penanggung Jawab Keuangan')
                ->getStateUsing(fn (Lead $record): string => InvoiceTableState::financePicName($record) ?? 'Belum ditetapkan')
                ->placeholder('Belum ditetapkan'),
            TextColumn::make('current_term')->label('Skema / Termin Saat Ini')->badge()
                ->getStateUsing(fn (Lead $record): string => InvoiceTableState::currentTermLabel($record)),
            TextColumn::make('current_term_status')->label('Status Termin Saat Ini')->badge()
                ->getStateUsing(fn (Lead $record) => InvoiceTableState::currentTermStatus($record))
                ->color(fn ($state): string => StatusColor::for($state)),
            TextColumn::make('current_term_due_date')->label('Tenggat Termin Saat Ini')->date()
                ->getStateUsing(fn (Lead $record) => InvoiceTableState::currentTermInvoice($record)?->due_date)
                ->placeholder('-'),
            TextColumn::make('government_invoice_payment')->label('Pembayaran Invoice LPH / Negara')->badge()
                ->getStateUsing(fn (Lead $record): string => InvoiceTableState::governmentInvoiceColumnState($record))
                ->color(fn ($state): string => StatusColor::for($state)),
        ];
    }
}
