<?php

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\DB;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

$dbName = env('DB_DATABASE', 'phc').'_testing';
DB::statement("CREATE DATABASE IF NOT EXISTS `$dbName`");
echo "Created testing database: $dbName\n";
