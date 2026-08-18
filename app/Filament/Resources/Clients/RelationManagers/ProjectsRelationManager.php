<?php

namespace App\Filament\Resources\Clients\RelationManagers;

use App\Filament\Concerns\RefreshesOnRealtimeDataChange;
use App\Filament\Resources\Projects\Schemas\ProjectInfolist;
use App\Support\StatusColor;
use Filament\Actions\ActionGroup;
use Filament\Actions\ViewAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Width;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProjectsRelationManager extends RelationManager
{
    use RefreshesOnRealtimeDataChange;

    protected static string $relationship = 'projects';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                // Relation manager should be read-only according to requirements.
            ]);
    }

    public function infolist(Schema $schema): Schema
    {
        return ProjectInfolist::configure($schema);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('project_name')
            ->columns([
                TextColumn::make('project_number')
                    ->label('Nomor Project')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('project_name')
                    ->label('Nama Project')
                    ->searchable(),
                TextColumn::make('service_type')
                    ->label('Layanan')
                    ->searchable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn ($state): string => StatusColor::for($state)),
                TextColumn::make('created_at')
                    ->label('Tanggal Masuk')->date()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                // No create from here, created via Lead Conversion
            ])
            ->recordActions([
                ActionGroup::make([
                    ViewAction::make()
                        ->label('Buka Ruang Kerja')
                        ->schema(ProjectInfolist::components())
                        ->slideOver()
                        ->modalWidth(Width::ScreenTwoExtraLarge),
                ])->tooltip('Aksi Project'),
            ])
            ->toolbarActions([
                //
            ]);
    }
}
