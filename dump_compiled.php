<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$path = view('landing.sections.value')->getPath();
$content = file_get_contents($path);
$compiled = Illuminate\Support\Facades\Blade::compileString($content);

file_put_contents('test_value_compiled.php', $compiled);
echo "Written to test_value_compiled.php\n";
