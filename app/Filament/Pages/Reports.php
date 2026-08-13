<?php

namespace App\Filament\Pages;

use App\Enums\FinancialDirection;
use App\Enums\InvoiceStatus;
use App\Enums\LeadStatus;
use App\Enums\ProjectStatus;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\Lead;
use App\Models\Project;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class Reports extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBar;

    protected static string|UnitEnum|null $navigationGroup = 'Monitoring';

    protected static ?string $navigationLabel = 'Laporan';

    protected static ?string $title = 'Laporan';

    protected static ?int $navigationSort = 90;

    protected string $view = 'filament.pages.reports';

    public static function canAccess(): bool
    {
        return auth()->user()?->can('View:Reports') ?? false;
    }

    protected function getViewData(): array
    {
        $totalLeads = Lead::query()->count();
        $dealLeads = Lead::query()->where('status', LeadStatus::DEAL->value)->count();
        $outstandingAmount = Invoice::query()
            ->where('financial_direction', FinancialDirection::RECEIVABLE->value)
            ->whereIn('status', [InvoiceStatus::PUBLISHED->value, InvoiceStatus::PARTIAL->value])
            ->with('payments')
            ->get()
            ->sum(fn (Invoice $invoice): float => $invoice->remainingAmount());

        return [
            'metrics' => [
                'total_leads' => $totalLeads,
                'total_clients' => Client::query()->count(),
                'total_projects' => Project::query()->count(),
                'active_projects' => Project::query()->whereIn('status', [
                    ProjectStatus::ACTIVE->value,
                    ProjectStatus::OPERATIONAL->value,
                ])->count(),
                'completed_projects' => Project::query()->where('status', ProjectStatus::COMPLETED->value)->count(),
                'paid_invoices' => Invoice::query()->where('status', InvoiceStatus::PAID->value)->count(),
                'outstanding_amount' => $outstandingAmount,
                'conversion_rate' => $totalLeads > 0 ? ($dealLeads / $totalLeads) * 100 : 0,
            ],
            'projectStatuses' => Project::query()
                ->selectRaw('status, COUNT(*) as aggregate')
                ->groupBy('status')
                ->pluck('aggregate', 'status'),
        ];
    }
}
