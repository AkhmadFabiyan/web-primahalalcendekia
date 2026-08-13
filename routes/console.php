<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

use Illuminate\Support\Facades\Schedule;

// Jalankan backup harian (HANYA DATABASE) setiap jam 23:59
Schedule::command('backup:run --only-db')->daily()->at('23:59');
