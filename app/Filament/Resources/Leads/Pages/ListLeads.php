<?php

namespace App\Filament\Resources\Leads\Pages;

use App\Filament\Concerns\HasWorkspacePageStructure;
use App\Filament\Concerns\RefreshesOnRealtimeDataChange;
use App\Filament\Resources\Leads\LeadResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListLeads extends ListRecords
{
    use HasWorkspacePageStructure;
    use RefreshesOnRealtimeDataChange;

    protected static string $resource = LeadResource::class;

    protected function workspaceDescription(): string
    {
        return 'Kelola calon klien hingga resmi menjadi Klien dan memiliki Project aktif.';
    }

    protected function workspaceSummaryType(): string
    {
        return 'leads';
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
