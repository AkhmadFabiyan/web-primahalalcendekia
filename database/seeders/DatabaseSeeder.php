<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            DocumentTypeSeeder::class,
            DemoUserSeeder::class,
        ]);

        $admin = User::factory()->create([
            'name' => 'Super Admin Demo',
            'email' => 'admin@example.com',
            'phone' => '081234567890',
        ]);

        $admin->assignRole('Super Admin');

        $testUser = User::factory()->create([
            'name' => 'Test Assign',
            'email' => 'test@example.com',
            'phone' => '08987654321',
        ]);

        $testUser->assignRole('Marketing');
    }
}
