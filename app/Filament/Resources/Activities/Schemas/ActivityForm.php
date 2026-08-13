<?php

namespace App\Filament\Resources\Activities\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ActivityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('log_name')
                    ->label('Jenis Aktivitas')
                    ->default(null),
                Textarea::make('description')
                    ->label('Aktivitas')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('event')
                    ->label('Perubahan')
                    ->default(null),
                TextInput::make('subject_type')
                    ->label('Jenis Data')
                    ->default(null),
                TextInput::make('subject_id')
                    ->label('ID Data')
                    ->default(null),
                TextInput::make('causer_type')
                    ->label('Jenis Pelaku')
                    ->default(null),
                TextInput::make('causer_id')
                    ->label('ID Pelaku')
                    ->default(null),
                Select::make('project_id')
                    ->label('Project')
                    ->relationship('project', 'id'),
                Toggle::make('is_client_visible')
                    ->label('Terlihat oleh Klien')
                    ->required(),
                TextInput::make('batch_uuid')
                    ->label('ID Kelompok')
                    ->default(null),
                Textarea::make('properties')
                    ->label('Rincian Perubahan')
                    ->default(null)
                    ->columnSpanFull(),
            ]);
    }
}
