<?php

namespace App\Filament\Resources\AuditFindings;

use App\Enums\TaskType;
use App\Filament\Resources\AuditFindings\Pages\ListAuditFindings;
use App\Filament\Resources\Concerns\OperationalTaskResource;
use App\Models\Task;
use BackedEnum;
use Filament\Support\Icons\Heroicon;

class AuditFindingResource extends OperationalTaskResource
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentCheck;

    protected static string|\UnitEnum|null $navigationGroup = 'Operasional';

    protected static ?string $navigationLabel = 'Temuan Audit';

    protected static ?string $slug = 'audit-findings';

    protected static ?int $navigationSort = 6;

    protected static function taskTypes(): array
    {
        return [TaskType::AUDITOR_REVIEW->value];
    }

    protected static function operationalRoles(): array
    {
        return ['Auditor'];
    }

    protected static function workflowActions(): array
    {
        return AuditFindingActions::auditor(fn (Task $task): bool => static::canActOn($task));
    }

    public static function getPages(): array
    {
        return ['index' => ListAuditFindings::route('/')];
    }
}
