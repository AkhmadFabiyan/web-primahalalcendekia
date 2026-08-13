<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Dashboard;
use App\Models\User;
use BezhanSalleh\FilamentShield\FilamentShieldPlugin;
use Brimham\FilamentBackupMonitor\FilamentBackupMonitorPlugin;
use CerealKiller97\FilamentBugReports\BugReportsPlugin;
use Devonab\FilamentEasyFooter\EasyFooterPlugin;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\View\PanelsRenderHook;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Hammadzafar05\FilamentMobilePreset\FilamentMobilePresetPlugin;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\HtmlString;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use MWGuerra\FileManager\FileManagerPlugin;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('dashboard')
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->brandName('PHC System')
            ->darkMode(false)
            ->spa()
            ->login()
            ->passwordReset()
            ->profile()
            ->colors([
                'primary' => [
                    50 => '#EDE9FE', // Secondary Soft Purple
                    100 => '#ddd6fe',
                    200 => '#c4b5fd',
                    300 => '#a78bfa',
                    400 => '#8b5cf6',
                    500 => '#6D28D9', // Primary Royal Purple
                    600 => '#5B21B6', // Hover Dark Purple
                    700 => '#4c1d95',
                    800 => '#2e1065',
                    900 => '#170831',
                    950 => '#0b0418',
                ],
                'warning' => [ // Used for Gold Accent
                    50 => '#fefce8',
                    100 => '#fef9c3',
                    200 => '#fef08a',
                    300 => '#fde047',
                    400 => '#facc15',
                    500 => '#D4AF37', // Rich Gold
                    600 => '#B58E22', // Dark Gold
                    700 => '#a16207',
                    800 => '#854d0e',
                    900 => '#713f12',
                    950 => '#422006',
                ],
                'gray' => [
                    50 => '#FCFBF8', // Background Warm White
                    100 => '#f3f4f6',
                    200 => '#E8E5DF', // Border
                    300 => '#d1d5db',
                    400 => '#9ca3af',
                    500 => '#6B7280', // Text Secondary
                    600 => '#4b5563',
                    700 => '#374151',
                    800 => '#1F1B24', // Text
                    900 => '#111827',
                    950 => '#030712',
                ],
                'success' => '#22C55E',
                'danger' => '#EF4444',
                'info' => '#3B82F6',
            ])
            ->font('Inter')
            ->databaseNotifications()
            ->databaseNotificationsPolling('30s')
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverClusters(in: app_path('Filament/Clusters'), for: 'App\Filament\Clusters')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AccountWidget::class,
                FilamentInfoWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ])
            ->plugins([
                FilamentShieldPlugin::make()
                    ->navigationGroup('Manajemen User & Akses'),
                FilamentBackupMonitorPlugin::make(),
                BugReportsPlugin::make()
                    ->authorizeManagementUsing(fn (User $user): bool => $user->can('Override:Workflow')),
                EasyFooterPlugin::make()
                    ->withSentence(new HtmlString('PHC System. All rights reserved. &bull; Version 1.0.0'))
                    ->withLoadTime(null, false)
                    ->withBorder(false),
                FileManagerPlugin::make()
                    ->fileManagerNavigation(group: 'File Management')
                    ->fileSystemNavigation(group: 'File Management'),
                FilamentMobilePresetPlugin::make(),
            ])
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): HtmlString => new HtmlString('<style>@media (max-width: 768px) { footer.fi-footer { display: none !important; } }</style>'),
            );
    }
}
