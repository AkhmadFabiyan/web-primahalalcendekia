<?php

namespace App\Filament\Widgets\Dashboard;

use App\Filament\Concerns\RefreshesOnRealtimeDataChange;
use App\Models\Role;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;

class SystemAdminStatsWidget extends BaseWidget
{
    use RefreshesOnRealtimeDataChange;

    protected int|string|array $columnSpan = 'full';

    protected function getStats(): array
    {
        $usersCount = User::count();
        $rolesCount = Role::count();
        $permissionsCount = Permission::count();

        $failedJobsCount = DB::table('failed_jobs')->count();
        $jobsCount = DB::table('jobs')->count();

        $phpVersion = phpversion();
        $laravelVersion = app()->version();

        return [
            Stat::make('Pengguna Aktif', $usersCount)
                ->description('Jumlah pengguna terdaftar')
                ->icon('heroicon-o-users'),
            Stat::make('Peran & Hak Akses', "{$rolesCount} / {$permissionsCount}")
                ->description('Jumlah peran dan hak akses')
                ->icon('heroicon-o-shield-check'),
            Stat::make('Antrean / Proses Gagal', "{$jobsCount} / {$failedJobsCount}")
                ->description('Status proses di latar belakang')
                ->icon('heroicon-o-server')
                ->color($failedJobsCount > 0 ? 'danger' : 'success'),
            Stat::make('Versi Sistem', "PHP {$phpVersion}")
                ->description("Laravel {$laravelVersion}")
                ->icon('heroicon-o-cpu-chip'),
        ];
    }
}
