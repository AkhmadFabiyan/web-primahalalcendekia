<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SidebarNavigationOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_sidebar_uses_the_official_group_and_item_order(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('Super Admin');

        $this->actingAs($user)->get('/dashboard')->assertOk();

        $navigation = collect(Filament::getCurrentPanel()->getNavigation())
            ->mapWithKeys(fn ($group): array => [
                $group->getLabel() ?? '__top' => collect($group->getItems())
                    ->map(fn ($item): string => $item->getLabel())
                    ->values()
                    ->all(),
            ])
            ->all();

        $this->assertSame([
            '__top' => ['Dasbor', 'Klien', 'Project'],
            'Operasional' => [
                'Calon Klien',
                'Penagihan & Pembayaran',
                'Dokumen & Sertifikasi',
                'Persiapan Data SIHALAL',
                'Penjadwalan Audit',
                'Temuan Audit',
            ],
            'Pemantauan' => ['Laporan', 'Laporan Masalah'],
            'Pengguna & Hak Akses' => ['Pengguna', 'Peran'],
            'Pengelolaan File' => ['Kelola File', 'Penyimpanan File'],
            'Manajemen Sistem' => ['Riwayat Aktivitas', 'Cadangan Data'],
            'Pengaturan' => ['Pengaturan Notifikasi', 'Preferensi Sistem', 'Pengaturan Sistem'],
        ], $navigation);
    }
}
