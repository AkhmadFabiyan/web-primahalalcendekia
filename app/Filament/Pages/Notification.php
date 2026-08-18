<?php

namespace App\Filament\Pages;

use App\Settings\NotificationSettings;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class Notification extends Page
{
    public static function canAccess(): bool
    {
        return auth()->user()?->can('Override:Workflow') ?? false;
    }

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-bell';

    protected static string|\UnitEnum|null $navigationGroup = 'Pengaturan';

    protected static ?string $navigationLabel = 'Pengaturan Notifikasi';

    protected static ?int $navigationSort = 1;

    protected string $view = 'filament.pages.system-preference';

    public ?array $data = [];

    public function mount(NotificationSettings $settings): void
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
                ->label('Simpan')
                ->submit('save'),
        ];
    }

    public function save(NotificationSettings $settings): void
    {
        $data = $this->form->getState();
        foreach ($data as $key => $value) {
            $settings->{$key} = $value;
        }
        $settings->save();

        \Filament\Notifications\Notification::make()
            ->title('Pengaturan notifikasi berhasil disimpan')
            ->success()
            ->send();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Notifikasi Email')
                    ->schema([
                        Forms\Components\Toggle::make('enable_email')
                            ->label('Aktifkan Notifikasi Email'),
                        Forms\Components\Repeater::make('email_templates')
                            ->schema([
                                Forms\Components\TextInput::make('name')->label('Nama Templat')->required(),
                                Forms\Components\Textarea::make('content')->label('Isi Pesan')->required(),
                            ]),
                    ]),
                Section::make('Notifikasi WhatsApp')
                    ->schema([
                        Forms\Components\Toggle::make('enable_whatsapp')
                            ->label('Aktifkan Notifikasi WhatsApp'),
                        Forms\Components\Repeater::make('whatsapp_templates')
                            ->schema([
                                Forms\Components\TextInput::make('name')->label('Nama Templat')->required(),
                                Forms\Components\Textarea::make('content')->label('Isi Pesan')->required(),
                            ]),
                    ]),
                Section::make('Notifikasi di Aplikasi')
                    ->schema([
                        Forms\Components\Toggle::make('enable_in_app')
                            ->label('Aktifkan Notifikasi di Aplikasi'),
                        Forms\Components\Repeater::make('in_app_templates')
                            ->schema([
                                Forms\Components\TextInput::make('name')->label('Nama Templat')->required(),
                                Forms\Components\Textarea::make('content')->label('Isi Pesan')->required(),
                            ]),
                    ]),
            ]);
    }
}
