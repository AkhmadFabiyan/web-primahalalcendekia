<?php

namespace App\Filament\Resources\GovernmentInvoices\Pages;

use App\Filament\Resources\GovernmentInvoices\GovernmentInvoiceResource;
use Filament\Resources\Pages\ListRecords;

class ListGovernmentInvoices extends ListRecords
{
    protected static string $resource = GovernmentInvoiceResource::class;
}
