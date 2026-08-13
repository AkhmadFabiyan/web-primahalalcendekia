<?php

namespace App\Filament\Pages;

use App\Settings\SystemPreferenceSettings;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Schema;

class SystemPreference extends Page
{
    public static function canAccess(): bool
    {
        return auth()->user()?->can('Override:Workflow') ?? false;
    }

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static string|\UnitEnum|null $navigationGroup = 'Settings';

    protected string $view = 'filament.pages.system-preference';

    public ?array $data = [];

    public function mount(SystemPreferenceSettings $settings): void
    {
        $this->form->fill($settings->toArray());
    }

    protected function getFormStatePath(): string
    {
        return 'data';
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Save')
                ->submit('save'),
        ];
    }

    public function save(SystemPreferenceSettings $settings): void
    {
        $data = $this->form->getState();
        foreach ($data as $key => $value) {
            $settings->{$key} = $value;
        }
        $settings->save();

        Notification::make()
            ->title('Saved successfully')
            ->success()
            ->send();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Forms\Components\TextInput::make('app_name')
                    ->label('Nama Aplikasi')
                    ->required(),
                Forms\Components\FileUpload::make('logo')
                    ->label('Logo Aplikasi')
                    ->image(),
                Forms\Components\Select::make('timezone')
                    ->label('Timezone')
                    ->options([
                        'Asia/Jakarta' => 'WIB (Asia/Jakarta)',
                        'Asia/Makassar' => 'WITA (Asia/Makassar)',
                        'Asia/Jayapura' => 'WIT (Asia/Jayapura)',
                    ])
                    ->required(),
                Forms\Components\Select::make('language')
                    ->label('Bahasa')
                    ->options([
                        'id' => 'Indonesia',
                        'en' => 'English',
                    ])
                    ->required(),
                Forms\Components\TextInput::make('date_format')
                    ->label('Format Tanggal')
                    ->required(),
                Forms\Components\Select::make('number_format')
                    ->label('Format Nomor')
                    ->options([
                        'id' => 'Indonesia (1.000,00)',
                        'en' => 'English (1,000.00)',
                    ])
                    ->required(),
            ]);
    }
}
