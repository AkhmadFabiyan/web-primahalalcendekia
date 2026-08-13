<?php

namespace App\Filament\Resources\Certificates;

use App\Enums\TaskType;
use App\Filament\Resources\Concerns\OperationalTaskResource;
use App\Filament\Resources\DocumentSihalals\Actions\CertificateActions;
use App\Models\Task;
use BackedEnum;
use Filament\Support\Icons\Heroicon;

class CertificateResource extends OperationalTaskResource
{
    protected static bool $shouldRegisterNavigation = false;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAcademicCap;

    protected static string|\UnitEnum|null $navigationGroup = 'Operasional';

    protected static ?string $navigationLabel = 'Sertifikat';

    protected static ?string $slug = 'certificates';

    protected static ?int $navigationSort = 8;

    protected static function taskTypes(): array
    {
        return [TaskType::CERTIFICATE_UPLOAD->value];
    }

    protected static function operationalRoles(): array
    {
        return ['Admin Perusahaan'];
    }

    protected static function workflowActions(): array
    {
        return CertificateActions::make(fn (Task $record): bool => static::canActOn($record));
    }

    public static function getPages(): array
    {
        return [];
    }
}
