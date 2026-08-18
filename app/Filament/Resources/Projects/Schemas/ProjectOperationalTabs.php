<?php

namespace App\Filament\Resources\Projects\Schemas;

use App\Models\Activity;
use App\Support\StatusColor;
use App\Support\UiText;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\RepeatableEntry\TableColumn;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Actions as SchemaActions;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Enums\FontWeight;

class ProjectOperationalTabs
{
    public static function auditTabs(): array
    {
        return [self::auditSchedule(), self::findings()];
    }

    public static function governanceTabs(): array
    {
        return [self::activities(), self::assignments()];
    }

    public static function auditSchedule(): Tab
    {
        return Tab::make('Jadwal Audit')->icon('heroicon-o-calendar-days')->schema([
            RepeatableEntry::make('auditSchedules')->label('Riwayat Jadwal')->schema([
                TextEntry::make('scheduled_at')->label('Tanggal Audit')->date(),
                TextEntry::make('audit_method')->label('Metode')->badge(),
                TextEntry::make('location')->label('Lokasi')->placeholder('—'),
                TextEntry::make('is_current')->label('Jadwal Aktif')
                    ->formatStateUsing(fn (bool $state): string => $state ? 'Ya' : 'Tidak')
                    ->badge()
                    ->color(fn (bool $state): string => StatusColor::for($state ? 'ACTIVE' : 'INACTIVE')),
            ])->columns(4)->placeholder('Jadwal audit belum tersedia.'),
        ]);
    }

    public static function findings(): Tab
    {
        return Tab::make('Temuan Audit')->icon('heroicon-o-exclamation-triangle')->schema([
            RepeatableEntry::make('auditFindings')->label('Daftar Temuan')->schema([
                TextEntry::make('finding_number')->label('Nomor'),
                TextEntry::make('title')->label('Temuan'),
                TextEntry::make('severity')->label('Tingkat Temuan')->badge(),
                TextEntry::make('status')->label('Status')->badge()->color(fn ($state): string => StatusColor::for($state)),
                TextEntry::make('due_date')->label('Tenggat')->date()->placeholder('—'),
                TextEntry::make('corrective_action')->label('Tindakan Perbaikan')->columnSpanFull()->placeholder('—'),
            ])->columns(5)->placeholder('Tidak ada temuan audit.'),
        ]);
    }

    public static function activities(): Tab
    {
        return Tab::make('Riwayat Aktivitas')->icon('heroicon-o-clock')->schema([
            RepeatableEntry::make('activities')
                ->label('Riwayat Perubahan Project')
                ->table([
                    TableColumn::make('Tanggal')->width('190px'),
                    TableColumn::make('Aktivitas'),
                    TableColumn::make('Perubahan Status')->width('230px'),
                    TableColumn::make('Dilakukan Oleh')->width('210px'),
                    TableColumn::make('Aksi')->hiddenHeaderLabel()->width('60px'),
                ])
                ->schema([
                    TextEntry::make('created_at')->hiddenLabel()->dateTime(),
                    TextEntry::make('activity_summary')
                        ->hiddenLabel()
                        ->state(fn (Activity $record): string => UiText::activity(
                            $record->subject_type,
                            $record->event,
                            $record->description,
                        ))
                        ->weight(FontWeight::Medium),
                    TextEntry::make('status_change')
                        ->hiddenLabel()
                        ->state(fn (Activity $record): string => self::statusChange($record))
                        ->placeholder('—'),
                    TextEntry::make('actor_summary')
                        ->hiddenLabel()
                        ->state(fn (Activity $record): string => self::actorSummary($record)),
                    SchemaActions::make([
                        ActionGroup::make([
                            Action::make('view_activity_detail')
                                ->label('Lihat Detail Aktivitas')
                                ->icon('heroicon-o-eye')
                                ->modalHeading(fn (Activity $record): string => 'Detail Aktivitas '.$record->log_code)
                                ->modalSubmitAction(false)
                                ->modalCancelActionLabel('Tutup')
                                ->schema(fn (Activity $record): array => self::activityDetail($record)),
                        ])
                            ->icon('heroicon-m-ellipsis-vertical')
                            ->iconButton()
                            ->tooltip('Aksi'),
                    ])->alignEnd(),
                ])
                ->placeholder('Belum ada aktivitas pada Project ini.'),
        ]);
    }

    private static function statusChange(Activity $activity): string
    {
        $oldStatus = UiText::label(data_get($activity->attribute_changes, 'old.status'));
        $newStatus = UiText::label(data_get($activity->attribute_changes, 'attributes.status'));

        if ($oldStatus === '—' && $newStatus === '—') {
            return '—';
        }

        return $oldStatus.' → '.$newStatus;
    }

    private static function actorSummary(Activity $activity): string
    {
        $name = $activity->causer?->name ?? 'Sistem';
        $division = data_get($activity->properties, 'context.division', 'Sistem');

        return $name === $division ? $name : $name.' · '.$division;
    }

    private static function activityDetail(Activity $activity): array
    {
        return [
            Section::make('Informasi Aktivitas')->schema([
                TextEntry::make('detail_log_code')->label('ID Log')->state($activity->log_code)->weight(FontWeight::Bold),
                TextEntry::make('detail_created_at')->label('Tanggal Aktivitas')->state($activity->created_at)->dateTime(),
                TextEntry::make('detail_client_id')->label('ID Klien')->state($activity->project?->client?->business_id)->placeholder('—'),
                TextEntry::make('detail_project_number')->label('Nomor Project')->state($activity->project?->project_number)->placeholder('—'),
                TextEntry::make('detail_client_name')->label('Nama Klien')->state($activity->project?->client?->company_name)->placeholder('—'),
                TextEntry::make('detail_division')->label('Bagian')->state(data_get($activity->properties, 'context.division', 'Sistem')),
                TextEntry::make('detail_activity')->label('Aktivitas')->state(UiText::activity($activity->subject_type, $activity->event, $activity->description)),
                TextEntry::make('detail_actor')->label('Dilakukan Oleh')->state($activity->causer?->name ?? 'Sistem'),
                TextEntry::make('detail_old_status')->label('Status Sebelumnya')->state(UiText::label(data_get($activity->attribute_changes, 'old.status')))->badge(),
                TextEntry::make('detail_new_status')->label('Status Terbaru')->state(UiText::label(data_get($activity->attribute_changes, 'attributes.status')))->badge(),
                TextEntry::make('detail_note')->label('Catatan')->state(data_get($activity->properties, 'context.note', $activity->description))->columnSpanFull()->placeholder('—'),
            ])->columns(2),
        ];
    }

    public static function assignments(): Tab
    {
        return Tab::make('Tim Project')->icon('heroicon-o-user-group')->schema([
            RepeatableEntry::make('assignments')->label('Penanggung Jawab per Bagian')->schema([
                TextEntry::make('assignment_role')->label('Bagian')->badge(),
                TextEntry::make('user.name')->label('Penanggung Jawab'),
                TextEntry::make('assigned_at')->label('Mulai')->dateTime(),
                TextEntry::make('ended_at')->label('Berakhir')->dateTime()->placeholder('Aktif'),
            ])->columns(4)->placeholder('Belum ada penanggung jawab yang ditugaskan.'),
        ]);
    }
}
