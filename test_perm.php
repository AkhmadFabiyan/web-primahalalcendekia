<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

$role = Role::findByName('Marketing');
$permissionsToGive = [
    'ViewAny:Client', 'View:Client', 
    'ViewAny:Lead', 'View:Lead', 'Create:Lead', 'Update:Lead'
];

foreach ($permissionsToGive as $permName) {
    if (!Permission::where('name', $permName)->exists()) {
        Permission::create(['name' => $permName]);
    }
}

$role->givePermissionTo($permissionsToGive);

echo "Permissions given to Marketing:\n";
foreach ($role->permissions as $p) {
    echo "- " . $p->name . "\n";
}
