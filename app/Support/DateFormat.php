<?php

namespace App\Support;

use Carbon\CarbonInterface;

final class DateFormat
{
    public const DATE = 'l, d F Y';

    public const DATE_TIME = 'l, d F Y H:i';

    public const DATE_TIME_SECONDS = 'l, d F Y H:i:s';

    public static function date(?CarbonInterface $date): ?string
    {
        return $date?->locale(config('app.locale'))->translatedFormat(self::DATE);
    }

    public static function dateTime(?CarbonInterface $date, bool $withSeconds = false): ?string
    {
        return $date?->locale(config('app.locale'))->translatedFormat(
            $withSeconds ? self::DATE_TIME_SECONDS : self::DATE_TIME,
        );
    }
}
