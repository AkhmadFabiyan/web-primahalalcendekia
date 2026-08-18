<?php

namespace Tests\Feature;

use App\Models\LandingPage;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_restores_default_access_demo_users_and_settings_idempotently(): void
    {
        DB::table('settings')
            ->where('group', 'system_preference')
            ->where('name', 'app_name')
            ->update(['payload' => json_encode('Nama Kustom', JSON_THROW_ON_ERROR)]);

        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(11, Role::query()->count());
        $this->assertSame(10, User::query()->where('email', 'like', '%@demo.com')->count());
        $this->assertDatabaseMissing('model_has_roles', [
            'role_id' => Role::findByName('Klien', 'web')->getKey(),
        ]);
        $this->assertTrue(User::query()->where('email', 'superadmin@demo.com')->firstOrFail()->hasRole('Super Admin'));
        $this->assertTrue(Permission::query()->where('name', 'ViewAny:User')->exists());
        $this->assertTrue(Role::findByName('Super Admin', 'web')->hasPermissionTo('Manage:SystemPreference'));
        $this->assertSame(1, LandingPage::query()->where('key', LandingPage::DEFAULT_KEY)->count());
        $this->assertDatabaseHas('settings', [
            'group' => 'system_preference',
            'name' => 'app_name',
            'payload' => json_encode('Nama Kustom', JSON_THROW_ON_ERROR),
        ]);
    }
}
