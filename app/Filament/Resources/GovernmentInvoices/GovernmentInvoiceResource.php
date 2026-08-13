<?php

namespace App\Filament\Resources\GovernmentInvoices;

use App\Enums\TaskType;
use App\Filament\Resources\Concerns\OperationalTaskResource;
use App\Filament\Resources\DocumentSihalals\Actions\GovernmentInvoiceActions;
use App\Models\Task;
use BackedEnum;
use Filament\Support\Icons\Heroicon;

class GovernmentInvoiceResource extends OperationalTaskResource
{
    protected static bool $shouldRegisterNavigation = false;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingLibrary;

    protected static string|\UnitEnum|null $navigationGroup = 'Operasional';

    protected static ?string $navigationLabel = 'Invoice LPH / Negara';

    protected static ?string $slug = 'lph-invoice';

    protected static ?int $navigationSort = 7;

    protected static function taskTypes(): array
    {
        return [TaskType::GOVERNMENT_INVOICE->value];
    }

    protected static function operationalRoles(): array
    {
        return ['Admin Perusahaan'];
    }

    protected static function workflowActions(): array
    {
        return GovernmentInvoiceActions::make(fn (Task $record): bool => static::canActOn($record));
    }

    public static function getPages(): array
    {
        return [];
    }
}
