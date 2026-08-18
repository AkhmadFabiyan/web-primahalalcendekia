<?php

namespace App\Filament\Resources\Activities\Tables;

use App\Support\UiText;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ActivitiesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->searchable(),
                TextColumn::make('log_name')
                    ->label('Jenis Aktivitas')
                    ->formatStateUsing(fn ($state): string => UiText::label($state))
                    ->searchable(),
                TextColumn::make('event')
                    ->label('Perubahan')
                    ->formatStateUsing(fn ($state): string => UiText::label($state))
                    ->searchable(),
                TextColumn::make('subject_type')
                    ->label('Jenis Data')
                    ->formatStateUsing(fn ($state): string => UiText::model($state))
                    ->searchable(),
                TextColumn::make('subject_id')
                    ->label('ID Data')
                    ->searchable(),
                TextColumn::make('causer_type')
                    ->label('Jenis Pelaku')
                    ->formatStateUsing(fn ($state): string => UiText::model($state))
                    ->searchable(),
                TextColumn::make('causer_id')
                    ->label('ID Pelaku')
                    ->searchable(),
                TextColumn::make('project.id')
                    ->label('ID Project')
                    ->searchable(),
                IconColumn::make('is_client_visible')
                    ->label('Terlihat oleh Klien')
                    ->boolean(),
                TextColumn::make('batch_uuid')
                    ->label('ID Kelompok')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->label('Tanggal Aktivitas')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label('Terakhir Diperbarui')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ActionGroup::make([
                    ViewAction::make(),
                    EditAction::make(),
                ])->tooltip('Aksi Aktivitas'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
