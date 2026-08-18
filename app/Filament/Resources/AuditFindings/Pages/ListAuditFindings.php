<?php

namespace App\Filament\Resources\AuditFindings\Pages;

use App\Filament\Concerns\HasWorkspacePageStructure;
use App\Filament\Concerns\RefreshesOnRealtimeDataChange;
use App\Filament\Resources\AuditFindings\AuditFindingResource;
use Filament\Resources\Pages\ListRecords;

class ListAuditFindings extends ListRecords
{
    use HasWorkspacePageStructure;
    use RefreshesOnRealtimeDataChange;

    protected static string $resource = AuditFindingResource::class;

    protected function workspaceDescription(): string
    {
        return 'Catat, tinjau, dan selesaikan temuan serta bukti perbaikan audit.';
    }

    protected function workspaceSummaryType(): string
    {
        return 'tasks';
    }
}
