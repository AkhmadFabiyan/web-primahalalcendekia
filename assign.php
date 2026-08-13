<?php
use Spatie\Permission\Models\Role;
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$role = Role::findByName('Marketing', 'web');
$role->givePermissionTo(['ViewAny:Lead', 'View:Lead', 'Create:Lead', 'Update:Lead', 'ViewAny:Client', 'View:Client']);
echo 'Permissions assigned.';
