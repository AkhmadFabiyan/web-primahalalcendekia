<?php

namespace App\Filament\Resources\Activities\Schemas;

use App\Support\UiText;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ActivityInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('id')
                    ->label('ID'),
                TextEntry::make('log_name')
                    ->label('Jenis Aktivitas')
                    ->formatStateUsing(fn ($state): string => UiText::label($state))
                    ->placeholder('-'),
                TextEntry::make('description')
                    ->label('Aktivitas')
                    ->formatStateUsing(fn ($state, $record): string => UiText::activityDescription($state, $record->event))
                    ->columnSpanFull(),
                TextEntry::make('event')
                    ->label('Perubahan')
                    ->formatStateUsing(fn ($state): string => UiText::label($state))
                    ->placeholder('-'),
                TextEntry::make('subject_type')
                    ->label('Jenis Data')
                    ->formatStateUsing(fn ($state): string => UiText::model($state))
                    ->placeholder('-'),
                TextEntry::make('subject_id')
                    ->label('ID Data')
                    ->placeholder('-'),
                TextEntry::make('causer_type')
                    ->label('Jenis Pelaku')
                    ->formatStateUsing(fn ($state): string => UiText::model($state))
                    ->placeholder('-'),
                TextEntry::make('causer_id')
                    ->label('ID Pelaku')
                    ->placeholder('-'),
                TextEntry::make('project.id')
                    ->label('ID Project')
                    ->placeholder('-'),
                IconEntry::make('is_client_visible')
                    ->label('Terlihat oleh Klien')
                    ->boolean(),
                TextEntry::make('batch_uuid')
                    ->label('ID Kelompok')
                    ->placeholder('-'),
                TextEntry::make('properties')
                    ->label('Rincian Perubahan')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('created_at')
                    ->label('Tanggal Aktivitas')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->label('Terakhir Diperbarui')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
