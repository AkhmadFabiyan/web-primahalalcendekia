<?php

namespace App\Filament\Resources\Invoices;

use App\Enums\InvoiceAudience;
use App\Enums\InvoiceStatus;
use App\Enums\ProjectStatus;
use App\Filament\Resources\Invoices\Pages\ListInvoices;
use App\Filament\Resources\Invoices\Tables\InvoicesTable;
use App\Models\Lead;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class InvoiceResource extends Resource
{
    protected static ?string $model = Lead::class;

    protected static ?string $modelLabel = 'Penagihan & Pembayaran';

    protected static ?string $pluralModelLabel = 'Penagihan & Pembayaran';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static \UnitEnum|string|null $navigationGroup = 'Operasional';

    protected static ?string $navigationLabel = 'Penagihan & Pembayaran';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'reserved_client_id';

    public static function table(Table $table): Table
    {
        return InvoicesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListInvoices::route('/'),
        ];
    }

    public static function canCreate(): bool
    {
        return false; // Invoice is created via actions
    }

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user?->can('Manage:Invoices')
            || $user?->can('Verify:Payments')
            || $user?->can('View:FinancialData');
    }

    public static function getNavigationBadge(): ?string
    {
        if (! auth()->check()) {
            return null;
        }

        $count = static::getEloquentQuery()
            ->where(function (Builder $query): void {
                $unfinishedStatuses = [
                    InvoiceStatus::DRAFT->value,
                    InvoiceStatus::PUBLISHED->value,
                    InvoiceStatus::PARTIAL->value,
                ];

                $query->whereHas('invoices', fn (Builder $invoiceQuery): Builder => $invoiceQuery
                    ->whereIn('audience', [
                        InvoiceAudience::CLIENT->value,
                        InvoiceAudience::PARTNER->value,
                    ])
                    ->whereIn('status', $unfinishedStatuses))
                    ->orWhereHas('project.invoices', fn (Builder $invoiceQuery): Builder => $invoiceQuery
                        ->where('audience', InvoiceAudience::GOVERNMENT->value)
                        ->whereIn('status', $unfinishedStatuses));
            })
            ->where(function (Builder $query): void {
                $query->whereDoesntHave('project')
                    ->orWhereHas('project', fn (Builder $projectQuery): Builder => $projectQuery
                        ->whereNotIn('projects.status', [
                            ProjectStatus::COMPLETED->value,
                            ProjectStatus::CANCELLED->value,
                        ]));
            })
            ->count();

        return (string) $count;
    }

    public static function canEdit(Model|Lead $record): bool
    {
        return false; // Not editable directly
    }

    public static function canDelete(Model|Lead $record): bool
    {
        return false; // Not deletable directly
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with([
                'client',
                'project.client',
                'project.assignments.user',
                'project.invoices.payments.verifier',
                'project.invoices.payments.media',
                'project.tasks',
                'partner',
                'invoices.payments.verifier',
                'invoices.payments.media',
            ])
            ->whereNotNull('client_nominal');
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
