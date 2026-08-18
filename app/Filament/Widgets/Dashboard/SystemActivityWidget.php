<?php

namespace App\Filament\Widgets\Dashboard;

use App\Filament\Concerns\RefreshesOnRealtimeDataChange;
use App\Support\UiText;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Spatie\Activitylog\Models\Activity;

class SystemActivityWidget extends BaseWidget
{
    use RefreshesOnRealtimeDataChange;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Activity::query()->latest()->limit(10)
            )
            ->columns([
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal Aktivitas')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('log_name')
                    ->label('Jenis Aktivitas')
                    ->formatStateUsing(fn ($state): string => UiText::label($state)),
                Tables\Columns\TextColumn::make('description')
                    ->label('Aktivitas')
                    ->formatStateUsing(fn ($state, $record): string => UiText::activityDescription($state, $record->event)),
                Tables\Columns\TextColumn::make('subject_type')
                    ->label('Data Terkait')
                    ->formatStateUsing(fn ($state, $record) => UiText::model($state).' #'.$record->subject_id),
                Tables\Columns\TextColumn::make('causer.name')
                    ->label('Dilakukan Oleh')
                    ->placeholder('Sistem'),
            ])
            ->paginated(false);
    }
}
