<?php

namespace App\Filament\Pages;

use App\Models\LandingPage;
use App\Services\LandingPageContentService;
use App\Settings\SystemPreferenceSettings;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

class SystemPreference extends Page
{
    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user?->can('Manage:SystemPreference')
            || $user?->can('Override:Workflow')
            || false;
    }

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static string|\UnitEnum|null $navigationGroup = 'Pengaturan';

    protected static ?string $navigationLabel = 'Preferensi Sistem';

    protected static ?string $title = 'Preferensi Sistem';

    protected static ?int $navigationSort = 2;

    protected string $view = 'filament.pages.system-preference';

    public ?array $data = [];

    public ?LandingPage $landingPage = null;

    public function mount(SystemPreferenceSettings $settings): void
    {
        abort_unless(static::canAccess(), 403);

        $this->landingPage = LandingPage::current();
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
                ->label('Simpan Perubahan')
                ->submit('save'),
        ];
    }

    public function save(
        SystemPreferenceSettings $settings,
        LandingPageContentService $landingPageContent,
    ): void {
        abort_unless(static::canAccess(), 403);

        $data = $this->form->getState();

        foreach (['app_name', 'timezone', 'language', 'date_format', 'number_format'] as $key) {
            $value = $data[$key] ?? null;
            $settings->{$key} = $value;
        }

        $settings->save();
        $this->form->model($this->landingPage)->saveRelationships();
        $this->landingPage?->unsetRelation('media');
        $landingPageContent->forget();

        activity('landing-page')
            ->performedOn($this->landingPage)
            ->causedBy(auth()->user())
            ->event('updated')
            ->log('Preferensi sistem dan konten landing page diperbarui');

        Notification::make()
            ->title('Pengaturan berhasil disimpan')
            ->body('Perubahan landing page langsung tersedia untuk pengunjung.')
            ->success()
            ->send();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->model(fn (): ?LandingPage => $this->landingPage)
            ->statePath('data')
            ->components([
                Tabs::make('Pengaturan Sistem')
                    ->persistTabInQueryString()
                    ->tabs([
                        Tab::make('Umum')
                            ->icon('heroicon-o-cog-6-tooth')
                            ->schema([
                                Section::make('Identitas Halaman Depan')
                                    ->description('Nama aplikasi tetap tersimpan sebagai preferensi sistem. Logo hanya digunakan pada halaman depan.')
                                    ->schema([
                                        Forms\Components\TextInput::make('app_name')
                                            ->label('Nama Aplikasi')
                                            ->required(),
                                        SpatieMediaLibraryFileUpload::make('application_logo')
                                            ->label('Logo Halaman Depan')
                                            ->collection('application-logo')
                                            ->image()
                                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/svg+xml'])
                                            ->maxSize(2048)
                                            ->openable()
                                            ->downloadable()
                                            ->helperText('PNG, JPG, WEBP, atau SVG. Maksimal 2 MB.'),
                                    ]),
                                Section::make('Format & Lokalisasi')
                                    ->schema([
                                        Forms\Components\Select::make('timezone')
                                            ->label('Zona Waktu')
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
                                    ])
                                    ->columns(2),
                            ]),
                        Tab::make('Hero Landing Page')
                            ->icon('heroicon-o-photo')
                            ->schema([
                                Section::make('Foto Utama')
                                    ->description('Foto ini tampil pada bagian paling atas landing page dan gambar saat tautan dibagikan.')
                                    ->schema([
                                        SpatieMediaLibraryFileUpload::make('hero_image')
                                            ->label('Foto Hero')
                                            ->collection('hero')
                                            ->image()
                                            ->imageEditor()
                                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                            ->maxSize(5120)
                                            ->imagePreviewHeight('320')
                                            ->openable()
                                            ->downloadable()
                                            ->helperText('Disarankan rasio 4:3 atau 16:9. Maksimal 5 MB.'),
                                    ]),
                            ]),
                        Tab::make('Logo Klien')
                            ->icon('heroicon-o-building-office-2')
                            ->schema([
                                Section::make('Klien yang Ditampilkan')
                                    ->description('Unggah seluruh logo sekaligus, lalu tarik untuk mengatur urutannya. Nama file digunakan sebagai nama logo.')
                                    ->schema([
                                        SpatieMediaLibraryFileUpload::make('client_logos')
                                            ->label('Logo Klien')
                                            ->collection('client-logos')
                                            ->image()
                                            ->multiple()
                                            ->reorderable()
                                            ->appendFiles()
                                            ->panelLayout('grid')
                                            ->maxParallelUploads(3)
                                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/svg+xml'])
                                            ->maxSize(2048)
                                            ->openable()
                                            ->downloadable()
                                            ->helperText('Bisa memilih beberapa file sekaligus. Maksimal 2 MB per logo.'),
                                    ]),
                            ]),
                        Tab::make('Galeri Dokumentasi')
                            ->icon('heroicon-o-squares-2x2')
                            ->schema([
                                Section::make('Foto Kegiatan')
                                    ->description('Unggah beberapa foto sekaligus dan tarik untuk mengatur urutan tampil.')
                                    ->schema([
                                        SpatieMediaLibraryFileUpload::make('gallery_images')
                                            ->label('Galeri')
                                            ->collection('gallery')
                                            ->image()
                                            ->multiple()
                                            ->reorderable()
                                            ->appendFiles()
                                            ->panelLayout('grid')
                                            ->maxParallelUploads(3)
                                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                            ->maxSize(5120)
                                            ->openable()
                                            ->downloadable()
                                            ->helperText('Bisa memilih beberapa file sekaligus. Maksimal 5 MB per foto.'),
                                    ]),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
