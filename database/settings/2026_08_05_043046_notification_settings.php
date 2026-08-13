<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('notification.enable_email', true);
        $this->migrator->add('notification.enable_whatsapp', false);
        $this->migrator->add('notification.enable_in_app', true);

        $this->migrator->add('notification.email_templates', []);
        $this->migrator->add('notification.whatsapp_templates', []);
        $this->migrator->add('notification.in_app_templates', []);
    }
};
