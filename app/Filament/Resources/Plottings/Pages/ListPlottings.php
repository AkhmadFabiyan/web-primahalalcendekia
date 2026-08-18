<?php

namespace App\Filament\Resources\Plottings\Pages;

use App\Filament\Concerns\HasWorkspacePageStructure;
use App\Filament\Concerns\RefreshesOnRealtimeDataChange;
use App\Filament\Resources\Plottings\PlottingResource;
use Filament\Resources\Pages\ListRecords;

class ListPlottings extends ListRecords
{
    use HasWorkspacePageStructure;
    use RefreshesOnRealtimeDataChange;

    protected static string $resource = PlottingResource::class;

    protected function workspaceDescription(): string
    {
        return 'Tinjau dokumen bahan dan menu, lalu lanjutkan proses Entry atau review.';
    }

    protected function workspaceSummaryType(): string
    {
        return 'tasks';
    }
}
