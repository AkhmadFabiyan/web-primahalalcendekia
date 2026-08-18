<?php

namespace App\Filament\Pages;

use App\Filament\Concerns\RefreshesOnRealtimeDataChange;
use App\Filament\Widgets\Dashboard\SystemActivityWidget;
use App\Filament\Widgets\Dashboard\SystemAdminStatsWidget;
use BackedEnum;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;

class Dashboard extends BaseDashboard
{
    use RefreshesOnRealtimeDataChange;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHome;

    protected static string|\UnitEnum|null $navigationGroup = null;

    protected static ?string $navigationLabel = 'Dasbor';

    protected static ?int $navigationSort = 1;

    public function getTitle(): string
    {
        return 'Dasbor';
    }

    /**
     * Get the widgets for the dashboard.
     *
     * @return array<class-string<Widget> | WidgetConfiguration>
     */
    public function getWidgets(): array
    {
        $user = Auth::user();

        if ($user->can('Override:Workflow')) {
            return [
                SystemAdminStatsWidget::class,
                SystemActivityWidget::class,
            ];
        }

        // Tidak ada widget untuk role lain (sudah dihapus)
        return [];
    }
}
