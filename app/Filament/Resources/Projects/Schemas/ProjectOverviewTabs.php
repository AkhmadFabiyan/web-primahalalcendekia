<?php

namespace App\Filament\Resources\Projects\Schemas;

use App\Enums\DocumentStatus;
use App\Models\Document;
use App\Models\Project;
use App\Models\WorkflowStep;
use App\Support\ClientMediaPathGenerator;
use App\Support\DateFormat;
use App\Support\StatusColor;
use App\Support\UiText;
use App\Support\WorkflowProgress;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\RepeatableEntry\TableColumn;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Enums\FontWeight;
use MWGuerra\FileManager\Schemas\Components\FileSystemEmbed;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class ProjectOverviewTabs
{
    public static function make(): array
    {
        return [self::summary(), self::workflow(), self::documents(), self::sihalal(), self::clientFiles(), self::plotting()];
    }

    public static function summary(): Tab
    {
        return Tab::make('Ringkasan')->icon('heroicon-o-information-circle')->schema([
            Section::make('Identitas Project')
                ->description('Informasi utama pekerjaan sertifikasi yang sedang dibuka.')
                ->icon('heroicon-o-briefcase')
                ->schema([
                    TextEntry::make('project_number')->label('Nomor Project')->weight(FontWeight::Bold),
                    TextEntry::make('project_name')->label('Nama Project'),
                    TextEntry::make('status')->label('Status')->badge()->color(fn ($state): string => StatusColor::for($state)),
                    TextEntry::make('service_type')->label('Layanan')->badge(),
                    TextEntry::make('package_type')->label('Paket')->badge(),
                    TextEntry::make('activated_at')->label('Tanggal Aktivasi')->dateTime()->placeholder('—'),
                ])->columns(3),
            Section::make('Kontak Klien')
                ->description('Informasi kontak perusahaan untuk kebutuhan koordinasi Project.')
                ->icon('heroicon-o-building-office-2')
                ->schema([
                    TextEntry::make('client.business_id')->label('ID Klien')->weight(FontWeight::Bold),
                    TextEntry::make('client.company_name')->label('Nama Perusahaan'),
                    TextEntry::make('client.pic_name')->label('Penanggung Jawab Klien'),
                    TextEntry::make('client.pic_phone')->label('Nomor HP Penanggung Jawab')->placeholder('—'),
                    TextEntry::make('client.pic_email')->label('Email Penanggung Jawab')->placeholder('—'),
                    TextEntry::make('client.address')->label('Alamat')->placeholder('—')->columnSpanFull(),
                ])->columns(3)->collapsible(),
            Section::make('Kemajuan Saat Ini')
                ->description('Kemajuan dihitung otomatis dari status Entry, Pendamping, dan Auditor.')
                ->icon('heroicon-o-chart-bar')
                ->schema(self::progressEntries())
                ->columns(4),
        ]);
    }

    public static function workflow(): Tab
    {
        return Tab::make('Proses')
            ->icon('heroicon-o-arrow-path')
            ->schema([
                Section::make('Kemajuan Keseluruhan')
                    ->description('Kemajuan dihitung otomatis: Entry 30%, Pendamping 30%, dan Auditor 40%.')
                    ->icon('heroicon-o-chart-bar-square')
                    ->schema(self::progressEntries())
                    ->columns(4),
                RepeatableEntry::make('workflowSteps')
                    ->label('Tahapan Proses')
                    ->table([
                        TableColumn::make('Tahap')->width('150px'),
                        TableColumn::make('Status'),
                        TableColumn::make('Kemajuan')->width('130px'),
                        TableColumn::make('Mulai')->width('210px'),
                        TableColumn::make('Selesai')->width('210px'),
                    ])
                    ->schema([
                        TextEntry::make('track_code')->hiddenLabel()
                            ->formatStateUsing(fn ($state): string => UiText::label($state))
                            ->weight(FontWeight::Bold),
                        TextEntry::make('status')->hiddenLabel()
                            ->formatStateUsing(fn ($state): string => UiText::label($state))
                            ->badge()
                            ->color(fn ($state): string => StatusColor::for($state)),
                        TextEntry::make('progress')->hiddenLabel()
                            ->state(fn (WorkflowStep $record): string => WorkflowProgress::format(
                                WorkflowProgress::forStatus($record->track_code, $record->status),
                            ))
                            ->badge(),
                        TextEntry::make('started_at')->hiddenLabel()->dateTime()->placeholder('—'),
                        TextEntry::make('completed_at')->hiddenLabel()->dateTime()->placeholder('—'),
                    ])
                    ->placeholder('Tahapan proses belum tersedia.'),
            ]);
    }

    public static function documents(): Tab
    {
        return Tab::make('Persyaratan')->icon('heroicon-o-document-text')->schema([
            Section::make('Dokumen Persyaratan')
                ->description('Klik nama file untuk melihat atau mengunduh dokumen. Versi terbaru ditampilkan terlebih dahulu.')
                ->icon('heroicon-o-document-check')
                ->schema([
                    RepeatableEntry::make('documents')
                        ->hiddenLabel()
                        ->table([
                            TableColumn::make('Dokumen'),
                            TableColumn::make('Versi')->width('90px'),
                            TableColumn::make('Status')->width('140px'),
                            TableColumn::make('Waktu Unggah')->width('210px'),
                            TableColumn::make('Sumber')->width('180px'),
                            TableColumn::make('File')->width('250px'),
                        ])
                        ->schema([
                            TextEntry::make('documentType.name')->hiddenLabel()->weight(FontWeight::Bold),
                            TextEntry::make('version')->hiddenLabel(),
                            TextEntry::make('status')->hiddenLabel()->badge()->color(fn ($state): string => StatusColor::for($state)),
                            TextEntry::make('uploaded_at')->hiddenLabel()
                                ->state(fn (Document $record): string => (DateFormat::dateTime($record->uploaded_at) ?? '—')
                                    .' · '.($record->uploader?->name ?? 'Sistem')),
                            TextEntry::make('source')->hiddenLabel()
                                ->state(fn (Document $record): string => $record->getFirstMedia('document-file')?->getCustomProperty('source') === 'PUBLIC_FORM'
                                    ? 'Formulir Pendaftaran'
                                    : 'Diunggah Admin'),
                            TextEntry::make('file')->hiddenLabel()
                                ->state(fn (Document $record): array => $record->getMedia('document-file')->all())
                                ->formatStateUsing(fn (Media $state): string => $state->file_name)
                                ->url(fn (Media $state): string => $state->getUrl(), shouldOpenInNewTab: true)
                                ->icon('heroicon-o-document-arrow-down')
                                ->listWithLineBreaks()
                                ->color('primary')
                                ->bulleted(),
                        ])
                        ->placeholder('Belum ada dokumen yang diunggah.'),
                ]),
        ]);
    }

    public static function sihalal(): Tab
    {
        return Tab::make('Akun SIHALAL')->icon('heroicon-o-key')->schema([
            Section::make('Akses SIHALAL')
                ->description('Informasi akun yang digunakan untuk proses sertifikasi pada SIHALAL.')
                ->icon('heroicon-o-identification')
                ->schema([
                    TextEntry::make('sihalal_status')
                        ->label('Status Akun')
                        ->state(fn (Project $record): string => $record->sihalalCredential()->exists() ? 'Tersimpan' : 'Belum Tersimpan')
                        ->badge()
                        ->color(fn (string $state): string => StatusColor::for($state)),
                    TextEntry::make('sihalalCredential.email_encrypted')
                        ->label('Email Akses')->placeholder('Belum tersedia')->copyable(),
                    TextEntry::make('sihalalCredential.password_encrypted')
                        ->label('Kata Sandi')->placeholder('Belum tersedia')->copyable(),
                ])->columns(3),
        ]);
    }

    public static function clientFiles(): Tab
    {
        return Tab::make('Semua File')
            ->icon('heroicon-o-folder-open')
            ->schema(fn (Project $record): array => [
                Section::make('Folder File Project')
                    ->description('Klik file untuk melihat pratinjau atau mengunduhnya. Folder ini bersifat baca-saja; perubahan file tetap dilakukan melalui proses terkait.')
                    ->icon('heroicon-o-folder-open')
                    ->schema([
                        FileSystemEmbed::make()
                            ->height('560px')
                            ->disk((string) config('media-library.disk_name', 'public'))
                            ->target(ClientMediaPathGenerator::projectRoot($record))
                            ->defaultViewMode('list')
                            ->sidebar(show: true, rootLabel: 'Semua File', heading: 'Folder')
                            ->breadcrumbsRootLabel('File Klien'),
                    ]),
            ]);
    }

    public static function plotting(): Tab
    {
        return Tab::make('Persiapan Data SIHALAL')->icon('heroicon-o-table-cells')->schema([
            Section::make('Dokumen Menu & Bahan')
                ->description('Dokumen berasal dari unggahan Project dan dapat dibuka langsung dari sini.')
                ->icon('heroicon-o-table-cells')
                ->schema([
                    TextEntry::make('menu_document')->label('Dokumen Menu')
                        ->state(fn (Project $record): array => static::plottingDocument($record, 'MENU')?->getMedia('document-file')->all() ?? [])
                        ->formatStateUsing(fn (Media $state): string => $state->file_name)
                        ->url(fn (Media $state): string => $state->getUrl(), shouldOpenInNewTab: true)
                        ->icon('heroicon-o-document-arrow-down')
                        ->color('primary')
                        ->listWithLineBreaks()
                        ->bulleted()
                        ->placeholder('Belum diunggah.'),
                    TextEntry::make('material_document')->label('Dokumen Bahan')
                        ->state(fn (Project $record): array => static::plottingDocument($record, 'BAHAN')?->getMedia('document-file')->all() ?? [])
                        ->formatStateUsing(fn (Media $state): string => $state->file_name)
                        ->url(fn (Media $state): string => $state->getUrl(), shouldOpenInNewTab: true)
                        ->icon('heroicon-o-document-arrow-down')
                        ->color('primary')
                        ->listWithLineBreaks()
                        ->bulleted()
                        ->placeholder('Belum diunggah.'),
                ])->columns(2),
        ]);
    }

    private static function progressEntries(): array
    {
        return [
            TextEntry::make('entry_progress')->label('Entry · Bobot 30%')
                ->state(fn (Project $record): string => WorkflowProgress::format(WorkflowProgress::forProject($record)['ENTRY']))
                ->badge(),
            TextEntry::make('companion_progress')->label('Pendamping · Bobot 30%')
                ->state(fn (Project $record): string => WorkflowProgress::format(WorkflowProgress::forProject($record)['COMPANION']))
                ->badge(),
            TextEntry::make('auditor_progress')->label('Auditor · Bobot 40%')
                ->state(fn (Project $record): string => WorkflowProgress::format(WorkflowProgress::forProject($record)['AUDITOR']))
                ->badge(),
            TextEntry::make('total_workflow_progress')->label('Kemajuan Total')
                ->state(fn (Project $record): string => WorkflowProgress::format(WorkflowProgress::forProject($record)['total']))
                ->weight(FontWeight::Bold)
                ->badge()
                ->color('primary'),
        ];
    }

    private static function plottingDocument(Project $project, string $code): ?Document
    {
        return $project->documents()
            ->where('status', DocumentStatus::UPLOADED->value)
            ->whereHas('documentType', fn ($query) => $query->where('code', $code))
            ->with('media')
            ->first();
    }
}
