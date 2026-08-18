<?php

namespace App\Filament\Widgets;

use App\Enums\InvoiceAudience;
use App\Enums\InvoiceStatus;
use App\Enums\LeadStatus;
use App\Enums\TaskStatus;
use App\Filament\Concerns\RefreshesOnRealtimeDataChange;
use Filament\Resources\Resource;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Database\Eloquent\Builder;
use InvalidArgumentException;

class WorkspaceSummaryWidget extends BaseWidget
{
    use RefreshesOnRealtimeDataChange;

    public string $resourceClass;

    public string $summaryType;

    protected ?string $pollingInterval = null;

    protected function getHeading(): ?string
    {
        return 'Ringkasan Pekerjaan';
    }

    protected function getDescription(): ?string
    {
        return 'Angka mengikuti data yang dapat Anda akses dan diperbarui otomatis saat ada perubahan.';
    }

    /** @return array<string, int|null> */
    protected function getColumns(): array
    {
        return [
            'default' => 2,
            'md' => 3,
            'xl' => $this->summaryType === 'tasks' ? 5 : 4,
        ];
    }

    /** @return array<int, Stat> */
    protected function getStats(): array
    {
        return match ($this->summaryType) {
            'leads' => $this->leadStats(),
            'invoices' => $this->invoiceStats(),
            'tasks' => $this->taskStats(),
            default => throw new InvalidArgumentException("Tipe ringkasan workspace [{$this->summaryType}] tidak dikenali."),
        };
    }

    /** @return array<int, Stat> */
    private function leadStats(): array
    {
        $counts = $this->baseQuery()
            ->selectRaw('COUNT(*) as total')
            ->selectRaw('SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as draft', [LeadStatus::DRAFT->value])
            ->selectRaw('SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as deal', [LeadStatus::DEAL->value])
            ->selectRaw('SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as cancelled', [LeadStatus::CANCELLED->value])
            ->first();

        return [
            Stat::make('Total Calon Klien', (int) ($counts?->total ?? 0))
                ->description('Seluruh calon klien yang dapat Anda akses')
                ->icon('heroicon-o-megaphone'),
            Stat::make('Perlu Ditindaklanjuti', (int) ($counts?->draft ?? 0))
                ->description('Calon klien yang masih perlu ditindaklanjuti')
                ->icon('heroicon-o-clock')
                ->color('warning'),
            Stat::make('Menjadi Klien', (int) ($counts?->deal ?? 0))
                ->description('Calon klien yang sudah resmi menjadi Klien')
                ->icon('heroicon-o-check-circle')
                ->color('success'),
            Stat::make('Dibatalkan', (int) ($counts?->cancelled ?? 0))
                ->description('Calon klien yang prosesnya dihentikan')
                ->icon('heroicon-o-x-circle')
                ->color('danger'),
        ];
    }

    /** @return array<int, Stat> */
    private function invoiceStats(): array
    {
        $baseQuery = $this->baseQuery();
        $draftStatuses = [InvoiceStatus::DRAFT->value];
        $waitingStatuses = [InvoiceStatus::PUBLISHED->value, InvoiceStatus::PARTIAL->value];
        $openStatuses = [...$draftStatuses, ...$waitingStatuses];

        $total = (clone $baseQuery)->count();
        $draft = $this->countLeadsWithCommercialInvoiceStatus($baseQuery, $draftStatuses);
        $waiting = $this->countLeadsWithCommercialInvoiceStatus($baseQuery, $waitingStatuses);
        $completed = (clone $baseQuery)
            ->where(function (Builder $query): void {
                $this->whereHasCommercialInvoiceStatus($query, [InvoiceStatus::PAID->value]);
            })
            ->whereNot(function (Builder $query) use ($openStatuses): void {
                $this->whereHasCommercialInvoiceStatus($query, $openStatuses);
            })
            ->count();

        return [
            Stat::make('Total Penagihan', $total)
                ->description('Seluruh baris penagihan dalam akses Anda')
                ->icon('heroicon-o-document-text'),
            Stat::make('Perlu Diterbitkan', $draft)
                ->description('Memiliki Invoice yang masih berupa draf')
                ->icon('heroicon-o-pencil-square')
                ->color('warning'),
            Stat::make('Menunggu Pembayaran', $waiting)
                ->description('Invoice terbit yang belum lunas')
                ->icon('heroicon-o-banknotes')
                ->color('info'),
            Stat::make('Penagihan Selesai', $completed)
                ->description('Seluruh Invoice aktif sudah lunas')
                ->icon('heroicon-o-check-circle')
                ->color('success'),
        ];
    }

    /** @return array<int, Stat> */
    private function taskStats(): array
    {
        $counts = $this->baseQuery()
            ->selectRaw('COUNT(*) as total')
            ->selectRaw('SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as todo', [TaskStatus::TODO->value])
            ->selectRaw('SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as in_progress', [TaskStatus::IN_PROGRESS->value])
            ->selectRaw('SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as completed', [TaskStatus::COMPLETED->value])
            ->selectRaw('SUM(CASE WHEN deadline IS NOT NULL AND deadline < ? AND status <> ? THEN 1 ELSE 0 END) as overdue', [now(), TaskStatus::COMPLETED->value])
            ->first();

        return [
            Stat::make('Total Pekerjaan', (int) ($counts?->total ?? 0))
                ->description('Seluruh pekerjaan pada ruang kerja ini')
                ->icon('heroicon-o-queue-list'),
            Stat::make('Belum Dimulai', (int) ($counts?->todo ?? 0))
                ->description('Menunggu untuk mulai diproses')
                ->icon('heroicon-o-clock')
                ->color('gray'),
            Stat::make('Sedang Dikerjakan', (int) ($counts?->in_progress ?? 0))
                ->description('Pekerjaan yang sedang berjalan')
                ->icon('heroicon-o-arrow-path')
                ->color('warning'),
            Stat::make('Selesai', (int) ($counts?->completed ?? 0))
                ->description('Pekerjaan yang sudah dituntaskan')
                ->icon('heroicon-o-check-circle')
                ->color('success'),
            Stat::make('Melewati Tenggat', (int) ($counts?->overdue ?? 0))
                ->description('Pekerjaan aktif yang terlambat')
                ->icon('heroicon-o-exclamation-triangle')
                ->color('danger'),
        ];
    }

    private function countLeadsWithCommercialInvoiceStatus(Builder $baseQuery, array $statuses): int
    {
        return (clone $baseQuery)
            ->where(function (Builder $query) use ($statuses): void {
                $this->whereHasCommercialInvoiceStatus($query, $statuses);
            })
            ->count();
    }

    private function whereHasCommercialInvoiceStatus(Builder $query, array $statuses): void
    {
        $query
            ->whereHas('invoices', fn (Builder $invoiceQuery): Builder => $invoiceQuery
                ->whereIn('audience', [InvoiceAudience::CLIENT->value, InvoiceAudience::PARTNER->value])
                ->whereIn('status', $statuses))
            ->orWhereHas('project.invoices', fn (Builder $invoiceQuery): Builder => $invoiceQuery
                ->whereIn('audience', [InvoiceAudience::CLIENT->value, InvoiceAudience::PARTNER->value])
                ->whereIn('status', $statuses));
    }

    private function baseQuery(): Builder
    {
        if (! is_subclass_of($this->resourceClass, Resource::class)) {
            throw new InvalidArgumentException("Resource workspace [{$this->resourceClass}] tidak valid.");
        }

        return $this->resourceClass::getEloquentQuery()
            ->withoutEagerLoads()
            ->reorder();
    }
}
