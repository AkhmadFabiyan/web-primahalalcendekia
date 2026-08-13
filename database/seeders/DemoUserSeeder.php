<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DemoUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            'Super Admin',
            'Direktur',
            'Manager Operasional',
            'Marketing',
            'Finance',
            'Entry',
            'SPV Entry',
            'Pendamping Auditor',
            'Auditor',
            'Admin Perusahaan',
            'Klien',
        ];

        foreach ($roles as $index => $role) {
            $emailPrefix = str_replace(' ', '', strtolower($role));

            $user = User::updateOrCreate(
                ['email' => $emailPrefix.'@demo.com'],
                [
                    'name' => 'Demo '.$role,
                    'phone' => '08000000'.str_pad($index + 1, 4, '0', STR_PAD_LEFT),
                    'password' => bcrypt('password'), // explicitly set standard password for demo users
                ]
            );

            $user->assignRole($role);
        }
    }
}
