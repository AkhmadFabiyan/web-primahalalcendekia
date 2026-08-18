<?php

namespace App\Filament\Resources\Invoices\Pages;

use App\Filament\Concerns\HasWorkspacePageStructure;
use App\Filament\Concerns\RefreshesOnRealtimeDataChange;
use App\Filament\Resources\Invoices\InvoiceResource;
use Filament\Resources\Pages\ListRecords;

class ListInvoices extends ListRecords
{
    use HasWorkspacePageStructure;
    use RefreshesOnRealtimeDataChange;

    protected static string $resource = InvoiceResource::class;

    protected function workspaceDescription(): string
    {
        return 'Atur skema, terbitkan Invoice, dan konfirmasi pembayaran dalam satu tempat.';
    }

    protected function workspaceSummaryType(): string
    {
        return 'invoices';
    }

    protected function getHeaderActions(): array
    {
        return [];
    }
}
