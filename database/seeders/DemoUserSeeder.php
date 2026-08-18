<?php

namespace Database\Seeders;

use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoUserSeeder extends Seeder
{
    /** @var array<string, string> */
    private const INTERNAL_ROLES = [
        'Super Admin' => '080000000001',
        'Direktur' => '080000000002',
        'Manager Operasional' => '080000000003',
        'Marketing' => '080000000004',
        'Finance' => '080000000005',
        'Entry' => '080000000006',
        'SPV Entry' => '080000000007',
        'Pendamping Auditor' => '080000000008',
        'Auditor' => '080000000009',
        'Admin Perusahaan' => '080000000010',
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (self::INTERNAL_ROLES as $role => $phone) {
            $email = Str::of($role)->lower()->remove(' ')->append('@demo.com')->toString();
            $user = User::withTrashed()->firstOrNew(['email' => $email]);

            $user->fill([
                'name' => 'Demo '.$role,
                'phone' => $phone,
                'client_id' => null,
                'status' => UserStatus::ACTIVE,
            ]);

            if (! $user->exists) {
                $user->password = Hash::make('password');
                $user->email_verified_at = now();
            }

            $user->save();

            if ($user->trashed()) {
                $user->restore();
            }

            $user->syncRoles([$role]);
        }
    }
}
