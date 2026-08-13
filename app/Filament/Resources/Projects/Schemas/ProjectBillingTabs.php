<?php

namespace App\Filament\Resources\Projects\Schemas;

use App\Enums\InvoiceAudience;
use App\Filament\Resources\Invoices\Tables\InvoiceTableState;
use App\Models\Invoice;
use App\Support\StatusColor;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Enums\FontWeight;

class ProjectBillingTabs
{
    public static function make(): array
    {
        return [self::payments(), self::certificate()];
    }

    public static function payments(): Tab
    {
        return Tab::make('Keuangan')
            ->icon('heroicon-o-currency-dollar')
            ->schema([
                Section::make('Invoice & Pembayaran')
                    ->description('Invoice dikelompokkan berdasarkan penerima agar nominal, status, dan dokumennya mudah diperiksa.')
                    ->icon('heroicon-o-banknotes')
                    ->schema([
                        Tabs::make('Kelompok Invoice')
                            ->tabs([
                                self::invoiceTab('Klien', [InvoiceAudience::CLIENT], 'heroicon-o-user'),
                                self::invoiceTab('Mitra', [InvoiceAudience::PARTNER], 'heroicon-o-users'),
                                self::invoiceTab(
                                    'LPH / Pemerintah',
                                    [InvoiceAudience::GOVERNMENT, InvoiceAudience::LPH],
                                    'heroicon-o-building-library',
                                ),
                            ])
                            ->contained(false),
                    ]),
            ]);
    }

    /** @param array<int, InvoiceAudience> $audiences */
    private static function invoiceTab(string $label, array $audiences, string $icon): Tab
    {
        $entryName = 'invoices_'.collect($audiences)->map->value->implode('_');

        return Tab::make($label)->icon($icon)->schema([
            RepeatableEntry::make($entryName)
                ->label("Invoice $label")
                ->state(fn ($record) => $record->invoices
                    ->filter(fn (Invoice $invoice): bool => in_array($invoice->audience, $audiences, true))
                    ->values())
                ->schema([
                    Grid::make(3)->schema([
                        Group::make()->schema([
                            TextEntry::make('invoice_number')->label('Nomor Invoice')->weight(FontWeight::Bold),
                            TextEntry::make('invoice_type')->label('Jenis')->badge(),
                            TextEntry::make('sequence')->label('Termin')
                                ->formatStateUsing(fn ($state, Invoice $record): string => in_array(
                                    $record->audience,
                                    [InvoiceAudience::GOVERNMENT, InvoiceAudience::LPH],
                                    true,
                                ) ? 'Bukan termin komersial' : 'Termin '.$state),
                        ]),
                        Group::make()->schema([
                            TextEntry::make('total')->label('Nominal')->money('IDR')->weight(FontWeight::Bold),
                            TextEntry::make('status')->label('Status')->badge()->color(fn ($state): string => StatusColor::for($state)),
                        ]),
                        Group::make()->schema([
                            TextEntry::make('due_date')->label('Tenggat')->date()->placeholder('—'),
                            TextEntry::make('paid_at')->label('Terbayar')->dateTime()->placeholder('—'),
                            TextEntry::make('download_pdf')->label('Dokumen Invoice')
                                ->state(fn (Invoice $record): string => self::invoiceDocumentLabel($record))
                                ->url(fn (Invoice $record): ?string => self::invoiceDocumentUrl($record))
                                ->openUrlInNewTab()
                                ->icon('heroicon-o-document-arrow-down')
                                ->color(fn (Invoice $record): string => self::invoiceDocumentUrl($record) ? 'primary' : 'gray'),
                        ]),
                    ]),
                ])
                ->columns(1)
                ->placeholder("Belum ada invoice untuk $label."),
        ]);
    }

    private static function invoiceDocumentLabel(Invoice $invoice): string
    {
        if (in_array($invoice->audience, [InvoiceAudience::GOVERNMENT, InvoiceAudience::LPH], true)) {
            return $invoice->getFirstMediaUrl('government-invoice')
                ? 'Lihat / Unduh File Resmi'
                : 'File resmi belum diunggah';
        }

        return InvoiceTableState::isDownloadable($invoice)
            ? 'Unduh PDF'
            : 'Tersedia setelah diterbitkan';
    }

    private static function invoiceDocumentUrl(Invoice $invoice): ?string
    {
        if (in_array($invoice->audience, [InvoiceAudience::GOVERNMENT, InvoiceAudience::LPH], true)) {
            return $invoice->getFirstMediaUrl('government-invoice') ?: null;
        }

        return InvoiceTableState::isDownloadable($invoice)
            ? route('invoice.print', $invoice)
            : null;
    }

    public static function certificate(): Tab
    {
        return Tab::make('Sertifikat')->icon('heroicon-o-check-badge')->schema([
            Section::make('Sertifikat Halal')
                ->description('Informasi penerbitan dan file Sertifikat Halal milik Project ini.')
                ->icon('heroicon-o-check-badge')
                ->schema([
                    Grid::make(3)->schema([
                        Group::make()->schema([
                            TextEntry::make('certificate.certificate_number')->label('Nomor Sertifikat')->placeholder('Belum terbit')->weight(FontWeight::Bold),
                            TextEntry::make('certificate.uploader.name')->label('Diunggah Oleh')->placeholder('—'),
                        ]),
                        Group::make()->schema([
                            TextEntry::make('certificate.issued_at')->label('Tanggal Terbit')->date()->placeholder('—'),
                            TextEntry::make('certificate.valid_until')->label('Berlaku Sampai')->date()->placeholder('—'),
                        ]),
                        Group::make()->schema([
                            TextEntry::make('certificate_file')->label('Dokumen Sertifikat')
                                ->state(fn ($record): string => $record->certificate?->getFirstMediaUrl('certificate') ? 'Lihat / Unduh Sertifikat' : 'Belum tersedia')
                                ->url(fn ($record): ?string => $record->certificate?->getFirstMediaUrl('certificate') ?: null)
                                ->openUrlInNewTab()
                                ->icon('heroicon-o-document-arrow-down')
                                ->color(fn ($record): string => $record->certificate?->getFirstMediaUrl('certificate') ? 'primary' : 'gray'),
                        ]),
                    ]),
                ]),
        ]);
    }
}
