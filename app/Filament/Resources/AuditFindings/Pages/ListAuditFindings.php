<?php

namespace App\Filament\Resources\AuditFindings\Pages;

use App\Filament\Resources\AuditFindings\AuditFindingResource;
use Filament\Resources\Pages\ListRecords;

class ListAuditFindings extends ListRecords
{
    protected static string $resource = AuditFindingResource::class;
}
