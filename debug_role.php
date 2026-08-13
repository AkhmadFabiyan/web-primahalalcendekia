<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$role = Spatie\Permission\Models\Role::findByName('Marketing');
echo "Has Permission View:Client? " . ($role->hasPermissionTo('View:Client') ? 'yes' : 'no') . "\n";
