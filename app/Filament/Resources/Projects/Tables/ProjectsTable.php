<?php

namespace App\Filament\Resources\Projects\Tables;

use App\Support\StatusColor;
use Filament\Actions\ActionGroup;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class ProjectsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('client.business_id')
                    ->label('ID Klien')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('client.company_name')
                    ->label('Nama Perusahaan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('client.client_type')
                    ->label('Tipe Klien')
                    ->badge()
                    ->color(fn ($state): string => match ($state?->value) {
                        'DIRECT' => 'success',
                        'PARTNER' => 'info',
                        default => 'gray',
                    }),
                TextColumn::make('project_name')
                    ->label('Nama Project')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('service_type')
                    ->label('Layanan')
                    ->searchable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn ($state): string => StatusColor::for($state))
                    ->searchable(),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                ActionGroup::make([
                    ViewAction::make()->slideOver(),
                ])->tooltip('Aksi Project'),
            ]);
    }
}
