<?php

namespace App\Filament\Resources\Projects\Schemas;

use App\Models\Project;
use App\Support\StatusColor;
use App\Support\UiText;
use App\Support\WorkflowProgress;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;

class ProjectInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components(self::components());
    }

    public static function components(): array
    {
        return [
            self::workspaceHeader(),
            Tabs::make('Navigasi Project')
                ->tabs([
                    ProjectOverviewTabs::summary(),
                    ProjectOverviewTabs::workflow(),
                    self::documentsWorkspace(),
                    self::operationalWorkspace(),
                    ProjectBillingTabs::payments(),
                    self::historyWorkspace(),
                ])
                ->persistTabInQueryString('project-tab')
                ->columnSpanFull(),
        ];
    }

    private static function workspaceHeader(): Section
    {
        return Section::make(fn (Project $record): string => $record->client?->company_name ?? $record->project_name)
            ->description(fn (Project $record): string => $record->project_number.' · '.$record->project_name)
            ->icon('heroicon-o-briefcase')
            ->schema([
                TextEntry::make('workspace_status')
                    ->label('Status Project')
                    ->state(fn (Project $record): string => UiText::label($record->status))
                    ->badge()
                    ->color(fn (Project $record): string => StatusColor::for($record->status)),
                TextEntry::make('workspace_progress')
                    ->label('Kemajuan Total')
                    ->state(fn (Project $record): string => WorkflowProgress::format(WorkflowProgress::forProject($record)['total']))
                    ->badge()
                    ->color('primary')
                    ->weight(FontWeight::Bold),
                TextEntry::make('workspace_service')
                    ->label('Layanan')
                    ->state(fn (Project $record): string => UiText::label($record->service_type))
                    ->badge(),
                TextEntry::make('workspace_package')
                    ->label('Paket')
                    ->state(fn (Project $record): string => UiText::label($record->package_type))
                    ->badge(),
                TextEntry::make('workspace_pic')
                    ->label('Penanggung Jawab Aktif')
                    ->state(fn (Project $record): string => self::activePicSummary($record))
                    ->icon('heroicon-o-user-group')
                    ->placeholder('Belum ditugaskan'),
            ])
            ->columns(5)
            ->columnSpanFull();
    }

    private static function documentsWorkspace(): Tab
    {
        return Tab::make('Dokumen')->icon('heroicon-o-folder-open')->schema([
            Tabs::make('Bagian Dokumen')
                ->tabs([
                    ProjectOverviewTabs::documents(),
                    ProjectOverviewTabs::sihalal(),
                    ProjectOverviewTabs::clientFiles(),
                    ProjectBillingTabs::certificate(),
                ])
                ->persistTabInQueryString('document-tab')
                ->contained(false),
        ]);
    }

    private static function operationalWorkspace(): Tab
    {
        return Tab::make('Operasional')->icon('heroicon-o-clipboard-document-check')->schema([
            Tabs::make('Bagian Operasional')
                ->tabs([
                    ProjectOverviewTabs::plotting(),
                    ProjectOperationalTabs::auditSchedule(),
                    ProjectOperationalTabs::findings(),
                ])
                ->persistTabInQueryString('operational-tab')
                ->contained(false),
        ]);
    }

    private static function historyWorkspace(): Tab
    {
        return Tab::make('Riwayat')->icon('heroicon-o-clock')->schema([
            Tabs::make('Riwayat & Tim')
                ->tabs([
                    ProjectOperationalTabs::activities(),
                    ProjectOperationalTabs::assignments(),
                ])
                ->persistTabInQueryString('history-tab')
                ->contained(false),
        ]);
    }

    private static function activePicSummary(Project $project): string
    {
        $assignments = $project->assignments()
            ->with('user')
            ->whereNull('ended_at')
            ->orderBy('assignment_role')
            ->get();

        if ($assignments->isEmpty()) {
            return 'Belum ditugaskan';
        }

        return $assignments
            ->map(fn ($assignment): string => $assignment->assignment_role.' · '.($assignment->user?->name ?? 'Belum dipilih'))
            ->implode(', ');
    }
}
