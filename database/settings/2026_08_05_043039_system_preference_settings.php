<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('system_preference.app_name', 'PHC System');
        $this->migrator->add('system_preference.logo', null);
        $this->migrator->add('system_preference.timezone', 'Asia/Jakarta');
        $this->migrator->add('system_preference.language', 'id');
        $this->migrator->add('system_preference.date_format', 'Y-m-d');
        $this->migrator->add('system_preference.number_format', 'id');
    }
};
