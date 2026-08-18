<?php

namespace App\Filament\Resources\AuditSchedulings\Pages;

use App\Filament\Concerns\HasWorkspacePageStructure;
use App\Filament\Concerns\RefreshesOnRealtimeDataChange;
use App\Filament\Resources\AuditSchedulings\AuditSchedulingResource;
use Filament\Resources\Pages\ListRecords;

class ListAuditSchedulings extends ListRecords
{
    use HasWorkspacePageStructure;
    use RefreshesOnRealtimeDataChange;

    protected static string $resource = AuditSchedulingResource::class;

    protected function workspaceDescription(): string
    {
        return 'Kelola booking jadwal dan pendampingan audit dalam alur yang berkelanjutan.';
    }

    protected function workspaceSummaryType(): string
    {
        return 'tasks';
    }
}
