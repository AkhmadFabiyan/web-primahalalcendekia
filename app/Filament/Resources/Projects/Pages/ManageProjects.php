<?php

namespace App\Filament\Resources\Projects\Pages;

use App\Filament\Concerns\RefreshesOnRealtimeDataChange;
use App\Filament\Resources\Projects\ProjectResource;
use Filament\Resources\Pages\ManageRecords;

class ManageProjects extends ManageRecords
{
    use RefreshesOnRealtimeDataChange;

    protected static string $resource = ProjectResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
