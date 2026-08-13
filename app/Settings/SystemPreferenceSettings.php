<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class SystemPreferenceSettings extends Settings
{
    public string $app_name;

    public ?string $logo;

    public string $timezone;

    public string $language;

    public string $date_format;

    public string $number_format;

    public static function group(): string
    {
        return 'system_preference';
    }
}
