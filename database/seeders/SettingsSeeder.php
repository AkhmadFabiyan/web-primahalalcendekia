<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingsSeeder extends Seeder
{
    /** @var array<string, array<string, mixed>> */
    private const DEFAULTS = [
        'system_preference' => [
            'app_name' => 'PHC System',
            'logo' => null,
            'timezone' => 'Asia/Jakarta',
            'language' => 'id',
            'date_format' => 'Y-m-d',
            'number_format' => 'id',
        ],
        'notification' => [
            'enable_email' => true,
            'enable_whatsapp' => false,
            'enable_in_app' => true,
            'email_templates' => [],
            'whatsapp_templates' => [],
            'in_app_templates' => [],
        ],
    ];

    public function run(): void
    {
        $table = config('settings.repositories.database.table') ?? 'settings';

        foreach (self::DEFAULTS as $group => $settings) {
            foreach ($settings as $name => $value) {
                DB::table($table)->insertOrIgnore([
                    'group' => $group,
                    'name' => $name,
                    'locked' => false,
                    'payload' => json_encode($value, JSON_THROW_ON_ERROR),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
