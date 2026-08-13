<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class NotificationSettings extends Settings
{
    public bool $enable_email;

    public bool $enable_whatsapp;

    public bool $enable_in_app;

    // We can store templates as JSON or simple strings, wait, let's just make it array or basic strings for now
    public ?array $email_templates;

    public ?array $whatsapp_templates;

    public ?array $in_app_templates;

    public static function group(): string
    {
        return 'notification';
    }
}
